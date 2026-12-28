@php
$linkClass = 'font-medium text-terracotta-dark underline';
@endphp

<div>
    <label class="flex cursor-pointer items-start gap-2.5 text-xs text-ink-soft">
        <input type="checkbox" name="consent" value="1" required @checked(old('consent'))
            class="mt-0.5 h-4 w-4 shrink-0 rounded border-sand-dark text-terracotta focus:ring-terracotta/30">
        <span>{{ __('I accept the terms and conditions and the privacy policy, and I agree to the use of my data to process my request.') }}</span>
    </label>
    @error('consent')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror
</div>