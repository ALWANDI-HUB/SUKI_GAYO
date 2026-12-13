@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-200 focus:border-[#1B4332] focus:ring-2 focus:ring-[#1B4332]/20 rounded-xl shadow-sm text-gray-900 placeholder:text-gray-400 text-sm transition-colors duration-150']) }}>
