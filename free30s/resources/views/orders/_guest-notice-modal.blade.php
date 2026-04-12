<div
    class="fixed inset-0 z-50 hidden"
    data-role="guest-notice-modal"
    role="dialog"
    aria-modal="true"
    aria-hidden="true"
>
    <div class="absolute inset-0 bg-[#0a0a0a]" data-role="guest-notice-backdrop" style="opacity: 0.9; filter: blur(5px)"></div>
    <div class="relative z-10 flex min-h-screen items-center justify-center p-4 sm:p-6">
        <div class="border border-gray-200 w-full max-w-sm sm:max-w-md rounded-lg bg-white px-5 py-6 sm:p-6 shadow-xl ring-1 ring-black/5 dark:bg-slate-900">
            <div class="space-y-6">
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                        {{ __('LOG IN NOW TO UNLOCK THE ENHANCED EXPERIENCE!') }}
                    </h3>
                    <button
                        type="button"
                        class="text-gray-400 hover:text-gray-600 focus:outline-none dark:text-gray-300 dark:hover:text-gray-100"
                        data-role="guest-notice-close"
                        aria-label="{{ __('Close') }}"
                    >
                        &times;
                    </button>
                </div>
                <div class="space-y-4 text-sm text-gray-700 dark:text-gray-200">
                    <p class="leading-relaxed" data-role="guest-notice-message">
                        {{ __('fast_sampling.guest_notice') }}
                    </p>
                </div>
                <div class="border-t border-dashed border-gray-300 my-4"></div>
                <div class="flex justify-end gap-3">
                    @if (Route::has('login'))
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center rounded-md border border-red-500 bg-red-500 px-3 py-1.5 text-xs font-semibold uppercase tracking-wide text-white shadow-sm hover:bg-red-600 hover:border-red-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
                            data-role="guest-notice-login"
                        >
                            {{ __('Log in to your account') }}
                        </a>
                    @endif
                    <button
                        type="button"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-wide text-gray-700 shadow-sm hover:bg-gray-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-200 dark:hover:bg-slate-800"
                        data-role="guest-notice-close"
                    >
                        {{ __('Close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
