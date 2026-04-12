@props(['disabled' => false])

<select {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-[#3E3E3A] bg-[#111110] text-[#EDEDEC] placeholder-[#A1A09A] focus:border-[#FF4433] focus:ring-[#FF4433] rounded-none shadow-none auth-input']) !!}>
    {{ $slot }}
</select>

