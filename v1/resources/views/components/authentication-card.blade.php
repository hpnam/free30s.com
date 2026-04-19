@props(['wide' => false])

@php
    $containerClasses = $wide
        ? 'w-full space-y-6'
        : 'w-full sm:max-w-md space-y-6';
@endphp

<div {{ $attributes->class($containerClasses) }}>
    @isset($logo)
        <div class="flex justify-center">
            {{ $logo }}
        </div>
    @endisset

    <div class="auth-card px-6 py-6 overflow-hidden">
        {{ $slot }}
    </div>
</div>
