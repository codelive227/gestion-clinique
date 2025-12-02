<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Pro | À propos</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Animation douce */
        .fade-up {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp .7s ease forwards;
        }
        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Cards */
        .feature-card, .team-card {
            transition: .3s ease;
            border: 1px solid rgba(25, 135, 84, 0.15);
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(25,135,84,0.15) !important;
        }
        .team-card:hover {
            transform: scale(1.07);
        }
        .team-card img {
            border: 3px solid rgba(25,135,84,0.25);
            transition: .3s;
        }
        .team-card:hover img {
            border-color: rgba(25,135,84,0.55);
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#198754;">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">
                    <i class="fas fa-heartbeat me-2"></i>MediCare Pro
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"><a class="nav-link" href="{{ route('accueil') }}"><i class="fas fa-home me-1"></i>Accueil</a></li>
                        <li class="nav-item"><a class="nav-link active" href="apropos"><i class="fas fa-info-circle me-1"></i>À propos</a></li>
                        <li class="nav-item"><a class="nav-link" href="/dashboard"><i class="fas fa-chart-line me-1"></i>Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="contact"><i class="fas fa-envelope me-1"></i>Contact</a></li>

                        @guest
                        <li class="nav-item ms-2">
                            <a href="{{ route('login') }}" class="btn btn-light btn-sm text-success fw-bold">
                                <i class="fas fa-user me-1"></i>Connexion
                            </a>
                        </li>
                        @endguest

                        @auth
                        <li class="nav-item ms-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-outline-light btn-sm">
                                    <i class="fas fa-sign-out-alt me-1"></i>Déconnexion
                                </button>
                            </form>
                        </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- PAGE A PROPOS -->
    <section class="container py-5 fade-up">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="card shadow-sm border-0 mb-5">
                    <div class="card-header bg-success text-white">
                        <h2 class="mb-0"><i class="fas fa-info-circle me-2"></i>À propos de MediCare Pro</h2>
                    </div>

                    <div class="card-body p-4">

                        <!-- INTRO -->
                        <div class="row align-items-center mb-5">
                            <div class="col-md-6">
                                <img src="https://images.unsplash.com/photo-1581056771107-24ca5f033842?auto=format&fit=crop&w=800&q=80"
                                     class="img-fluid rounded shadow-sm" alt="Cabinet médical">
                            </div>

                            <div class="col-md-6">
                                <h3 class="text-success mb-3">Notre Mission</h3>
                                <p class="lead">
                                    Offrir une solution moderne, fiable et intuitive pour simplifier la gestion des cabinets médicaux au Niger et ailleurs.
                                </p>
                            </div>
                        </div>

                        <!-- FONCTIONNALITES -->
                        <h3 class="text-success mb-4"><i class="fas fa-star me-2"></i>Fonctionnalités clés</h3>

                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <div class="feature-card p-4 rounded shadow-sm h-100">
                                    <div class="text-center text-success fs-1 mb-3">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <h5 class="text-center">Gestion des RDV</h5>
                                    <p class="text-center small">Organisation intelligente, rappels automatiques et visibilité claire.</p>
                                </div>
                            </div>

                            <div class="col-md-4 mb-4">
                                <div class="feature-card p-4 rounded shadow-sm h-100">
                                    <div class="text-center text-success fs-1 mb-3">
                                        <i class="fas fa-file-medical"></i>
                                    </div>
                                    <h5 class="text-center">Dossiers Patients</h5>
                                    <p class="text-center small">Historique médical complet, sécurisé et accessible rapidement.</p>
                                </div>
                            </div>

                            <div class="col-md-4 mb-4">
                                <div class="feature-card p-4 rounded shadow-sm h-100">
                                    <div class="text-center text-success fs-1 mb-3">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <h5 class="text-center">Statistiques</h5>
                                    <p class="text-center small">Des analyses pour comprendre et optimiser votre activité.</p>
                                </div>
                            </div>
                        </div>

                        <!-- EQUIPE -->
                        <h3 class="text-success mt-5 mb-4"><i class="fas fa-users me-2"></i>Notre Équipe</h3>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <div class="team-card p-3 text-center shadow-sm rounded">
                                    <img src="https://randomuser.me/api/portraits/women/44.jpg" width="120" class="rounded-circle mb-3" />
                                    <h6 class="fw-bold">Dr. Sophie Martin</h6>
                                    <p class="text-muted small">Directrice Médicale</p>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <div class="team-card p-3 text-center shadow-sm rounded">
                                    <img src="https://randomuser.me/api/portraits/men/32.jpg" width="120" class="rounded-circle mb-3" />
                                    <h6 class="fw-bold">Pierre Lambert</h6>
                                    <p class="text-muted small">Développeur Principal</p>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <div class="team-card p-3 text-center shadow-sm rounded">
                                    <img src="https://randomuser.me/api/portraits/women/68.jpg" width="120" class="rounded-circle mb-3" />
                                    <h6 class="fw-bold">Émilie Duval</h6>
                                    <p class="text-muted small">Support & Assistance</p>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <div class="team-card p-3 text-center shadow-sm rounded">
                                    <img src="https://randomuser.me/api/portraits/men/75.jpg" width="120" class="rounded-circle mb-3" />
                                    <h6 class="fw-bold">Thomas Leroy</h6>
                                    <p class="text-muted small">Expert Sécurité & RGPD</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-dark text-light pt-4">
        <div class="container">
            <div class="row">

                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">MediCare Pro</h5>
                    <p class="small">Plateforme moderne pour les professionnels de santé.</p>
                </div>

                <div class="col-md-4 mb-3">
                    <h6 class="fw-bold">Navigation</h6>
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

            <hr class="border-secondary">
            <p class="text-center small mb-0">&copy; 2025 MediCare Pro — Tous droits réservés.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
