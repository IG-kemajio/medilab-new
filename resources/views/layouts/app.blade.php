<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - mediLAB</title>

    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6.4 CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            overflow: hidden;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            flex-direction: column;
        }

        .wrapper {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        .sidebar {
            background: linear-gradient(135deg, #0084d6 0%, #0066cc 100%);
            width: 255px;
            height: 100%;
            padding: 20px 0;
            overflow-y: auto;
            transition: transform 0.3s ease, width 0.3s ease;
            z-index: 1000;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar.collapsed a span,
        .sidebar.collapsed .sidebar-section {
            display: none;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
            text-align: center;
        }

        .sidebar-header h4 {
            color: white;
            margin: 0;
            font-size: 1.3rem;
        }

        .sidebar.collapsed .sidebar-header h4 {
            font-size: 1.5rem;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }

        .sidebar.collapsed a {
            padding: 12px;
            justify-content: center;
        }

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.1);
            border-left-color: white;
        }

        .sidebar a i {
            min-width: 20px;
        }

        .sidebar-section {
            color: rgba(255,255,255,0.6);
            padding: 15px 20px 10px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 20px;
        }

        .main-wrapper {
            display: flex;
            flex-direction: column;
            flex: 1;
            overflow: hidden;
        }

        .topbar {
            background: white;
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .topbar .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #0084d6;
        }

        .topbar .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .toggle-btn {
            background: none;
            border: none;
            color: #0084d6;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0;
        }

        .content-area {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        .alert {
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .card {
            border-radius: 5px;
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .btn {
            border-radius: 5px;
            padding: 8px 16px;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: #0084d6;
            border-color: #0084d6;
        }

        .btn-primary:hover {
            background-color: #0066cc;
            border-color: #0066cc;
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
            }

            .sidebar a span,
            .sidebar-section {
                display: none;
            }

            .sidebar a {
                padding: 12px;
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: absolute;
                left: -100%;
                top: 60px;
                transition: left 0.3s ease;
                max-height: calc(100vh - 60px);
                overflow-y: auto;
            }

            .sidebar.show {
                left: 0;
            }

            .sidebar a span {
                display: inline;
            }

            .sidebar-section {
                display: block;
            }

            .sidebar a {
                padding: 12px 20px;
                justify-content: flex-start;
            }

            .main-wrapper {
                width: 100%;
            }

            .content-area {
                padding: 15px;
            }

            .topbar {
                padding: 10px 15px;
            }

            .topbar .logo {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 576px) {
            .topbar {
                flex-direction: column;
                gap: 10px;
            }

            .topbar .user-menu {
                width: 100%;
                justify-content: space-between;
            }

            h2 {
                font-size: 1.3rem;
            }

            .card-body {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- SIDEBAR -->
        <nav class="sidebar" id="sidebar">
          <div class="sidebar-header">
    <h4 style="color: white;"><i class="fas fa-hospital"></i> mediLAB</h4>
</div>

            <a href="{{ route('dashboard') }}"><i class="fas fa-chart-line"></i> <span>Dashboard</span></a>

            @if(auth()->user()->hasAnyRole(['Secrétaire', 'Médecin', 'Admin']))
                <div class="sidebar-section">Gestion</div>
                <a href="{{ route('patients.index') }}"><i class="fas fa-users"></i> <span>Patients</span></a>
                <a href="{{ route('rendezvous.index') }}"><i class="fas fa-calendar"></i> <span>Rendez-vous</span></a>
            @endif

            @if(auth()->user()->hasAnyRole(['Médecin', 'Admin']))
                <div class="sidebar-section">Médical</div>
                <a href="{{ route('consultations.index') }}"><i class="fas fa-stethoscope"></i> <span>Consultations</span></a>
                <a href="{{ route('examens-medicaux.index') }}"><i class="fas fa-microscope"></i> <span>Examens</span></a>
                <a href="{{ route('dossiers-medicaux.index') }}"><i class="fas fa-folder-medical"></i> <span>Dossiers</span></a>
                <a href="{{ route('prescriptions.index') }}"><i class="fas fa-prescription-bottle"></i> <span>Prescriptions</span></a>
            @endif

            @if(auth()->user()->hasAnyRole(['Pharmacien', 'Admin']))
                <div class="sidebar-section">Pharmacie</div>
                <a href="{{ route('medicaments.index') }}"><i class="fas fa-pills"></i> <span>Médicaments</span></a>
                <a href="{{ route('stocks.index') }}"><i class="fas fa-warehouse"></i> <span>Stocks</span></a>
            @endif

            @if(auth()->user()->hasAnyRole(['Secrétaire', 'Pharmacien', 'Admin']))
                <div class="sidebar-section">Facturation</div>
                <a href="{{ route('factures.index') }}"><i class="fas fa-receipt"></i> <span>Factures</span></a>
            @endif

            @if(auth()->user()->hasRole('Admin'))
                <div class="sidebar-section">Admin</div>
                <a href="{{ route('employes.index') }}"><i class="fas fa-briefcase"></i> <span>Employés</span></a>
            @endif
              @auth
        <a href="{{ route('chat.index') }}"><i class="fas fa-comments"></i> <span>Chat IA</span></a>
    @endauth
@auth
    <a href="{{ route('messages.index') }}">
        <i class="fas fa-comments"></i>
        <span>Messages</span>
        <span class="badge bg-danger" id="msgBadge" style="display:none;">0</span>
    </a>
@endauth



        </nav>

        <!-- MAIN -->
        <div class="main-wrapper">
            <!-- TOPBAR -->
            <div class="topbar">
                <div class="user-menu">
    <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-info position-relative me-2">
        <i class="fas fa-bell"></i>
        @if(auth()->user()->notifications()->whereNull('read_at')->count() > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ auth()->user()->notifications()->whereNull('read_at')->count() }}
            </span>
        @endif

    </a>
    <span>{{ auth()->user()->nom ?? 'Admin' }}</span>
    <!-- ... reste du code ... -->
</div>
                <div class="d-flex align-items-center gap-3">
                    <button class="toggle-btn" id="sidebarToggle" title="Toggle Sidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <span class="logo">mediLAB</span>
                </div>
                <div class="user-menu">
                    <span>{{ auth()->user()->nom ?? 'Admin' }}</span>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- CONTENT -->
            <div class="content-area">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        sidebarToggle.addEventListener('click', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.toggle('collapsed');
            } else {
                sidebar.classList.toggle('show');
            }
        });

        if (window.innerWidth <= 768) {
            document.querySelectorAll('.sidebar a').forEach(link => {
                link.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                });
            });
        }

        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });
    </script>
</body>
</html>>
