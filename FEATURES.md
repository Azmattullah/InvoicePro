# InvoicePro - Feature Documentation

InvoicePro is a premium, full-featured Invoicing SaaS platform built with Laravel 12 and Tailwind CSS v4. It provides a robust architecture for managing clients, generating professional invoices, and processing payments with ease.

---

## 🔐 Authentication & Security
*   **Secure Registration & Login**: Modern, glassmorphic auth pages with reinforced security.
*   **Email Verification**: Enforced system-wide to ensure user authenticity.
*   **Password Recovery**: Fully integrated "Forgot Password" and reset workflows.
*   **Role-Based Access Control (RBAC)**: Strict separation between **Administrators** and **Users (Clients)**.
*   **Account Suspension**: Admins can deactivate users, immediately blocking all system access.
*   **Login OTP Verification [NEW]**: Optional 2FA-style Login Email OTP verification for reinforced account security.

## 👨‍💼 User (Client) Features
*   **Smart Dashboard**: Overview of recent activity, financial summaries, and invoice status.
*   **Invoicing Engine**:
    *   Create, Edit, and Manage professional invoices.
    *   Automated PDF generation and download.
    *   Customizable tax, discount, and itemized billing.
*   **Client Management (CRM)**: Maintain a detailed database of your clients and their payment history.
*   **Payment Tracking**: Real-time tracking of received payments and pending balances.
*   **Subscription Management**: Browse and subscribe to SaaS plans to unlock advanced features.
*   **Personal Payment Gateways**: Users can configure their own gateways (Stripe, PayPal, etc.) to receive payments directly from their clients.
*   **Profile & Security**: Manage personal details and update security credentials.
*   **Public Business Profile [NEW]**: Enable a public-facing business page with a unique URL (e.g., `/p/username`) to showcase your brand.
*   **Real-time Notifications**: Web-based notification system with audio alerts for new activities.
*   **Digital Product & Downloads [NEW]**:
    *   Upload and sell digital assets (software, PDFs, licenses).
    *   Secure, expiring download links for clients.
    *   Automated delivery upon payment confirmation.
*   **Refund Request System [NEW]**:
    *   Clients can request refunds directly from their portal.
    *   Vendor-side approval/rejection workflow with automated status updates.

## 🛠 Administrator Features
*   **Centralized User Management**: Full control over users, including the ability to "Login As" any user for support.
*   **SaaS Package Designer**: Create and manage subscription plans with varying limits and features.
*   **Global Settings & Branding**:
    *   Dynamic Site Name configuration via admin panel.
    *   System-wide **Logo & Favicon** upload with robust fallback mechanisms.
    *   SMTP Configuration for reliable mail delivery.
*   **CMS & Page Management**: Create and edit dynamic public pages (About, Terms, etc.) through a custom editor.
*   **Mail Template Editor**: Customize system emails (Invoice Created, Payment Received) with a built-in template manager.
*   **Telegram Bot Integration**: Configure a Telegram bot to receive real-time system alerts and financial reports.
*   **System Diagnostics**: Advanced health monitoring dashboard to track provisioning status and core system states.

## 💳 Billing & Payment Gateways
*   **Multi-Gateway Support**: Integrated with major providers including **Stripe, PayPal, Razorpay, Paystack, Mollie, Flutterwave, Paddle, Binance Pay**, and more.
*   **Public Payment Pages**: Professional, client-facing payment pages where customers can pay invoices securely without logging in.
*   **Revenue Management**: Track platform-level SaaS revenue and individual user earnings.
*   **Advanced Multi-Currency & Language [NEW]**:
    *   Dynamic currency switcher with automated symbol and decimal handling.
    *   Multi-language support for both landing page and management dashboards.
    *   Localized date and number formatting for global compliance.

## 🎨 UI/UX & Design
*   **Glassmorphism Design**: State-of-the-art UI utilizing modern glass effects, blurs, and premium aesthetics.
*   **Tailwind CSS v4**: Built with the latest Tailwind framework for maximum performance and visual precision.
*   **Responsive Design**: Fully optimized for mobile, tablet, and desktop experiences.
*   **Micro-animations**: Subtle transitions and hover effects that make the platform feel alive and responsive.
*   **Premium Analytics [NEW]**: Enhanced, date-aware reporting engine for accurate financial and cash flow insights.

## 🚀 Technical Highlights
*   **Web Installer**: A step-by-step wizard for easy installation and initialization.
*   **Provisioning System**: Encoded system meta and licensing to protect core operational logic.
*   **Helpers & Services**: Clean, service-oriented architecture for maintainable and scalable code.
*   **Diagnostic Tools**: Built-in tools for clearing caches and verifying system configuration health.
*   **Event-Driven Mailing [NEW]**: Asynchronous, queueable mailing system using the **Event & Listener** pattern for high-performance delivery.
*   **Automated Stock Restoration [NEW]**: Self-healing model observers that automatically return items to inventory upon invoice deletion.
