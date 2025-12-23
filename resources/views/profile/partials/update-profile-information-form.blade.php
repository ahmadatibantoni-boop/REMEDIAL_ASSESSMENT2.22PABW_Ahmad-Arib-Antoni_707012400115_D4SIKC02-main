<div class="card border-0 shadow-sm rounded-3 mt-4">
    <div class="card-body">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <h5 class="fw-bold text-primary mb-4 d-flex align-items-center">
                <i class="bi bi-person-circle me-2"></i> Update Profil
            </h5>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-person me-1 text-secondary"></i> Nama
                </label>
                <input type="text" name="name" 
                       class="form-control rounded-2 shadow-sm" 
                       value="{{ old('name', auth()->user()->name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-envelope me-1 text-secondary"></i> Email
                </label>
                <input type="email" name="email" 
                       class="form-control rounded-2 shadow-sm" 
                       value="{{ old('email', auth()->user()->email) }}" required>
            </div>

            <div class="text-end">
                <button class="btn btn-primary btn-sm fw-semibold px-4" type="submit">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>