@props(['value'])

<label {{ $attributes->merge(['class' => 'mb-2 block text-sm font-semibold whitespace-nowrap text-slate-200']) }}>
    {{ $value ?? $slot }}
</label>
