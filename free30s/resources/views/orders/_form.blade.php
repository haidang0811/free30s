@csrf
<input type="hidden" name="redirect_to" value="orders-index">
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Service -->
    <div>
        <label for="service_code" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Service') }}</label>
        <select name="service_code" id="service_code" required class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">-- {{ __('Select a service') }} --</option>
            @foreach($services as $service)
                <option
                    value="{{ $service->code }}"
                    data-name="{{ $service->name }}"
                    data-price="{{ $service->unit_price }}"
                    data-description="{{ e($service->description) }}"
                    @selected(old('service_code') == $service->code)
                >{{ $service->name }} - {{ number_format($service->unit_price, 2) }} {{ __('currency.xu') }}</option>
            @endforeach
        </select>
        <button
            type="button"
            class="mt-2 text-xs font-semibold text-indigo-600 hover:text-indigo-500 focus:outline-none hidden"
            data-role="service-details-trigger"
        >
            {{ __('orders.view_details') }}
        </button>
    </div>

    <!-- URL -->
    <div>
        <label for="url" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('URL') }}</label>
        <x-input id="url" class="block mt-1 w-full" type="url" name="url" :value="old('url')" required />
    </div>

    <!-- Quantity -->
    <div>
        <label for="quantity" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Quantity') }}</label>
        <x-input id="quantity" class="block mt-1 w-full" type="number" name="quantity" :value="old('quantity', 100)" required min="1" />
        <div class="mt-2 flex flex-wrap gap-2">
            @foreach([100, 200, 300, 500, 1000, 2000] as $amount)
                <button type="button" class="quantity-shortcut px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-md hover:bg-gray-200 transition" data-amount="{{ $amount }}">
                    {{ number_format($amount) }}
                </button>
            @endforeach
        </div>
    </div>
</div>

<!-- Total Price -->
<input type="hidden" name="total_price" id="total_price_input" value="0">
<div class="space-y-4">
    <div class="flex justify-between items-center py-2">
        <label for="total_price_input" class="text-sm text-gray-600 uppercase tracking-wider">
            {{ __('Total') }}
        </label>
        
        <div class="text-right">
            <span class=" text-gray-900">
                <span id="total_price_text">0.00</span> {{ __('currency.xu') }}
            </span>
        </div>
    </div>
</div>

<div class="border-t border-dashed border-gray-300 my-4"></div>
