@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full px-4 py-3 text-start text-sm font-medium text-[#CAF763] bg-white/6 border-l-2 border-[#CAF763] focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full px-4 py-3 text-start text-sm font-medium text-[#F6F2EA] opacity-80 border-l-2 border-transparent hover:opacity-100 hover:text-[#CAF763] hover:bg-white/5 hover:border-[#CAF763] focus:outline-none focus:text-[#CAF763] focus:bg-white/5 focus:border-[#CAF763] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
