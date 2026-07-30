<?php

namespace Database\Seeders;

use App\Models\MailTemplate;
use Illuminate\Database\Seeder;

class MailTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'key' => 'verification',
                'subject' => 'Confirm your email address - {site_name}',
                'content' => '
                    <h1 style="color: #1e293b; font-size: 24px; font-weight: 800; margin-bottom: 16px;">Welcome to {site_name}!</h1>
                    <p style="color: #475569; font-size: 16px; line-height: 24px; margin-bottom: 24px;">We\'re excited to have you on board. Before we get started, please confirm your email address by clicking the button below:</p>
                    <table border="0" cellpadding="0" cellspacing="0" style="width: 100%; margin-bottom: 24px;">
                        <tr>
                            <td align="center">
                                <a href="{verify_url}" style="background-color: #2563eb; border-radius: 12px; color: #ffffff; display: inline-block; font-size: 16px; font-weight: 700; line-height: 56px; text-align: center; text-decoration: none; width: 240px; -webkit-text-size-adjust: none;">Confirm Email</a>
                            </td>
                        </tr>
                    </table>
                    <p style="color: #64748b; font-size: 14px; line-height: 20px;">If the button doesn\'t work, you can copy and paste this link into your browser: <br> <a href="{verify_url}" style="color: #2563eb;">{verify_url}</a></p>
                ',
                'variables' => ['site_name', 'verify_url', 'user_name']
            ],
            [
                'key' => 'password_reset',
                'subject' => 'Reset your password - {site_name}',
                'content' => '
                    <h1 style="color: #1e293b; font-size: 24px; font-weight: 800; margin-bottom: 16px;">Password Reset Request</h1>
                    <p style="color: #475569; font-size: 16px; line-height: 24px; margin-bottom: 24px;">Hi {user_name}, you recently requested to reset your password for your {site_name} account. Use the button below to set a new one:</p>
                    <table border="0" cellpadding="0" cellspacing="0" style="width: 100%; margin-bottom: 24px;">
                        <tr>
                            <td align="center">
                                <a href="{reset_url}" style="background-color: #ef4444; border-radius: 12px; color: #ffffff; display: inline-block; font-size: 16px; font-weight: 700; line-height: 56px; text-align: center; text-decoration: none; width: 240px; -webkit-text-size-adjust: none;">Reset Password</a>
                            </td>
                        </tr>
                    </table>
                    <p style="color: #64748b; font-size: 14px; line-height: 20px;">This password reset link will expire in 60 minutes. If you did not request a password reset, please ignore this email.</p>
                ',
                'variables' => ['site_name', 'reset_url', 'user_name']
            ],
            [
                'key' => 'client_congrats',
                'subject' => 'Welcome aboard! - {site_name}',
                'content' => '
                    <h1 style="color: #1e293b; font-size: 24px; font-weight: 800; margin-bottom: 16px;">Hello {client_name}!</h1>
                    <p style="color: #475569; font-size: 16px; line-height: 24px; margin-bottom: 24px;">We are pleased to inform you that you have been added as a client at <strong>{vendor_name}</strong>. We look forward to working with you!</p>
                    <div style="background-color: #f8fafc; border-radius: 16px; padding: 24px; margin-bottom: 24px; border: 1px solid #e2e8f0;">
                        <p style="margin: 0; color: #64748b; font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Partner Details</p>
                        <p style="margin: 8px 0 0; color: #1e293b; font-size: 18px; font-weight: 800;">{vendor_name}</p>
                    </div>
                    <p style="color: #475569; font-size: 16px; line-height: 24px;">You will receive automated invoice notifications and payment receipts through this email.</p>
                ',
                'variables' => ['site_name', 'client_name', 'vendor_name']
            ],
            [
                'key' => 'invoice_created',
                'subject' => 'New Invoice {invoice_number} from {vendor_name}',
                'content' => '
                    <h1 style="color: #1e293b; font-size: 24px; font-weight: 800; margin-bottom: 16px;">New Invoice Received</h1>
                    <p style="color: #475569; font-size: 16px; line-height: 24px; margin-bottom: 24px;">Hi {client_name}, a new invoice has been generated for your recent services at <strong>{vendor_name}</strong>.</p>
                    <div style="background-color: #f8fafc; border-radius: 16px; padding: 24px; margin-bottom: 24px; border: 1px solid #e2e8f0;">
                        <table style="width: 100%;">
                            <tr>
                                <td style="color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase;">Invoice Number</td>
                                <td align="right" style="color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase;">Amount Due</td>
                            </tr>
                            <tr>
                                <td style="color: #1e293b; font-size: 18px; font-weight: 800;">#{invoice_number}</td>
                                <td align="right" style="color: #2563eb; font-size: 18px; font-weight: 800;">{invoice_amount}</td>
                            </tr>
                        </table>
                    </div>
                    <table border="0" cellpadding="0" cellspacing="0" style="width: 100%; margin-bottom: 24px;">
                        <tr>
                            <td align="center">
                                <a href="{payment_url}" style="background-color: #2563eb; border-radius: 12px; color: #ffffff; display: inline-block; font-size: 16px; font-weight: 700; line-height: 56px; text-align: center; text-decoration: none; width: 240px; -webkit-text-size-adjust: none;">Pay Online</a>
                            </td>
                        </tr>
                    </table>
                    <p style="color: #64748b; font-size: 14px; line-height: 20px;">Please complete the payment by {due_date} to avoid any service interruptions.</p>
                ',
                'variables' => ['site_name', 'client_name', 'vendor_name', 'invoice_number', 'invoice_amount', 'payment_url', 'due_date']
            ],
            [
                'key' => 'invoice_paid',
                'subject' => 'Payment Receipt for Invoice {invoice_number}',
                'content' => '
                    <div style="text-align: center; margin-bottom: 24px;">
                        <div style="background-color: #ecfdf5; color: #059669; border-radius: 50%; width: 64px; height: 64px; line-height: 64px; font-size: 32px; display: inline-block; margin-bottom: 16px;">✓</div>
                        <h1 style="color: #1e293b; font-size: 24px; font-weight: 800; margin: 0;">Payment Successful!</h1>
                    </div>
                    <p style="color: #475569; font-size: 16px; line-height: 24px; margin-bottom: 24px; text-align: center;">Thank you, {client_name}. Your payment for invoice <strong>#{invoice_number}</strong> has been received and processed.</p>
                    <div style="background-color: #f0fdf4; border-radius: 16px; padding: 24px; margin-bottom: 24px; border: 1px solid #bbfc9;">
                        <table style="width: 100%;">
                            <tr>
                                <td style="color: #15803d; font-size: 14px; font-weight: 700;">Transaction Reference</td>
                                <td align="right" style="color: #15803d; font-size: 14px; font-weight: 700;">Amount Paid</td>
                            </tr>
                            <tr>
                                <td style="color: #166534; font-size: 16px; font-weight: 800;">{transaction_id}</td>
                                <td align="right" style="color: #166534; font-size: 24px; font-weight: 900;">{amount_paid}</td>
                            </tr>
                        </table>
                    </div>
                    <p style="color: #64748b; font-size: 14px; line-height: 20px; text-align: center;">A copy of this receipt has been saved to your account history.</p>
                ',
                'variables' => ['site_name', 'client_name', 'invoice_number', 'transaction_id', 'amount_paid']
            ],
            [
                'key' => 'plan_purchased',
                'subject' => 'Subscription Confirmed - {plan_name}',
                'content' => '
                    <h1 style="color: #1e293b; font-size: 24px; font-weight: 800; margin-bottom: 16px;">Welcome to Premium!</h1>
                    <p style="color: #475569; font-size: 16px; line-height: 24px; margin-bottom: 24px;">Hi {user_name}, your subscription to the <strong>{plan_name}</strong> tier is now active. You now have access to all premium features!</p>
                    <div style="background-color: #f8fafc; border-radius: 16px; padding: 24px; margin-bottom: 24px; border: 1px solid #e2e8f0;">
                        <table style="width: 100%;">
                            <tr>
                                <td style="color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase;">Selected Plan</td>
                                <td align="right" style="color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase;">Billing Cycle</td>
                            </tr>
                            <tr>
                                <td style="color: #1e293b; font-size: 18px; font-weight: 800;">{plan_name}</td>
                                <td align="right" style="color: #1e293b; font-size: 18px; font-weight: 800;">{billing_cycle}</td>
                            </tr>
                        </table>
                    </div>
                    <p style="color: #475569; font-size: 16px; line-height: 24px;">You can manage your subscription and download invoices anytime from your dashboard.</p>
                ',
                'variables' => ['site_name', 'user_name', 'plan_name', 'billing_cycle']
            ],
            [
                'key' => 'invoice_reminder_before',
                'subject' => 'Friendly Reminder: Invoice {invoice_number} is due soon',
                'content' => '
                    <h1 style="color: #1e293b; font-size: 24px; font-weight: 800; margin-bottom: 16px;">Payment Reminder</h1>
                    <p style="color: #475569; font-size: 16px; line-height: 24px; margin-bottom: 24px;">Hi {client_name}, this is a friendly reminder that invoice <strong>#{invoice_number}</strong> from <strong>{vendor_name}</strong> is due on <strong>{due_date}</strong>.</p>
                    <div style="background-color: #f8fafc; border-radius: 16px; padding: 24px; margin-bottom: 24px; border: 1px solid #e2e8f0;">
                        <table style="width: 100%;">
                            <tr>
                                <td style="color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase;">Invoice Number</td>
                                <td align="right" style="color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase;">Total Amount</td>
                            </tr>
                            <tr>
                                <td style="color: #1e293b; font-size: 18px; font-weight: 800;">#{invoice_number}</td>
                                <td align="right" style="color: #2563eb; font-size: 18px; font-weight: 800;">{invoice_amount}</td>
                            </tr>
                        </table>
                    </div>
                    <table border="0" cellpadding="0" cellspacing="0" style="width: 100%; margin-bottom: 24px;">
                        <tr>
                            <td align="center">
                                <a href="{payment_url}" style="background-color: #2563eb; border-radius: 12px; color: #ffffff; display: inline-block; font-size: 16px; font-weight: 700; line-height: 56px; text-align: center; text-decoration: none; width: 240px; -webkit-text-size-adjust: none;">Pay Now</a>
                            </td>
                        </tr>
                    </table>
                    <p style="color: #64748b; font-size: 14px; line-height: 20px;">Ignore this message if you have already sent the payment. Thank you for your business!</p>
                ',
                'variables' => ['site_name', 'client_name', 'vendor_name', 'invoice_number', 'invoice_amount', 'payment_url', 'due_date']
            ],
            [
                'key' => 'invoice_reminder_on_due',
                'subject' => 'URGENT: Invoice {invoice_number} is Due Today!',
                'content' => '
                    <div style="background-color: #fffbeb; padding: 40px 20px; font-family: \'Inter\', sans-serif;">
                        <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 24px; padding: 48px; border: 1px solid #fde68a; box-shadow: 0 10px 25px -5px rgba(217, 119, 6, 0.1);">
                            <div style="margin-bottom: 32px;">
                                <div style="width: 48px; height: 48px; background-color: #fef3c7; border-radius: 12px; padding: 12px; margin-bottom: 24px;">
                                    <svg style="width: 24px; height: 24px; color: #d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <h1 style="color: #92400e; font-size: 28px; font-weight: 900; margin: 0 0 12px 0; letter-spacing: -0.025em;">Due Today</h1>
                                <p style="color: #64748b; font-size: 16px; line-height: 1.6; margin: 0;">Hi {client_name}, this is a reminder that your invoice from <strong>{vendor_name}</strong> is due for payment today, <strong>{due_date}</strong>.</p>
                            </div>

                            <div style="background-color: #fff7ed; border-radius: 20px; padding: 24px; margin-bottom: 32px; border: 1px solid #ffedd5;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                                    <span style="color: #9a3412; font-size: 12px; font-weight: 800; text-transform: uppercase;">Reference</span>
                                    <span style="color: #9a3412; font-size: 12px; font-weight: 800; text-transform: uppercase; text-align: right;">Total Outstanding</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="color: #7c2d12; font-size: 20px; font-weight: 800;">#{invoice_number}</span>
                                    <span style="color: #ea580c; font-size: 20px; font-weight: 900; text-align: right;">{invoice_amount}</span>
                                </div>
                            </div>

                            <div style="text-align: center;">
                                <a href="{payment_url}" style="background-color: #ea580c; color: #ffffff; padding: 16px 40px; border-radius: 16px; font-size: 16px; font-weight: 700; text-decoration: none; display: inline-block; box-shadow: 0 10px 15px -3px rgba(234, 88, 12, 0.4); border: 1px solid #f97316;">Process Payment Now</a>
                            </div>

                            <div style="margin-top: 48px; background-color: #fffbeb; border-radius: 16px; padding: 20px; border-left: 4px solid #fde68a;">
                                <p style="color: #92400e; font-size: 13px; font-weight: 600; margin: 0;">Payment tip: Prompt settlement ensures uninterrupted service and helps maintain a healthy business relationship.</p>
                            </div>
                        </div>
                    </div>
                ',
                'variables' => ['site_name', 'client_name', 'vendor_name', 'invoice_number', 'invoice_amount', 'payment_url', 'due_date']
            ],
            [
                'key' => 'invoice_reminder_after',
                'subject' => 'URGENT: Your invoice {invoice_number} is Overdue',
                'content' => '
                    <div style="background-color: #fef2f2; padding: 40px 20px; font-family: \'Inter\', sans-serif;">
                        <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 24px; padding: 48px; border: 1px solid #fee2e2; box-shadow: 0 10px 25px -5px rgba(153, 27, 27, 0.1);">
                            <div style="margin-bottom: 32px;">
                                <div style="width: 48px; height: 48px; background-color: #fee2e2; border-radius: 12px; padding: 12px; margin-bottom: 24px;">
                                    <svg style="width: 24px; height: 24px; color: #991b1b;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                </div>
                                <h1 style="color: #991b1b; font-size: 28px; font-weight: 900; margin: 0 0 12px 0; letter-spacing: -0.025em;">Overdue Alert</h1>
                                <p style="color: #64748b; font-size: 16px; line-height: 1.6; margin: 0;">Hi {client_name}, our records show that payment for invoice <strong>#{invoice_number}</strong> from <strong>{vendor_name}</strong> is now overdue. It was originally due on <strong>{due_date}</strong>.</p>
                            </div>

                            <div style="background-color: #fff1f2; border-radius: 20px; padding: 24px; margin-bottom: 32px; border: 1px solid #ffe4e6;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                                    <span style="color: #be123c; font-size: 12px; font-weight: 800; text-transform: uppercase;">Invoice ID</span>
                                    <span style="color: #be123c; font-size: 12px; font-weight: 800; text-transform: uppercase; text-align: right;">Total Overdue</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="color: #9f1239; font-size: 20px; font-weight: 800;">#{invoice_number}</span>
                                    <span style="color: #e11d48; font-size: 20px; font-weight: 900; text-align: right;">{invoice_amount}</span>
                                </div>
                            </div>

                            <div style="text-align: center;">
                                <a href="{payment_url}" style="background-color: #e11d48; color: #ffffff; padding: 16px 40px; border-radius: 16px; font-size: 16px; font-weight: 700; text-decoration: none; display: inline-block; box-shadow: 0 10px 15px -3px rgba(225, 29, 72, 0.4); border: 1px solid #f43f5e;">Settle Balance Immediately</a>
                            </div>

                            <div style="margin-top: 48px; padding-top: 32px; border-top: 1px solid #f1f5f9; text-align: center;">
                                <p style="color: #64748b; font-size: 13px; line-height: 20px;">If you have already made the payment, please disregard this notice. Otherwise, please prioritize this settlement to avoid further action.</p>
                            </div>
                        </div>
                    </div>
                ',
                'variables' => ['site_name', 'client_name', 'vendor_name', 'invoice_number', 'invoice_amount', 'payment_url', 'due_date']
            ],
        ];

        foreach ($templates as $template) {
            MailTemplate::updateOrCreate(['key' => $template['key']], [
                'subject' => $template['subject'],
                'content' => $template['content'],
                'variables' => $template['variables'],
            ]);
        }
    }
}
