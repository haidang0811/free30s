@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#FF4433] text-start text-base font-medium text-[#FF4433] bg-[#121211] focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-[#EDEDEC] opacity-70 hover:opacity-100 hover:text-[#FF4433] hover:bg-[#161615] hover:border-[#FF4433] focus:outline-none focus:text-[#FF4433] focus:bg-[#161615] focus:border-[#FF4433] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
