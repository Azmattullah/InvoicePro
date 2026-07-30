<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; line-height: 1.6; color: #334155; }
        .container { max-width: 600px; margin: 0 auto; padding: 40px; }
        .header { text-align: center; margin-bottom: 40px; }
        .button { display: inline-block; padding: 14px 28px; background-color: #2563eb; color: #ffffff; text-decoration: none; border-radius: 12px; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
        .footer { margin-top: 40px; font-size: 12px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="color: #0f172a; margin-bottom: 8px;">New Invoice Generated</h1>
            <p style="color: #64748b;">You have a new invoice from {{ $invoice->user->name }}</p>
        </div>
        
        <p>Hello {{ $invoice->client->name }},</p>
        <p>A new invoice has been generated for your recent project/service. Please find the details below:</p>
        
        <div style="background: #f8fafc; padding: 24px; border-radius: 16px; margin: 24px 0;">
            <p style="margin: 0; font-size: 12px; text-transform: uppercase; font-weight: bold; color: #64748b;">Invoice Number</p>
            <p style="margin: 4px 0 16px; font-size: 18px; font-weight: black; color: #0f172a;">#{{ $invoice->invoice_number }}</p>
            
            <p style="margin: 0; font-size: 12px; text-transform: uppercase; font-weight: bold; color: #64748b;">Total Amount</p>
            <p style="margin: 4px 0; font-size: 24px; font-weight: black; color: #2563eb;">${{ number_format($invoice->total, 2) }} USD</p>
        </div>

        <div style="text-align: center; margin: 32px 0;">
            <a href="{{ route('public.invoice.pay', $invoice->payment_hash) }}" class="button" style="color: #ffffff;">Pay Now Securely</a>
        </div>

        <p>If you have any questions, please reply to this email.</p>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ $invoice->user->name }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
