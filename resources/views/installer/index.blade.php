<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install InvoicePro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .install-card { width: 100%; max-width: 500px; }
    </style>
</head>
<body>
<div class="install-card">
    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center py-4">
            <h4>InvoicePro Installation</h4>
        </div>
        <div class="card-body p-4">
            <p>Welcome to the InvoicePro setup. This will prepare your database and create the initial admin account.</p>
            
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form method="POST" action="/install">
                @csrf
                <div class="mb-3">
                    <div class="form-text">System will automatically securely register the current domain upon installation.</div>
                </div>

                <div class="alert alert-info small">
                    <strong>Default Admin:</strong> admin@demo.com / 123456
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Run Installation</button>
                </div>
            </form>
        </div>
        <div class="card-footer text-center text-muted small">
            Please ensure your .env file is correctly configured.
        </div>
    </div>
</div>
</body>
</html>
