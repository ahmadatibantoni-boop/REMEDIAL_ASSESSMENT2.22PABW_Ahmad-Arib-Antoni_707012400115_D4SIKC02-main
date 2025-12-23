@auth
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">
            JobFinder
        </a>

        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarJobFinder" aria-controls="navbarJobFinder"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarJobFinder">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                </li>

                @if(auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/lowongan*') ? 'active' : '' }}"
                        href="{{ url('/admin/lowongan') }}">
                        Lowongan
                    </a>
                </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('lamaran*') ? 'active' : '' }}"
                        href="{{ route('lamaran.index') }}">
                        Lamaran
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('profile') ? 'active' : '' }}"
                        href="{{ route('profile.edit') }}">
                        Profile
                    </a>
                </li>
            </ul>

            <form method="POST" action="{{ route('logout') }}" class="d-flex">
                @csrf
                <button class="btn btn-outline-danger btn-sm" type="submit">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
@endauth