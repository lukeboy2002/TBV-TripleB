<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center gap-2 rounded-2xl px-5 py-3 text-sm font-bold transition disabled:opacity-60 focus:outline-none focus:ring-2 focus:ring-blue/60 bg-red-500 text-white shadow-lg shadow-red-500/20 hover:bg-red-400']) }}>
    {{ $slot }}
</button>
