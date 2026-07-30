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
            "key": "{{ $key }}",
            "amount": "{{ $sub->plan->price * 100 }}",
            "currency": "{{ $currency }}",
            "name": "InvoicePro",
            "description": "{{ $sub->plan->name }} Plan",
            "handler": function (response){
                window.location.href = "{{ route('user.subscription.success') }}?subscription_id={{ $sub->id }}&razorpay_payment_id=" + response.razorpay_payment_id;
            },
            "prefill": {
                "name": "{{ auth()->user()->name }}",
                "email": "{{ auth()->user()->email }}"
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
