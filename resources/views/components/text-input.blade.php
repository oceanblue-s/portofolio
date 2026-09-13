@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-[#18181b] border border-zinc-700 text-white placeholder-zinc-500 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 rounded-xl shadow-sm px-3.5 py-2.5 transition duration-150']) }}>
