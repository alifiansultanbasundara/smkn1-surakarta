@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" data-flash-toast="{{ session('success') }}" data-flash-type="success">
        <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" data-flash-toast="{{ session('error') }}" data-flash-type="error">
        <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert" data-flash-toast="{{ session('warning') }}" data-flash-type="warning">
        <i class="bi bi-exclamation-circle-fill me-2" aria-hidden="true"></i>
        {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if(session('password_sementara'))
    <div class="alert alert-info border-2 shadow-sm" role="alert">
        <div class="fw-bold mb-1">
            <i class="bi bi-key-fill me-1" aria-hidden="true"></i> Password Sementara (Tampil Satu Kali)
        </div>
        <div>
            Username: <code>{{ session('password_sementara.username') }}</code> &middot;
            Password: <code class="user-select-all fs-6">{{ session('password_sementara.password') }}</code>
        </div>
        <div class="small text-muted mt-1">Catat atau serahkan langsung kepada pemilik akun. Setelah halaman ditutup, password tidak dapat dilihat lagi.</div>
    </div>
@endif
