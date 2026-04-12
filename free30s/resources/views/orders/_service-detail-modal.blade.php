<div
    class="fixed inset-0 z-50 hidden"
    data-role="service-details-modal"
    role="dialog"
    aria-modal="true"
    aria-hidden="true"
>
    <div class="absolute inset-0 bg-[#0a0a0a]" data-role="service-details-backdrop" style="opacity: 0.9; filter: blur(5px)"></div>
    <div class="relative z-10 flex min-h-screen items-center justify-center p-4 sm:p-6">
        <div class="border border-gray-200 w-full max-w-sm sm:max-w-md rounded-lg bg-white px-5 py-6 sm:p-6 shadow-xl ring-1 ring-black/5 dark:bg-slate-900">
            <div class="space-y-6">
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100" data-role="service-modal-title"></h3>
                    <button
                        type="button"
                        class="text-gray-400 hover:text-gray-600 focus:outline-none dark:text-gray-300 dark:hover:text-gray-100"
                        data-role="service-modal-close"
                        aria-label="{{ __('Close') }}"
                    >
                        &times;
                    </button>
                </div>
                <div class="space-y-4 text-sm text-gray-700 dark:text-gray-200">
                    <div class="whitespace-pre-line leading-relaxed mb-4" data-role="service-modal-description"></div>
                    <div class="text-sm text-gray-600 dark:text-gray-300 uppercase">
                        <span class="font-medium">{{ __('orders.unit_price') }}:</span>
                        <span data-role="service-modal-price"></span>
                    </div>
                </div>
                <div class="border-t border-dashed border-gray-300 my-4"></div>
                <div class="flex justify-end">
                    <button
                        type="button"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-wide text-gray-700 shadow-sm hover:bg-gray-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-200 dark:hover:bg-slate-800"
                        data-role="service-modal-close"
                    >
                        {{ __('Close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
