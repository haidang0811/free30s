@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#EDEDEC] text-sm font-medium leading-5 text-[#EDEDEC] focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-[#EDEDEC] opacity-70 hover:opacity-100 hover:text-[#EDEDEC] hover:border-[#EDEDEC] focus:outline-none focus:text-[#EDEDEC] focus:border-[#EDEDEC] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
