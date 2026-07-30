<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; line-height: 1.6; color: #334155; }
        .container { max-width: 600px; margin: 0 auto; padding: 40px; }
        .header { text-align: center; margin-bottom: 40px; }
        .badge { display: inline-block; padding: 4px 12px; background: #ecfdf5; color: #059669; border-radius: 99px; font-size: 10px; font-weight: bold; text-transform: uppercase; }
        .footer { margin-top: 40px; font-size: 12px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="badge">Payment Confirmed</div>
            <h1 style="color: #0f172a; margin-top: 16px;">Thank you for your payment!</h1>
            <p style="color: #64748b;">Invoice #{{ $invoice->invoice_number }} has been marked as paid.</p>
        </div>
        
        <p>Hello {{ $invoice->client->name }},</p>
        <p>This is a confirmation that we have received your payment for invoice <strong>#{{ $invoice->invoice_number }}</strong>.</p>
        
        <div style="background: #f8fafc; padding: 24px; border-radius: 16px; margin: 24px 0; border-left: 4px solid #10b981;">
            <p style="margin: 0; font-size: 12px; text-transform: uppercase; font-weight: bold; color: #64748b;">Amount Paid</p>
            <p style="margin: 4px 0; font-size: 24px; font-weight: black; color: #0f172a;">${{ number_format($invoice->total, 2) }} USD</p>
            <p style="margin: 8px 0 0; font-size: 12px; color: #64748b;">Paid on {{ $invoice->paid_at ? $invoice->paid_at->format('M d, Y') : now()->format('M d, Y') }}</p>
        </div>

        <p>You can keep this email as a receipt for your records.</p>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ $invoice->user->name }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
