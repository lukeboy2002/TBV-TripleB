@props(['disabled' => false])

<select {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'block rounded-2xl border border-slate-700 bg-panel2 py-3 text-slate-100 placeholder:text-muted focus:border-blue focus:outline-none focus:ring-0 [color-scheme:dark] px-4']) !!}>
    {{ $slot }}
</select>




