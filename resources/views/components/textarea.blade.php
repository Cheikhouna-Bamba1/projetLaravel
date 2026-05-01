@props(['disabled' => false])

<textarea @disabled($disabled) {{ $attributes->merge(['class' => 'border-charcoal/10 bg-white focus:border-indigo-600 focus:ring-indigo-600 rounded-xl shadow-sm text-sm font-bold text-charcoal placeholder:text-charcoal/20 transition-all min-h-[140px] py-3 px-6']) }}>{{ $slot }}</textarea>
