<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-0">
        <div class="d-flex align-items-center">
            <h4 class="mb-0 fw-bold">Overview</h4>
        </div>
        
        <div class="ms-auto d-flex align-items-center">
            <div class="dropdown">
                <div class="d-flex align-items-center" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="me-3 text-end d-none d-sm-block">
                        <div class="fw-semibold mb-0" style="font-size: 0.9rem;">{{ auth()->user()->name }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Administrator</div>
                    </div>
                    <div class="avatar-circle bg-primary text-white d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; font-weight: 600;">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm p-2" style="border-radius: 12px;">
                    <li><a class="dropdown-item rounded-3 py-2" href="#"><i class="fas fa-user-circle me-2"></i> Profile</a></li>
                    <li><a class="dropdown-item rounded-3 py-2 text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
