<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    protected $sensitiveKeys = [
        'mail_password', 'admin_stripe_secret', 'admin_paypal_secret', 
        'admin_paystack_secret', 'admin_mollie_key', 'admin_flutterwave_secret', 
        'admin_bkash_secret', 'admin_nagad_public', 'admin_paddle_key', 
        'admin_ssl_password', 'telegram_bot_token', 'admin_binance_key', 
        'admin_binance_secret', 'admin_usdt_address'
    ];

    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        // Decrypt sensitive settings
        foreach ($this->sensitiveKeys as $key) {
            if (isset($settings[$key]) && !empty($settings[$key])) {
                try {
                    $settings[$key] = \Illuminate\Support\Facades\Crypt::decryptString($settings[$key]);
                } catch (\Exception $e) {
                    // Fail gracefully if not encrypted yet
                }
            }
        }

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token');
        
        // Handle branding uploads
        foreach (['site_logo', 'site_favicon'] as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $file = $request->file($fileKey);
                $filename = $fileKey . '_' . time() . '.' . $file->getClientOriginalExtension();
                
                // Move directly to public folder
                $file->move(public_path('uploads/branding'), $filename);
                $path = 'uploads/branding/' . $filename;
                
                // Save the path to settings
                Setting::updateOrCreate(['key' => $fileKey], ['value' => $path]);
                
                // Remove from data array so it's not processed as a string below
                unset($data[$fileKey]);
            }
        }

        // Handle maintenance_mode checkbox (since it won't be in the request if unchecked)
        $data['maintenance_mode'] = $request->has('maintenance_mode') ? '1' : '0';

        foreach ($data as $key => $value) {
            if (in_array($key, $this->sensitiveKeys) && !empty($value)) {
                $value = \Illuminate\Support\Facades\Crypt::encryptString($value);
            }
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'System settings updated securely.');
    }

    public function paymentGateway()
    {
        $gatewayKeys = [
            'admin_stripe_public_key', 'admin_stripe_secret',
            'admin_paypal_client_id', 'admin_paypal_secret',
            'admin_razorpay_key', 'admin_paystack_secret',
            'admin_mollie_key', 'admin_flutterwave_secret',
            'admin_bkash_secret', 'admin_nagad_public',
            'admin_paddle_key', 'admin_ssl_password',
            'admin_binance_key', 'admin_binance_secret', 'admin_usdt_address',
        ];

        $settings = \App\Models\Setting::whereIn('key', $gatewayKeys)->pluck('value', 'key')->toArray();

        foreach ($this->sensitiveKeys as $key) {
            if (isset($settings[$key]) && !empty($settings[$key])) {
                try {
                    $settings[$key] = \Illuminate\Support\Facades\Crypt::decryptString($settings[$key]);
                } catch (\Exception $e) {
                    // Fail gracefully
                }
            }
        }

        return view('admin.settings.payment_gateway', compact('settings'));
    }

    public function updatePaymentGateway(Request $request)
    {
        $data = $request->except('_token');

        foreach ($data as $key => $value) {
            if (in_array($key, $this->sensitiveKeys) && !empty($value)) {
                $value = \Illuminate\Support\Facades\Crypt::encryptString($value);
            }
            \App\Models\Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Payment gateway settings updated successfully.');
    }


    public function testSmtp(Request $request)
    {
        $request->validate([
            'mail_host' => 'required',
            'mail_port' => 'required',
            'mail_username' => 'required',
            'mail_password' => 'required',
            'mail_encryption' => 'required',
            'test_email' => 'required|email',
        ]);

        try {
            // Temporarily change mail config
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.transport' => 'smtp',
                'mail.mailers.smtp.host' => $request->mail_host,
                'mail.mailers.smtp.port' => $request->mail_port,
                'mail.mailers.smtp.username' => $request->mail_username,
                'mail.mailers.smtp.password' => $request->mail_password,
                'mail.mailers.smtp.encryption' => $request->mail_encryption,
                'mail.from.address' => $request->mail_from_address ?? $request->mail_username,
                'mail.from.name' => $request->mail_from_name ?? config('app.name'),
            ]);

            \Illuminate\Support\Facades\Mail::to($request->test_email)->send(new \App\Mail\TestEmail());

            return response()->json(['success' => true, 'message' => 'Test email sent successfully! Check your inbox.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'SMTP Error: ' . $e->getMessage()]);
        }
    }
}
