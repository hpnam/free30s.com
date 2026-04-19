@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-[#dcd6c9] bg-white text-[#1f1f1d] placeholder-[#8b8a85] focus:border-[#1f1f1d] focus:ring-2 focus:ring-[#FF4433]/30 focus:ring-offset-0 focus:outline-none rounded-md shadow-sm']) !!}>
