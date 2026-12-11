@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-700 bg-ink-800 text-gray-100 placeholder-gray-500 focus:border-cyan-500 focus:ring-cyan-500/40 rounded-sm shadow-sm']) }}>
