<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-3 rounded-xl font-semibold text-sm text-white transition-all duration-200 shadow-sm hover:shadow active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-[#1B4332] focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed', 'style' => 'background-color: #1B4332;']) }}>
    {{ $slot }}
</button>
