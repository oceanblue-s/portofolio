@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-zinc-50 border border-zinc-300 text-zinc-900 placeholder-zinc-400 focus:bg-white focus:border-purple-600 focus:ring-1 focus:ring-purple-600 rounded-xl shadow-sm px-3.5 py-2.5 transition duration-150']) }}>
