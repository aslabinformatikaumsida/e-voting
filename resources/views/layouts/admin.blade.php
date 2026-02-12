<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin E-Voting | Aslab Umsida</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
        :root {
            --sidebar-width: 250px;
            --sidebar-bg: #0054A6;
            --tblr-font-sans-serif: 'Inter', sans-serif !important;
        }

        body { 
            background-color : #F8F3F0; 
            overflow-x: hidden; 
            font-feature-settings: "cv03", "cv04", "cv11";
        }

        /* --- SIDEBAR CORE --- */
        .navbar-vertical {
            width: var(--sidebar-width) !important;
            background-color: var(--sidebar-bg) !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 1050;
        }

        /* [PERUBAHAN]: Memastikan container sidebar tidak menggunakan flex-center agar menu naik ke atas */
        .navbar-vertical .container-fluid {
            display: block !important; 
            padding: 0;
        }

        .page-wrapper {
            margin-left: var(--sidebar-width);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .page-body {
            flex: 1 0 auto;
        }

        .footer {
            flex-shrink: 0;
            background: transparent;
            padding: 2rem 0;
            border-top: 1px solid rgba(0,0,0,0.05);
        }

        /* --- DESKTOP BEHAVIOR --- */
        @media (min-width: 992px) {
            body.sidebar-toggled .navbar-vertical {
                transform: translateX(calc(var(--sidebar-width) * -1));
            }
            body.sidebar-toggled .page-wrapper {
                margin-left: 0 !important;
            }
        }

        /* --- MOBILE NAVIGATION FIX --- */
        @media (max-width: 991.98px) {
            .navbar-vertical {
                transform: translateX(calc(var(--sidebar-width) * -1));
            }
            .page-wrapper {
                margin-left: 0 !important;
            }
            body.sidebar-toggled .navbar-vertical {
                transform: translateX(0);
                box-shadow: 10px 0 15px rgba(0,0,0,0.1);
            }
            
            /* [PERUBAHAN]: Memaksa menu muncul tepat di bawah judul */
            body.sidebar-toggled .navbar-collapse {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
                margin-top: 0 !important; 
            }

            .navbar-vertical .navbar-collapse {
                padding: 0 1rem;
                flex-basis: 100%;
                flex-grow: 0; /* Ubah dari 1 ke 0 agar tidak mengambil sisa ruang bawah */
            }

            /* [PERUBAHAN]: Dropdown styling agar terlihat di background biru */
            .navbar-vertical .navbar-collapse .dropdown-menu {
                position: static;
                float: none;
                background: rgba(255, 255, 255, 0.1);
                border: none;
                padding-left: 0.5rem;
                margin: 5px 10px;
                border-radius: 8px;
                display: none;
            }

            .navbar-vertical .navbar-collapse .dropdown-menu.show {
                display: block !important;
            }

            .dropdown-item {
                color: white !important;
            }

            body.sidebar-toggled::before {
                content: "";
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 1045;
            }
        }

        /* --- UI COMPONENTS --- */
        .nav-item { margin: 2px 10px; border-radius: 8px; transition: 0.2s; }
        .nav-item:hover { background: rgba(255,255,255,0.1); }
        .nav-link { color: white !important; }
        
        .toggle-btn-inside {
            background: none; border: none; color: white;
            font-size: 1.2rem; cursor: pointer;
        }

        .btn-open-sidebar {
            position: fixed; top: 12px; left: 12px;
            z-index: 1040; display: none;
            background: var(--sidebar-bg); color: white;
            border-radius: 6px; padding: 6px 14px; border: none;
        }

        @media (min-width: 992px) {
            body.sidebar-toggled .btn-open-sidebar { display: block; }
        }
        @media (max-width: 991.98px) {
            .btn-open-sidebar { display: block; }
            body.sidebar-toggled .btn-open-sidebar { display: none; }
        }
    </style>
</head>
<body>

    <button class="btn-open-sidebar toggle-logic">
        <i class="bi bi-list me-1"></i> <span class="d-none d-sm-inline"></span>
    </button>

    <div class="page">
        <aside class="navbar navbar-vertical navbar-expand-lg">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between pt-3 pb-3 px-3">
            <h1 class="navbar-brand text-light m-0 ms-1">
                <a href="#" class="text-white text-decoration-none fw-bold" style="font-size: 1.5rem;">E-VOTING</a>
            </h1>
            <button class="toggle-btn-inside toggle-logic border-0 bg-transparent text-white">
                <i class="bi bi-x-lg d-lg-none" style="font-size: 1.5rem;"></i> 
                <i class="bi bi-chevron-left d-none d-lg-block"></i> 
            </button>
        </div>

        <div class="collapse navbar-collapse show" id="sidebar-menu">
            <ul class="navbar-nav"> 
                <li class="nav-item {{ request()->is('admin/candidates/quick-count') ? 'active' : '' }}">
                    <a class="nav-link py-2" href="{{ route('admin.quick-count') }}">
                        <span class="nav-link-icon"><i class="bi bi-speedometer2"></i></span>
                        <span class="nav-link-title">Quick Count</span>
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle py-2" href="javascript:void(0)" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="false" >
                        <span class="nav-link-icon"><i class="bi bi-grid-fill"></i></span>
                        <span class="nav-link-title">Master Data</span>
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item text-light" href="{{ route('candidate.index') }}">
                            <i class="bi bi-person-badge me-2"></i> Candidate Data
                        </a>
                        <a class="dropdown-item text-light" href="{{ route('voters.index') }}">
                            <i class="bi bi-people me-2"></i> Voter Data
                        </a>
                    </div>
                </li>

                <hr class="my-2 border-light opacity-25">
                
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" id="logout-form" class="d-none">
                        @csrf
                    </form>
                    
                    <a class="nav-link text-danger py-2" href="#" data-bs-toggle="modal" data-bs-target="#modal-logout">
                        <span class="nav-link-icon"><i class="bi bi-box-arrow-right text-light"></i></span>
                        <span class="nav-link-title text-light">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</aside>

        <main class="page-wrapper">
            <div class="page-body">
                <div class="container-xl pt-4 pt-lg-4">
                    @yield('content')
                </div>
            </div>

            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-lg-auto ms-lg-auto">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item"><a href="#" class="link-secondary">Aslab Informatika Umsida</a></li>
                                <li class="list-inline-item"><a href="#" class="link-secondary">Support</a></li>
                            </ul>
                        </div>
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">Copyright &copy; 2026 Divisi Pemrograman</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const body = document.body;
            const toggleButtons = document.querySelectorAll('.toggle-logic');

            toggleButtons.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    body.classList.toggle('sidebar-toggled');
                });
            });

            document.addEventListener('click', function(e) {
                if (window.innerWidth < 992 && 
                    body.classList.contains('sidebar-toggled') && 
                    !e.target.closest('.navbar-vertical') && 
                    !e.target.closest('.toggle-logic')) {
                    body.classList.remove('sidebar-toggled');
                }
            });
        });
    </script>

    <div class="modal modal-blur fade" id="modal-logout" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-exclamation-triangle text-danger mb-2" style="font-size: 3rem;"></i>
                <h3>Are you sure?</h3>
                <div class="text-secondary">You will be logged out of this e-voting admin session.</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <a href="#" class="btn w-100" data-bs-dismiss="modal">
                                Cancel
                            </a>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-danger w-100" onclick="document.getElementById('logout-form').submit();">
                                Logout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>