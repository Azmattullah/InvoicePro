@extends('user.layout')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ __('Create Invoice') }}</h1>
            <p class="text-slate-500 text-sm mt-1">{{ __('Fill in the details below to generate a professional invoice.') }}</p>
        </div>
        <a href="{{ route('user.invoices.index') }}" class="text-slate-500 hover:text-slate-700 text-sm font-medium flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            {{ __('Back to List') }}
        </a>
    </div>

    <form method="POST" action="{{ route('user.invoices.store') }}" id="invoiceForm">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left side: Form -->
            <div class="md:col-span-2 space-y-6">
                <!-- Client & Currency Selection -->
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">{{ __('Invoice Information') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Select Client') }}</label>
                                <select name="client_id" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2.5" required>
                                    <option value="" disabled selected>{{ __('Choose a client...') }}</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->email }})</option>
                                    @endforeach
                                </select>
                                <p class="text-[10px] text-slate-400 mt-1">{{ __("Don't see your client?") }} <a href="{{ route('user.clients.create') }}" class="text-primary-600 hover:underline">{{ __('Add new client') }}</a></p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Due Date') }}</label>
                                <input type="date" name="due_date" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2.5" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                            </div>
                        </div>

                        <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                             <div>
                                <label class="flex items-center cursor-pointer group">
                                    <div class="relative">
                                        <input type="checkbox" name="reminder_enabled" value="1" class="sr-only peer" checked onchange="document.getElementById('reminder_options').classList.toggle('hidden', !this.checked)">
                                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-primary-600"></div>
                                    </div>
                                    <span class="ml-3 text-sm font-bold text-slate-900 group-hover:text-primary-600 transition-colors uppercase tracking-widest">{{ __('Enable Reminders') }}</span>
                                </label>
                                <p class="text-[10px] text-slate-400 mt-1">{{ __('Automatically notify client before and after due date.') }}</p>
                            </div>

                            <div id="reminder_options">
                                <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Reminder Schedule') }}</label>
                                <div class="flex flex-wrap gap-2">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="reminder_settings[]" value="-3" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500" checked>
                                        <span class="ml-2 text-xs text-slate-600">{{ __('3 days before') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="reminder_settings[]" value="0" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500" checked>
                                        <span class="ml-2 text-xs text-slate-600">{{ __('On due date') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="reminder_settings[]" value="7" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500" checked>
                                        <span class="ml-2 text-xs text-slate-600">{{ __('7 days after') }}</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        @if(Schema::hasTable('addons') && \App\Models\Addon::where('name', 'CurrencyLangueage')->where('is_active', true)->exists())
                        <div class="md:col-span-2 pt-4 border-t border-slate-100">
                            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Select Currency') }}</label>
                            <select name="currency_code" id="currency_selector" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2.5">
                                <option value="USD" data-symbol="$">USD ($)</option>
                                <option value="EUR" data-symbol="€">EUR (€)</option>
                                <option value="GBP" data-symbol="£">GBP (£)</option>
                                <option value="JPY" data-symbol="¥">JPY (¥)</option>
                                <option value="INR" data-symbol="₹">INR (₹)</option>
                                <option value="BDT" data-symbol="৳">BDT (৳)</option>
                            </select>
                            <input type="hidden" name="currency_symbol" id="currency_symbol_input" value="$">
                        </div>
                        @else
                            <input type="hidden" name="currency_code" value="USD">
                            <input type="hidden" name="currency_symbol" value="$">
                        @endif
                    </div>
                </div>

                <!-- Items list -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">{{ __('Invoice Items') }}</h3>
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
                                <tr class="item-row">
                                    <td class="px-4 py-3 min-w-[150px]">
                                        <select name="items[0][product_id]" onchange="onProductSelect(this, 0)" class="w-full bg-slate-50 border border-slate-100 text-slate-900 text-xs rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2">
                                            <option value="">{{ __('Manual Entry') }}</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->new_stock }})</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="text" name="items[0][name]" class="w-full bg-transparent border-0 focus:ring-0 text-slate-900 placeholder-slate-300" placeholder="{{ __('Web Design Services') }}" required>
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="number" name="items[0][quantity]" class="qty-input w-full bg-slate-50 border border-slate-100 text-slate-900 text-center rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2" value="1" min="1" required>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="relative">
                                            <span class="absolute left-2 top-2 text-slate-400 currency-symbol-display">$</span>
                                            <input type="number" name="items[0][unit_price]" class="price-input w-full bg-slate-50 border border-slate-100 text-slate-900 pl-6 pr-2 py-2 rounded-lg focus:ring-primary-500 focus:border-primary-500 block text-right" step="0.01" placeholder="0.00" required>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <!-- No delete for first row -->
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Adjustments (Tax & Promo) -->
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm mt-6">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">{{ __('Adjustments') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Tax Rate') }} (%)</label>
                            <input type="number" name="tax_rate" id="tax_rate" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2.5 adjustment-input" placeholder="0" min="0" max="100" step="0.01">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Promo Code') }}</label>
                            <input type="text" name="promo_code" id="promo_code" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2.5" placeholder="e.g. SAVE10">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Discount Amount') }} (<span class="currency-symbol-display">$</span>)</label>
                            <input type="number" name="discount_amount" id="discount_amount" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2.5 adjustment-input" placeholder="0.00" step="0.01">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right side: Summary & Submit -->
            <div class="space-y-6">
                <!-- Summary Card -->
                <div class="bg-slate-900 p-6 rounded-xl border border-slate-800 shadow-xl text-white">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-6">{{ __('Summary') }}</h3>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center pb-4 border-b border-slate-800">
                            <span class="text-sm text-slate-400">{{ __('Subtotal') }}</span>
                            <span class="text-sm font-semibold"><span class="currency-symbol-display">$</span><span id="displaySubtotal">0.00</span></span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-slate-800">
                            <span class="text-sm text-slate-400">{{ __('Tax') }} (<span id="displayTaxRate">0</span>%)</span>
                            <span class="text-sm font-semibold"><span class="currency-symbol-display">$</span><span id="displayTaxAmount">0.00</span></span>
                        </div>
                        <div class="flex justify-between items-center pb-6 border-b border-slate-800">
                            <span class="text-sm text-slate-400">{{ __('Discount') }}</span>
                            <span class="text-sm font-semibold"><span class="currency-symbol-display">$</span><span id="displayDiscount">0.00</span></span>
                        </div>
                        <div class="flex justify-between items-center pt-2">
                            <span class="text-lg font-bold">{{ __('Total') }}</span>
                            <span class="text-2xl font-black text-primary-400"><span class="currency-symbol-display">$</span><span id="displayTotal">0.00</span></span>
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-8 py-3 px-4 bg-primary-600 hover:bg-primary-500 text-white font-bold rounded-xl shadow-lg shadow-primary-900/20 transition-all duration-200 transform active:scale-95">
                        {{ __('Generate & Send') }}
                    </button>
                    
                    <p class="text-[10px] text-slate-500 text-center mt-4">
                        {{ __('By clicking, you will create a pending invoice.') }}
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
const products = @json($products);
let itemIndex = 1;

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
            <input type="text" name="items[${itemIndex}][name]" class="w-full bg-transparent border-0 focus:ring-0 text-slate-900 placeholder-slate-300" placeholder="{{ __('Additional Service') }}" required>
        </td>
        <td class="px-4 py-3">
            <input type="number" name="items[${itemIndex}][quantity]" class="qty-input w-full bg-slate-50 border border-slate-100 text-slate-900 text-center rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2" value="1" min="1" required>
        </td>
        <td class="px-4 py-3 text-right">
            <div class="relative">
                <span class="absolute left-2 top-2 text-slate-400 currency-symbol-display">${getSelectedSymbol()}</span>
                <input type="number" name="items[${itemIndex}][unit_price]" class="price-input w-full bg-slate-50 border border-slate-100 text-slate-900 pl-6 pr-2 py-2 rounded-lg focus:ring-primary-500 focus:border-primary-500 block text-right" step="0.01" placeholder="0.00" required>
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

function getSelectedSymbol() {
    const selector = document.getElementById('currency_selector');
    if (!selector) return '$';
    return selector.options[selector.selectedIndex].getAttribute('data-symbol');
}

function updateCurrencyDisplays() {
    const symbol = getSelectedSymbol();
    document.querySelectorAll('.currency-symbol-display').forEach(el => el.innerText = symbol);
    const input = document.getElementById('currency_symbol_input');
    if (input) input.value = symbol;
    calculateTotals();
}

if (document.getElementById('currency_selector')) {
    document.getElementById('currency_selector').addEventListener('change', updateCurrencyDisplays);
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
    document.getElementById('displayTaxRate').innerText = taxRate;
    document.getElementById('displayTaxAmount').innerText = taxAmount.toFixed(2);
    document.getElementById('displayDiscount').innerText = discount.toFixed(2);
    document.getElementById('displayTotal').innerText = Math.max(0, total).toFixed(2);
}

function attachListeners() {
    document.querySelectorAll('.qty-input, .price-input, .adjustment-input').forEach(input => {
        input.removeEventListener('input', calculateTotals);
        input.addEventListener('input', calculateTotals);
    });
}

// CSRF Token for AJAX
const csrfToken = "{{ csrf_token() }}";

document.getElementById('invoiceForm').addEventListener('submit', async function(e) {
    if (this.dataset.verified === "true") return;
    
    e.preventDefault();
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.innerText;
    
    // Disable button and show loading
    submitBtn.disabled = true;
    submitBtn.innerText = "{{ __('Checking Stock...') }}";

    // Gather items
    const items = [];
    document.querySelectorAll('.item-row').forEach(row => {
        const productSelect = row.querySelector(`select[name$="[product_id]"]`);
        const quantityInput = row.querySelector(`input[name$="[quantity]"]`);
        if (productSelect && productSelect.value) {
            items.push({ 
                product_id: productSelect.value, 
                quantity: parseInt(quantityInput.value) || 0 
            });
        }
    });

    if (items.length === 0) {
        this.dataset.verified = "true";
        this.submit();
        return;
    }

    try {
        const response = await fetch("{{ route('user.invoices.check-stock.post') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            },
            body: JSON.stringify({ items: items })
        });

        if (response.ok) {
            this.dataset.verified = "true";
            this.submit();
        } else {
            const data = await response.json();
            const errorContainer = document.getElementById('stock-error-message');
            errorContainer.innerHTML = '';
            
            if (data.errors && data.errors.length > 0) {
                data.errors.forEach(err => {
                    const p = document.createElement('p');
                    p.className = 'flex items-start gap-2';
                    p.innerHTML = `<svg class="w-4 h-4 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> <span>${err}</span>`;
                    errorContainer.appendChild(p);
                });
            } else {
                errorContainer.innerText = "{{ __('Insufficient stock for some items.') }}";
            }
            
            // Show Modal
            const modal = new Modal(document.getElementById('stock-error-modal'));
            modal.show();
            
            submitBtn.disabled = false;
            submitBtn.innerText = originalBtnText;
        }
    } catch (error) {
        console.error("Stock check failed:", error);
        alert("{{ __('An error occurred while checking stock. Please try again.') }}");
        submitBtn.disabled = false;
        submitBtn.innerText = originalBtnText;
    }
});

// Initial setup
attachListeners();
</script>
@include('user.invoices.stock_modal')
@endsection
