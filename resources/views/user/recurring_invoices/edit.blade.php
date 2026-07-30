@extends('user.layout')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ __('Edit Recurring Template') }}</h1>
            <p class="text-slate-500 text-sm mt-1">{{ __('Modify the automation schedule or invoice contents.') }}</p>
        </div>
        <a href="{{ route('user.recurring-invoices.index') }}" class="text-slate-500 hover:text-slate-700 text-sm font-medium flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            {{ __('Back to List') }}
        </a>
    </div>

    <form method="POST" action="{{ route('user.recurring-invoices.update', $recurringInvoice) }}" id="invoiceForm">
        @csrf @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left side: Form -->
            <div class="md:col-span-2 space-y-6">
                <!-- Schedule Information -->
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">{{ __('Schedule & Client') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Select Client') }}</label>
                            <select name="client_id" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg block p-2.5" required>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ $recurringInvoice->client_id == $client->id ? 'selected' : '' }}>{{ $client->name }} ({{ $client->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Frequency') }}</label>
                            <select name="frequency" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg block p-2.5" required>
                                <option value="daily" {{ $recurringInvoice->frequency == 'daily' ? 'selected' : '' }}>{{ __('Daily') }}</option>
                                <option value="weekly" {{ $recurringInvoice->frequency == 'weekly' ? 'selected' : '' }}>{{ __('Weekly') }}</option>
                                <option value="bi-weekly" {{ $recurringInvoice->frequency == 'bi-weekly' ? 'selected' : '' }}>{{ __('Bi-Weekly') }}</option>
                                <option value="monthly" {{ $recurringInvoice->frequency == 'monthly' ? 'selected' : '' }}>{{ __('Monthly') }}</option>
                                <option value="quarterly" {{ $recurringInvoice->frequency == 'quarterly' ? 'selected' : '' }}>{{ __('Quarterly') }}</option>
                                <option value="semi-annually" {{ $recurringInvoice->frequency == 'semi-annually' ? 'selected' : '' }}>{{ __('Semi-Annually') }}</option>
                                <option value="yearly" {{ $recurringInvoice->frequency == 'yearly' ? 'selected' : '' }}>{{ __('Yearly') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Status') }}</label>
                            <select name="status" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg block p-2.5" required>
                                <option value="active" {{ $recurringInvoice->status == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                <option value="paused" {{ $recurringInvoice->status == 'paused' ? 'selected' : '' }}>{{ __('Paused') }}</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-[10px] text-slate-400 italic">{{ __('Note: Start date cannot be changed once established. Next run is scheduled for') }} {{ $recurringInvoice->next_generation_date->format('M d, Y') }}.</p>
                        </div>
                    </div>
                </div>

                <!-- Items list -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">{{ __('Invoice Items Content') }}</h3>
                        <button type="button" onclick="addItem()" class="inline-flex items-center text-primary-600 hover:text-primary-700 text-xs font-bold uppercase tracking-widest">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-0h6m-6 0H6"></path></svg>
                            {{ __('Add Item') }}
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-500" id="itemTable">
                            <thead class="text-[10px] text-slate-400 uppercase bg-slate-50/30">
                                <tr>
                                    <th scope="col" class="px-6 py-3 font-semibold">{{ __('Type/Product') }}</th>
                                    <th scope="col" class="px-6 py-3 font-semibold">{{ __('Description') }}</th>
                                    <th scope="col" class="px-6 py-3 font-semibold w-24">{{ __('Qty') }}</th>
                                    <th scope="col" class="px-6 py-3 font-semibold w-32">{{ __('Price') }}</th>
                                    <th scope="col" class="px-6 py-3 font-semibold w-20"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($recurringInvoice->items as $index => $item)
                                <tr class="item-row">
                                    <td class="px-4 py-3 min-w-[150px]">
                                        <select name="items[{{ $index }}][product_id]" onchange="onProductSelect(this, {{ $index }})" class="w-full bg-slate-50 border border-slate-100 text-slate-900 text-xs rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2">
                                            <option value="">{{ __('Manual Entry') }}</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                    {{ $product->name }} (Stock: {{ $product->new_stock }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="text" name="items[{{ $index }}][name]" class="w-full bg-transparent border-0 focus:ring-0 text-slate-900" value="{{ $item->item_name }}" required>
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="number" name="items[{{ $index }}][quantity]" class="qty-input w-full bg-slate-50 border border-slate-100 text-slate-900 text-center rounded-lg block p-2" value="{{ $item->quantity }}" min="1" required>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="relative">
                                            <span class="absolute left-2 top-2 text-slate-400 font-bold">{{ $recurringInvoice->currency_symbol }}</span>
                                            <input type="number" name="items[{{ $index }}][unit_price]" class="price-input w-full bg-slate-50 border border-slate-100 text-slate-900 pl-6 pr-2 py-2 rounded-lg block text-right" step="0.01" value="{{ $item->unit_price }}" required>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($index > 0)
                                            <button type="button" onclick="this.closest('tr').remove(); calculateTotals();" class="text-slate-300 hover:text-red-500 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">{{ __('Adjustments & Notes') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Tax Rate') }} (%)</label>
                            <input type="number" name="tax_rate" id="tax_rate" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg block p-2.5 adjustment-input" value="{{ $recurringInvoice->tax_rate }}" min="0" max="100" step="0.01">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Discount Amount') }} ({{ $recurringInvoice->currency_symbol }})</label>
                            <input type="number" name="discount_amount" id="discount_amount" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg block p-2.5 adjustment-input" value="{{ $recurringInvoice->discount_amount }}" step="0.01">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Template Notes') }}</label>
                            <textarea name="notes" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg block p-2.5" rows="3">{{ $recurringInvoice->notes }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right side: Summary -->
            <div class="space-y-6">
                <div class="bg-slate-900 p-6 rounded-xl border border-slate-800 shadow-xl text-white sticky top-6">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-6">{{ __('Template Summary') }}</h3>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center pb-4 border-b border-slate-800">
                            <span class="text-sm text-slate-400">{{ __('Subtotal') }}</span>
                            <span class="text-sm font-semibold"><span>{{ $recurringInvoice->currency_symbol }}</span><span id="displaySubtotal">{{ number_format($recurringInvoice->subtotal, 2) }}</span></span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-slate-800">
                            <span class="text-sm text-slate-400">{{ __('Tax') }}</span>
                            <span class="text-sm font-semibold"><span>{{ $recurringInvoice->currency_symbol }}</span><span id="displayTaxAmount">{{ number_format($recurringInvoice->tax, 2) }}</span></span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-slate-800">
                            <span class="text-sm text-slate-400">{{ __('Discount') }}</span>
                            <span class="text-sm font-semibold">-<span>{{ $recurringInvoice->currency_symbol }}</span><span id="displayDiscount">{{ number_format($recurringInvoice->discount_amount, 2) }}</span></span>
                        </div>
                        <div class="flex justify-between items-center pt-2">
                            <span class="text-lg font-bold">{{ __('Total per Run') }}</span>
                            <span class="text-2xl font-black text-primary-400"><span>{{ $recurringInvoice->currency_symbol }}</span><span id="displayTotal">{{ number_format($recurringInvoice->total, 2) }}</span></span>
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-8 py-3 px-4 bg-primary-600 hover:bg-primary-500 text-white font-bold rounded-xl shadow-lg shadow-primary-900/20 transition-all duration-200">
                        {{ __('Update Template') }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
const products = @json($products);
let itemIndex = {{ $recurringInvoice->items->count() }};

function onProductSelect(select, index) {
    const productId = select.value;
    const product = products.find(p => p.id == productId);
    const row = select.closest('tr');
    
    if (product) {
        row.querySelector(`input[name="items[${index}][name]"]`).value = product.name;
        row.querySelector(`input[name="items[${index}][unit_price]"]`).value = product.price;
    } else {
        row.querySelector(`input[name="items[${index}][name]"]`).value = "";
        row.querySelector(`input[name="items[${index}][unit_price]"]`).value = "0.00";
    }
    calculateTotals();
}

function addItem() {
    let rowHTML = `<tr class="item-row">
        <td class="px-4 py-3 min-w-[150px]">
            <select name="items[${itemIndex}][product_id]" onchange="onProductSelect(this, ${itemIndex})" class="w-full bg-slate-50 border border-slate-100 text-slate-900 text-xs rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2">
                <option value="">{{ __('Manual Entry') }}</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->new_stock }})</option>
                @endforeach
            </select>
        </td>
        <td class="px-4 py-3">
            <input type="text" name="items[${itemIndex}][name]" class="w-full bg-transparent border-0 focus:ring-0 text-slate-900 placeholder-slate-300" required>
        </td>
        <td class="px-4 py-3">
            <input type="number" name="items[${itemIndex}][quantity]" class="qty-input w-full bg-slate-50 border border-slate-100 text-slate-900 text-center rounded-lg block p-2" value="1" min="1" required>
        </td>
        <td class="px-4 py-3 text-right">
            <div class="relative">
                <span class="absolute left-2 top-2 text-slate-400 font-bold">{{ $recurringInvoice->currency_symbol }}</span>
                <input type="number" name="items[${itemIndex}][unit_price]" class="price-input w-full bg-slate-50 border border-slate-100 text-slate-900 pl-6 pr-2 py-2 rounded-lg block text-right" step="0.01" required>
            </div>
        </td>
        <td class="px-4 py-3 text-center">
            <button type="button" onclick="this.closest('tr').remove(); calculateTotals();" class="text-slate-300 hover:text-red-500 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
        </td>
    </tr>`;
    
    document.querySelector('#itemTable tbody').insertAdjacentHTML('beforeend', rowHTML);
    itemIndex++;
    attachListeners();
}

function calculateTotals() {
    let subtotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        subtotal += (qty * price);
    });

    const taxRate = parseFloat(document.getElementById('tax_rate').value) || 0;
    const discount = parseFloat(document.getElementById('discount_amount').value) || 0;
    
    const taxAmount = (subtotal * taxRate) / 100;
    const total = (subtotal + taxAmount) - discount;

    document.getElementById('displaySubtotal').innerText = subtotal.toFixed(2);
    document.getElementById('displayTaxAmount').innerText = taxAmount.toFixed(2);
    document.getElementById('displayDiscount').innerText = discount.toFixed(2);
    document.getElementById('displayTotal').innerText = Math.max(0, total).toFixed(2);
}

function attachListeners() {
    document.querySelectorAll('.qty-input, .price-input, .adjustment-input').forEach(input => {
        input.addEventListener('input', calculateTotals);
    });
}

attachListeners();
</script>
@endsection
