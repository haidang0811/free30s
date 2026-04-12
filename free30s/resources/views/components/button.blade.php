<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center justify-center px-5 py-1.5 border border-[#1b1b18] bg-[#1b1b18] text-white text-sm leading-normal transition ease-in-out duration-150 hover:bg-black hover:border-black focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] disabled:opacity-50 dark:bg-[#eeeeec] dark:border-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white dark:hover:border-white rounded-none'
]) }}>
    {{ $slot }}
</button>
