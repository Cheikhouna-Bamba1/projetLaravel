<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-8 py-4 bg-charcoal border border-transparent rounded-full font-black text-[10px] text-white uppercase tracking-[0.3em] hover:scale-105 active:scale-95 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 transition-all duration-300 shadow-lg shadow-charcoal/15']) }}>
    {{ $slot }}
</button>
