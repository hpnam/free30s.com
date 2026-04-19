@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center justify-center rounded-full px-4 py-2 border border-white/10 bg-white/10 text-sm font-medium leading-5 text-[#F6F2EA] shadow-[inset_0_1px_0_rgba(255,255,255,0.05)] focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center justify-center rounded-full px-4 py-2 border border-transparent text-sm font-medium leading-5 text-[#F6F2EA] opacity-72 hover:opacity-100 hover:text-[#F6F2EA] hover:border-white/10 hover:bg-white/6 focus:outline-none focus:text-[#F6F2EA] focus:border-white/10 focus:bg-white/6 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
