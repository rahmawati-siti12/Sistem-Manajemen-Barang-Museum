<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - DigiMuseum Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    @stack('styles')

    <style>
        .bg-page {
            position: fixed;
            inset: 0;
            background: url("{{ asset('images/background_crud.jpeg') }}") center/cover no-repeat fixed;
            filter: brightness(0.55);
            z-index: -1;
        }

        .navbar-admin-glass {
            background: rgba(160, 140, 125, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.18);
            padding: 16px 0;
            position: fixed;
            top: 0; left: 0; right: 0;
            width: 100%;
            z-index: 1050;
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .navbar-admin-glass .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 21px;
        }

        .navbar-admin-glass .nav-link {
            color: white !important;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: .2s;
        }
        .navbar-admin-glass .nav-link:hover {
            color: #F5EDE6 !important;
            transform: translateY(-2px);
        }

        
        .admin-wrapper {
            padding-top: 150px;
            padding-bottom: 40px;
        }

        .glass-wrapper {
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 18px;
            padding: 25px;
            border: 1px solid rgba(255,255,255,0.25);
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            margin-bottom: 50px;
        }

        @media (max-width: 768px) {
            .admin-wrapper {
                padding-top: 190px; 
            }

            .glass-wrapper {
                padding: 18px;
            }
        }

        @media (max-width: 576px) {
            .glass-wrapper {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

@unless(View::hasSection('no_bg'))
    <div class="bg-page"></div>
@endunless


<nav class="navbar navbar-expand-lg navbar-admin-glass">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-landmark"></i>
            Museum Sejarah Nasional
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarResponsive">
            <ul class="navbar-nav align-items-center gap-3">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-house-door"></i> Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('koleksi-barang') }}">
                        <i class="fa-solid fa-box-archive"></i> Koleksi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('lokasi-barang') }}">
                        <i class="fa-solid fa-location-dot"></i> Lokasi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('laporan-statistik') }}">
                        <i class="fa-solid fa-chart-bar"></i> Laporan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.index') }}">
                        <i class="fa-solid fa-users"></i> User
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                        @php $foto = auth()->user()->foto ?? null; @endphp
                        @if ($foto)
                            <img src="{{ asset('storage/' . $foto) }}" class="rounded-circle" width="38" height="38" style="object-fit: cover; border:2px solid rgba(255,255,255,0.6);">
                        @else
                            <i class="bi bi-person-circle text-white fs-4"></i>
                        @endif
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-radius: 10px;">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile') }}">
                                <i class="bi bi-person me-2"></i> Profil Saya
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger" href="#"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar
                            </a>
                        </li>
                    </ul>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </li>

            </ul>
        </div>
    </div>
</nav>

<div class="admin-wrapper container">
    @yield('konten')
</div>

@unless (View::hasSection('hide_footer'))
    @include('components.footer')
@endunless

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
@stack('modals')

</body>
</html>
