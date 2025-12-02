 <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Pro | Accueil</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font Awesome (optionnel) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                        url('https://images.unsplash.com/photo-1579684453423-f84349ef60b0?w=1920&q=80') no-repeat center;
            background-size: cover;
            padding: 140px 0;
            color: white;
            text-align: center;
        }

        .navbar-title {
            letter-spacing: 1px;
        }

        .btn-cta {
            background-color: #ff6b35;
            border: none;
        }

        .btn-cta:hover {
            background-color: #e45720;
        }

        .avatar-sm {
            width: 30px;
            height: 30px;
        }
        .avatar-title {
            width: 100%; height: 100%;
            display: flex; align-items: center; justify-content: center;
        }

        .navbar-brand:hover i {
            animation: pulse 1.2s infinite;
        }
        @keyframes pulse {
            50% { transform: scale(1.15); }
        }

        footer a { text-decoration: none; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
    <div class="container-fluid">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('accueil') }}">
            <i class="bi bi-heart-pulse fs-3 me-2"></i>
            <span class="navbar-title fw-bold fs-4">MediCare Pro</span>
        </a>

        <!-- Mobile toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Links -->
        <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
            
            <ul class="navbar-nav me-auto">
                <li class="nav-item mx-1">
                    <a href="{{ route('accueil') }}" class="nav-link px-3 d-flex align-items-center">
                        <i class="bi bi-house-door me-2"></i> Accueil
                    </a>
                </li>

                <li class="nav-item">
                        <a class="nav-link" href="contact"><i class="fas fa-envelope"></i> Contact</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="apropos"><i class="fas fa-info-circle"></i> À propos</a>
                    </li>

                @auth
                <li class="nav-item mx-1">
                    <a href="{{ route('dashboard.index') }}" class="nav-link px-3 d-flex align-items-center">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                @endauth
            </ul>

            <ul class="navbar-nav ms-auto">

                @guest
                <li class="nav-item mx-1">
                    <a href="{{ route('login') }}" class="nav-link px-3 d-flex align-items-center">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Connexion
                    </a>
                </li>

                <li class="nav-item mx-1">
                    <a href="{{ route('register') }}" class="nav-link px-3 d-flex align-items-center">
                        <i class="bi bi-person-plus me-2"></i> Inscription
                    </a>
                </li>
                @endguest

                @auth
                <li class="nav-item dropdown mx-1">
                    <a class="nav-link dropdown-toggle px-3 d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                        <div class="avatar-sm me-2">
                            <div class="avatar-title bg-white text-success rounded-circle">
                                <i class="bi bi-person-circle fs-5"></i>
                            </div>
                        </div>
                        <span>{{ Auth::user()->name }}</span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li>
                            <a class="dropdown-item py-2" href="#">
                                <i class="bi bi-person me-2 text-primary"></i> Profil
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item py-2" href="#">
                                <i class="bi bi-gear me-2 text-secondary"></i> Paramètres
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 w-100 text-start">
                                    <i class="bi bi-box-arrow-right me-2 text-danger"></i> Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <h1 class="display-4 fw-bold mb-4">Gérez votre cabinet médical en toute simplicité</h1>

        <p class="lead mb-5">
            MediCare Pro vous accompagne dans la gestion des rendez-vous, dossiers patients,
            consultations et facturation — le tout dans une interface simple et sécurisée.
        </p>

        <div class="d-flex gap-3 justify-content-center">
            <a href="#" class="btn btn-cta btn-lg">
                <i class="bi bi-play-circle me-2"></i> Voir la démo
            </a>

            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                <i class="bi bi-person-fill me-2"></i> Se connecter
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-light pt-4 mt-auto">
    <div class="container">
        <div class="row align-items-start">

            <div class="col-md-4 mb-3">
                <h5 class="fw-bold"><i class="bi bi-heart-pulse me-2"></i> MediCare Pro</h5>
                <p class="small">La plateforme moderne pour les professionnels de santé.</p>
            </div>

            <div class="col-md-4 mb-3">
                <h6 class="fw-bold">Liens rapides</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('accueil') }}" class="text-light">Accueil</a></li>
                    <li><a href="/dashboard" class="text-light">Dashboard</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-3">
                <h6 class="fw-bold">Contact</h6>
                <ul class="list-unstyled small">
                    <li><i class="bi bi-phone me-2"></i> +227 86 20 76 07</li>
                    <li><i class="bi bi-envelope me-2"></i> codelive0227@gmail.com</li>
                </ul>
            </div>

        </div>

        <hr class="border-light">
        <div class="text-center pb-3">
            <small>&copy; 2025 MediCare Pro — Tous droits réservés.</small>
        </div>
    </div>
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
