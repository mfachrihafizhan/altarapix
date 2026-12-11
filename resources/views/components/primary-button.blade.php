<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-cyan-500 border border-transparent rounded-sm font-semibold text-sm text-black hover:bg-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/40 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
