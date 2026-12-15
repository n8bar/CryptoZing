<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * The rules a password must meet wherever one is set: sign-up, account
 * settings, and reset. See PRODUCT_SPEC.md "Passwords". Passwords already
 * set keep working; only a new one is checked.
 */
class NewPassword implements ValidationRule
{
    public const LONG = 15;

    public const SHORT_WITH_TWO_FACTOR = 8;

    public const TOO_SHORT = 'Use at least 15 characters.';

    public const TOO_SHORT_OFFER_TWO_FACTOR = 'Use at least 15 characters, or turn on two-factor authentication to use 8.';

    public const TOO_SHORT_SIGN_IN_FOR_TWO_FACTOR = 'Use at least 15 characters, or sign in and enable 2FA to allow 8.';

    public const TOO_SHORT_WITH_TWO_FACTOR = 'Use at least 8 characters.';

    public const MIX_TWO = 'Use two of these: a numeral, a symbol, upper and lower case.';

    public const MIX_ALL = 'Under 15 characters, use all three: a numeral, a symbol, upper and lower case.';

    public const LEAKED = 'This is one of the most common leaked passwords.';

    public const LEAKED_CHANGED = 'This is a common leaked password with small changes.';

    public const WORD = 'This is a single dictionary word.';

    public const RUNS = 'This is just repeated or sequential characters, like aaaa or 1234.';

    public const SERVICE_NAME = "Don't use CryptoZing's name.";

    public const OWN_DETAILS = "Don't use your own name or email.";

    /** Look-alike swaps undone before matching. 1, ! and | try both i and l. */
    private const SWAPS = [
        '@' => 'a', '4' => 'a', '8' => 'b', '(' => 'c', '3' => 'e', '6' => 'g', '9' => 'g',
        '#' => 'h', '0' => 'o', '$' => 's', '5' => 's', '7' => 't', '+' => 't',
    ];

    private const I_OR_L = ['1', '!', '|'];

    /** How many end numerals or symbols, next to the letters, may be swaps rather than padding. */
    private const KEEP_AT_ENDS = 3;

    /** @var array<string, array<string, true>> */
    private static array $lists = [];

    /**
     * @param  bool  $twoFactor  The account has two-factor authentication on.
     * @param  array<int, mixed>  $details  The person's own name and email.
     * @param  bool  $signedIn  Set on account settings, where two-factor can be turned on.
     */
    public function __construct(
        private readonly bool $twoFactor = false,
        private readonly array $details = [],
        private readonly bool $signedIn = false,
    ) {}

    /**
     * The rule for an existing account, plus any details typed on the form.
     *
     * @param  array<int, mixed>  $details
     */
    public static function forUser(?User $user, array $details = [], bool $signedIn = false): self
    {
        if ($user) {
            $details = [...$details, $user->name, $user->email];
        }

        return new self($user?->hasAnyTwoFactorEnabled() ?? false, $details, $signedIn);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        foreach ($this->reasons($value) as $reason) {
            $fail($reason);
        }
    }

    /**
     * Every reason the password is refused, in the order they are shown.
     *
     * @return list<string>
     */
    public function reasons(string $password): array
    {
        $reasons = [];
        $length = mb_strlen($password);

        if ($this->twoFactor && $length < self::SHORT_WITH_TWO_FACTOR) {
            $reasons[] = self::TOO_SHORT_WITH_TWO_FACTOR;
        } elseif (! $this->twoFactor && $length < self::SHORT_WITH_TWO_FACTOR) {
            $reasons[] = self::TOO_SHORT;
        } elseif (! $this->twoFactor && $length < self::LONG) {
            $reasons[] = $this->signedIn ? self::TOO_SHORT_OFFER_TWO_FACTOR : self::TOO_SHORT_SIGN_IN_FOR_TWO_FACTOR;
        }

        // Only two-factor allows a password under 15, so only it needs all three.
        $needsAll = $this->twoFactor && $length < self::LONG;
        $kinds = self::kindsUsed($password);
        if ($needsAll && $kinds < 3) {
            $reasons[] = self::MIX_ALL;
        } elseif (! $needsAll && $kinds < 2) {
            $reasons[] = self::MIX_TWO;
        }

        return [...$reasons, ...$this->blocklistReasons($password)];
    }

    /** How many of numeral, symbol, and upper-and-lower-case the password uses. */
    private static function kindsUsed(string $password): int
    {
        $numeral = preg_match('/\p{N}/u', $password) === 1;
        $symbol = preg_match('/[^\p{L}\p{N}]/u', $password) === 1;
        $mixedCase = preg_match('/\p{Lu}/u', $password) === 1 && preg_match('/\p{Ll}/u', $password) === 1;

        return (int) $numeral + (int) $symbol + (int) $mixedCase;
    }

    /** @return list<string> */
    private function blocklistReasons(string $password): array
    {
        $plain = mb_strtolower($password);
        $variants = self::variants($password);
        $reasons = [];

        if (self::listed('leaked', $plain)) {
            $reasons[] = self::LEAKED;
        } elseif (self::anyListed('leaked', $variants)) {
            $reasons[] = self::LEAKED_CHANGED;
        }

        if (self::anyListed('words', $variants)) {
            $reasons[] = self::WORD;
        }

        foreach ($variants as $variant) {
            if (self::onlyRepeatsAndRuns($variant)) {
                $reasons[] = self::RUNS;
                break;
            }
        }

        $letters = array_map(self::lettersOnly(...), $variants);
        if (in_array('cryptozing', $letters, true)) {
            $reasons[] = self::SERVICE_NAME;
        }

        if (array_intersect($letters, $this->ownDetails()) !== []) {
            $reasons[] = self::OWN_DETAILS;
        }

        return $reasons;
    }

    /**
     * The password lowercased, then with numerals and symbols taken off the
     * ends and look-alike letters swapped back. The few end characters next
     * to the letters are also tried as swaps, so "@dmin1" still reads "admin".
     *
     * @return list<string>
     */
    private static function variants(string $password): array
    {
        $chars = mb_str_split(mb_strtolower($password));
        $count = count($chars);

        $lead = 0;
        while ($lead < $count && ! self::isLetter($chars[$lead])) {
            $lead++;
        }

        $trail = 0;
        while ($trail < $count - $lead && ! self::isLetter($chars[$count - 1 - $trail])) {
            $trail++;
        }

        $cores = [implode('', $chars) => true];
        for ($keepLead = 0; $keepLead <= min($lead, self::KEEP_AT_ENDS); $keepLead++) {
            for ($keepTrail = 0; $keepTrail <= min($trail, self::KEEP_AT_ENDS); $keepTrail++) {
                $start = $lead - $keepLead;
                $core = implode('', array_slice($chars, $start, $count - $trail + $keepTrail - $start));
                if ($core !== '') {
                    $cores[$core] = true;
                }
            }
        }

        $variants = [];
        foreach (array_keys($cores) as $core) {
            $core = (string) $core;
            $variants[$core] = true;
            foreach (['i', 'l'] as $iOrL) {
                $variants[strtr($core, self::SWAPS + array_fill_keys(self::I_OR_L, $iOrL))] = true;
            }
        }

        return array_map('strval', array_keys($variants));
    }

    private static function isLetter(string $char): bool
    {
        return preg_match('/^\p{L}$/u', $char) === 1;
    }

    private static function lettersOnly(string $text): string
    {
        return (string) preg_replace('/\P{L}+/u', '', mb_strtolower($text));
    }

    /** True when the text is nothing but runs of 3 or more repeated or sequential characters. */
    private static function onlyRepeatsAndRuns(string $text): bool
    {
        $codes = array_map(mb_ord(...), mb_str_split($text));
        $count = count($codes);
        if ($count < 3) {
            return false;
        }

        $start = 0;
        while ($start < $count) {
            if ($start + 1 >= $count) {
                return false;
            }

            $step = $codes[$start + 1] - $codes[$start];
            if (abs($step) > 1) {
                return false;
            }

            $end = $start + 1;
            while ($end + 1 < $count && $codes[$end + 1] - $codes[$end] === $step) {
                $end++;
            }

            if ($end - $start + 1 < 3) {
                return false;
            }

            $start = $end + 1;
        }

        return true;
    }

    /** @return list<string> */
    private function ownDetails(): array
    {
        $details = [];
        foreach ($this->details as $detail) {
            if (! is_string($detail) || trim($detail) === '') {
                continue;
            }

            $details[] = $detail;
            $details = [...$details, ...preg_split('/\s+/u', trim($detail))];
            if (str_contains($detail, '@')) {
                $details[] = strstr($detail, '@', true);
            }
        }

        return array_values(array_filter(array_unique(array_map(self::lettersOnly(...), $details))));
    }

    /** @param  list<string>  $candidates */
    private static function anyListed(string $list, array $candidates): bool
    {
        foreach ($candidates as $candidate) {
            if (self::listed($list, $candidate)) {
                return true;
            }
        }

        return false;
    }

    private static function listed(string $list, string $candidate): bool
    {
        self::$lists[$list] ??= array_fill_keys(
            file(resource_path("passwords/{$list}.txt"), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES),
            true,
        );

        return isset(self::$lists[$list][$candidate]);
    }
}
