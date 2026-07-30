<!DOCTYPE html>
<html>
<head>
    <title>Razorpay Checkout</title>
</head>
<body onload="document.getElementById('pay-button').click()">
    <div style="text-align: center; margin-top: 50px; font-family: sans-serif;">
        <h2>Connecting to Razorpay...</h2>
        <p>Please do not refresh the page.</p>
        <button id="pay-button" style="display:none;">Pay with Razorpay</button>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var options = {
            "key": "{{ $gateway->credentials['key_id'] }}",
            "amount": "{{ $invoice->total * 100 }}",
            "currency": "{{ strtoupper($gateway->currency) }}",
            "name": "{{ $invoice->user->name }}",
            "description": "Invoice #{{ $invoice->invoice_number }}",
            "handler": function (response){
                window.location.href = "{{ route('public.invoice.success', $invoice->payment_hash) }}?razorpay_payment_id=" + response.razorpay_payment_id;
            },
            "prefill": {
                "name": "{{ $invoice->client->name }}",
                "email": "{{ $invoice->client->email }}"
            },
            "theme": {
                "color": "#4f46e5"
            }
        };
        var rzp1 = new Razorpay(options);
        document.getElementById('pay-button').onclick = function(e){
            rzp1.open();
            e.preventDefault();
        }
    </script>
</body>
</html>
