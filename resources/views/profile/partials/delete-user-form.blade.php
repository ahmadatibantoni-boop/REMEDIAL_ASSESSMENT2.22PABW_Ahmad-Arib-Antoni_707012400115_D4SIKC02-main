<div class="alert alert-danger d-flex align-items-start rounded-3 shadow-sm mt-4">
    <i class="bi bi-exclamation-octagon-fill fs-3 me-3"></i>
    <div class="flex-grow-1">
        <h6 class="fw-bold mb-1">Delete Account</h6>
        <p class="small mb-3">
            Once deleted, your account and all associated data will be permanently removed.
        </p>
        <form method="POST" action="{{ route('profile.destroy') }}"
              onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.')">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-light border-danger text-danger fw-semibold px-3" type="submit">
                <i class="bi bi-trash me-1"></i> Delete Account
            </button>
        </form>
    </div>
</div>