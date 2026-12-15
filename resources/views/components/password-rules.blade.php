@props(['twoFactor' => false])

<div {{ $attributes->merge(['class' => 'text-sm']) }}>
    <ul class="list-disc space-y-0.5 ps-5">
        @if ($twoFactor)
            <li>{{ __('At least 8 characters') }}</li>
            <li>{{ __('Under 15: a numeral, a symbol, and upper and lower case') }}</li>
            <li>{{ __('15 or more: any two of those') }}</li>
        @else
            <li>{{ __('At least 15 characters') }}</li>
            <li>{{ __('Two of these: a numeral, a symbol, upper and lower case') }}</li>
        @endif
    </ul>
    @unless ($twoFactor)
        <p class="mt-1">{{ __('Two-factor authentication lowers the minimum to 8, using all three.') }}</p>
    @endunless
</div>
