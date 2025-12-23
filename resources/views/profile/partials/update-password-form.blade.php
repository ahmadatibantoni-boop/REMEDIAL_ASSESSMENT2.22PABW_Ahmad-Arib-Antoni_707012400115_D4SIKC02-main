<div class="card border-0 shadow-sm rounded-3 mt-4">
    <div class="card-body">
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <h5 class="fw-bold text-primary mb-4 d-flex align-items-center">
                <i class="bi bi-lock-fill me-2"></i> Ubah Password
            </h5>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-shield-lock me-1 text-secondary"></i> Password Saat Ini
                </label>
                <input type="password" name="current_password" class="form-control rounded-2 shadow-sm" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-key me-1 text-secondary"></i> Password Baru
                </label>
                <input type="password" name="password" class="form-control rounded-2 shadow-sm" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-check2-circle me-1 text-secondary"></i> Konfirmasi Password Baru
                </label>
                <input type="password" name="password_confirmation" class="form-control rounded-2 shadow-sm" required>
            </div>

            <div class="text-end">
                <button class="btn btn-warning btn-sm fw-semibold px-4" type="submit">
                    <i class="bi bi-arrow-repeat me-1"></i> Update Password
                </button>
            </div>
        </form>
    </div>
</div>