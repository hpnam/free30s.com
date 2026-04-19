@props(['disabled' => false])

<select {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-[#3E3E3A] bg-[#111110] text-[#EDEDEC] placeholder-[#A1A09A] focus:border-[#6E6E6A] focus:ring-0 focus:ring-offset-0 focus:outline-none rounded-none shadow-none auth-input']) !!}>
    {{ $slot }}
</select>
