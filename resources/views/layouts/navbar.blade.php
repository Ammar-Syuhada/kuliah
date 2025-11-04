<!-- resources/views/layouts/navbar.blade.php -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">Sistem Akademik</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" aria-controls="navbarNav" 
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('mahasiswa*') ? 'active' : '' }}" 
                       href="{{ route('mahasiswa.index') }}">
                        Mahasiswa
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('matakuliah*') ? 'active' : '' }}" 
                       href="{{ route('matakuliah.index') }}">
                        Mata Kuliah
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dosen*') ? 'active' : '' }}" 
                       href="{{ route('dosen.index') }}">
                        Dosen
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>
