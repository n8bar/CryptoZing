<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Rules\NewPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PasswordRulesTest extends TestCase
{
    use RefreshDatabase;

    private const NAME = 'Avery Quinn';

    private const EMAIL = 'aq-ledger@example.test';

    private const STRONG = 'Tidal-Lantern-Orbit-42';

    /** @return array<string, array{string}> */
    public static function places(): array
    {
        return ['sign-up' => ['sign-up'], 'account' => ['account'], 'reset' => ['reset']];
    }

    /** @return array<string, array{string}> */
    public static function placesWithAccounts(): array
    {
        return ['account' => ['account'], 'reset' => ['reset']];
    }

    /** @return array<string, array{string, string}> */
    public static function refusals(): array
    {
        return [
            'under 8' => ['Aa1!xyz', NewPassword::TOO_SHORT],
            'one kind at 15' => ['vqmzplkrtwnbxcd7', NewPassword::MIX_TWO],
            'leaked' => ['avengedsevenfold', NewPassword::LEAKED],
            'leaked with swaps' => ['P@ssw0rd2024!!!!', NewPassword::LEAKED_CHANGED],
            'leaked with ends added' => ['1Password!', NewPassword::LEAKED_CHANGED],
            'dictionary word' => ['Internationally1', NewPassword::WORD],
            'dictionary word with swaps' => ['Int3rnati0nally!', NewPassword::WORD],
            'repeats' => ['Aaaaaaaaaaaaaaa1!', NewPassword::RUNS],
            'runs' => ['1234abcd1234abcd!', NewPassword::RUNS],
            'service name' => ['CryptoZing2026!!', NewPassword::SERVICE_NAME],
            'service name with swaps' => ['Crypt0Z1ng-2026!', NewPassword::SERVICE_NAME],
            'own name' => ['AveryQuinn2026!!', NewPassword::OWN_DETAILS],
            'own first name' => ['Avery-2026!!!!!!', NewPassword::OWN_DETAILS],
            'own email' => ['AqLedger#2026!!!', NewPassword::OWN_DETAILS],
        ];
    }

    /** @return array<string, array{string, string, string}> */
    public static function refusalsInEachPlace(): array
    {
        $cases = [];
        foreach (array_keys(self::places()) as $place) {
            foreach (self::refusals() as $label => [$password, $reason]) {
                $cases["{$place}: {$label}"] = [$place, $password, $reason];
            }

            $cases["{$place}: 8 to 14"] = [$place, 'Vq7#mZ2pLk', $place === 'account'
                ? NewPassword::TOO_SHORT_OFFER_TWO_FACTOR
                : NewPassword::TOO_SHORT_SIGN_IN_FOR_TWO_FACTOR];
        }

        return $cases;
    }

    /** @return array<string, array{string, string, string}> */
    public static function twoFactorRefusalsInEachPlace(): array
    {
        $cases = [];
        foreach (array_keys(self::placesWithAccounts()) as $place) {
            $cases["{$place}: under 8"] = [$place, 'Aa1!xyz', NewPassword::TOO_SHORT_WITH_TWO_FACTOR];
            $cases["{$place}: under 15 without all three"] = [$place, 'vqmzplk7#rt', NewPassword::MIX_ALL];
            $cases["{$place}: leaked with swaps"] = [$place, 'P@ssw0rd!', NewPassword::LEAKED_CHANGED];
            $cases["{$place}: dictionary word with ends added"] = [$place, 'Xylophone7!', NewPassword::WORD];
        }

        return $cases;
    }

    #[DataProvider('refusalsInEachPlace')]
    public function test_each_rule_refuses_in_each_place(string $place, string $password, string $reason): void
    {
        $this->assertContains($reason, $this->passwordErrors($place, $password));
    }

    #[DataProvider('twoFactorRefusalsInEachPlace')]
    public function test_each_two_factor_rule_refuses_in_each_place(string $place, string $password, string $reason): void
    {
        $this->assertContains($reason, $this->passwordErrors($place, $password, twoFactor: true));
    }

    #[DataProvider('places')]
    public function test_a_strong_password_is_set_in_each_place(string $place): void
    {
        $this->assertSame([], $this->passwordErrors($place, self::STRONG));
        $this->assertTrue(Hash::check(self::STRONG, User::where('email', self::EMAIL)->sole()->password));
    }

    #[DataProvider('placesWithAccounts')]
    public function test_two_factor_allows_8_with_all_three(string $place): void
    {
        $this->assertSame([], $this->passwordErrors($place, 'Vq7#mZ2pLk', twoFactor: true));
    }

    #[DataProvider('placesWithAccounts')]
    public function test_two_factor_allows_two_kinds_at_15(string $place): void
    {
        $this->assertSame([], $this->passwordErrors($place, 'vqmzplkrtwnbxcd7#', twoFactor: true));
    }

    public function test_every_reason_shows_at_once(): void
    {
        $this->assertSame(
            [NewPassword::TOO_SHORT_SIGN_IN_FOR_TWO_FACTOR, NewPassword::MIX_TWO, NewPassword::LEAKED, NewPassword::WORD],
            $this->passwordErrors('sign-up', 'password'),
        );
    }

    public function test_existing_short_passwords_keep_working(): void
    {
        $user = User::factory()->create(['password' => Hash::make('short')]);

        $this->post('/login', ['email' => $user->email, 'password' => 'short']);

        $this->assertAuthenticatedAs($user);
    }

    public function test_sign_up_shows_the_15_character_rules(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('At least 15 characters')
            ->assertSee('Two-factor authentication lowers the minimum to 8, using all three.');
    }

    public function test_account_settings_show_the_account_s_own_rules(): void
    {
        $user = $this->person();
        $this->actingAs($user)->get('/profile')
            ->assertSee('At least 15 characters')
            ->assertSee('Two-factor authentication lowers the minimum to 8, using all three.');

        $user->forceFill(['two_factor_email_enabled_at' => now()])->save();
        $this->actingAs($user)->get('/profile')
            ->assertSee('At least 8 characters')
            ->assertSee('15 or more: any two of those')
            ->assertDontSee('Two-factor authentication lowers the minimum to 8, using all three.');
    }

    public function test_account_settings_link_the_two_factor_offer(): void
    {
        $user = $this->person();

        $this->actingAs($user)->from('/profile')->put('/password', [
            'current_password' => 'password',
            'password' => 'Vq7#mZ2pLk',
            'password_confirmation' => 'Vq7#mZ2pLk',
        ]);

        $this->actingAs($user)->get('/profile')
            ->assertSee('<a href="#two-factor" class="underline">two-factor authentication</a>', false);
    }

    public function test_reset_shows_the_account_s_own_rules_only_for_a_valid_link(): void
    {
        $user = $this->person(twoFactor: true);
        $token = Password::broker()->createToken($user);

        $this->get('/reset-password/'.$token.'?email='.urlencode(self::EMAIL))
            ->assertSee('At least 8 characters');

        $this->get('/reset-password/not-the-token?email='.urlencode(self::EMAIL))
            ->assertSee('At least 15 characters')
            ->assertDontSee('At least 8 characters');
    }

    public function test_a_bad_reset_link_does_not_reveal_two_factor(): void
    {
        $this->person(twoFactor: true);

        $errors = $this->post('/reset-password', [
            'token' => 'not-the-token',
            'email' => self::EMAIL,
            'password' => 'Vq7#mZ2pLk',
            'password_confirmation' => 'Vq7#mZ2pLk',
        ])->baseResponse->getSession()->get('errors')->get('password');

        $this->assertContains(NewPassword::TOO_SHORT_SIGN_IN_FOR_TWO_FACTOR, $errors);
    }

    /** @return list<string> */
    private function passwordErrors(string $place, string $password, bool $twoFactor = false): array
    {
        $body = ['password' => $password, 'password_confirmation' => $password];

        $response = match ($place) {
            'sign-up' => $this->post('/register', [...$body, 'name' => self::NAME, 'email' => self::EMAIL]),
            'account' => $this->actingAs($this->person($twoFactor))->from('/profile')
                ->put('/password', [...$body, 'current_password' => 'password']),
            'reset' => $this->resetWith($body, $twoFactor),
        };

        $bag = $place === 'account' ? 'updatePassword' : 'default';

        return $this->errorsIn($response, $bag);
    }

    /** @param  array<string, string>  $body */
    private function resetWith(array $body, bool $twoFactor): TestResponse
    {
        $user = $this->person($twoFactor);

        return $this->post('/reset-password', [
            ...$body,
            'token' => Password::broker()->createToken($user),
            'email' => self::EMAIL,
        ]);
    }

    private function person(bool $twoFactor = false): User
    {
        return User::factory()->create([
            'name' => self::NAME,
            'email' => self::EMAIL,
            'two_factor_email_enabled_at' => $twoFactor ? now() : null,
        ]);
    }

    /** @return list<string> */
    private function errorsIn(TestResponse $response, string $bag): array
    {
        $errors = $response->baseResponse->getSession()?->get('errors');

        return $errors ? $errors->getBag($bag)->get('password') : [];
    }
}
