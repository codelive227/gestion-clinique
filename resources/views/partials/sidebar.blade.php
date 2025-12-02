<div class="sidebar bg-white shadow-sm d-flex flex-column border-end" style="width: 250px;">

    {{-- HEADER --}}
    <div class="sidebar-header text-center py-4 border-bottom bg-light">
        <h5 class="text-success fw-bold m-0">
            <i class="bi bi-hospital me-2"></i> MediCare Pro
        </h5>
        <small class="text-muted">Gestion Clinique</small>
    </div>

    <ul class="nav flex-column flex-grow-1">

        {{-- DASHBOARD --}}
        <li class="nav-item">
            <a href="{{ route('dashboard.index') }}"
               class="nav-link px-4 py-3 d-flex align-items-center {{ request()->routeIs('dashboard.*') ? 'active-link' : '' }}">
                <i class="bi bi-speedometer2 me-3 text-success"></i>
                <span>Tableau de bord</span>
            </a>
        </li>

   {{-- PATIENTS (MENU GLOBAL) --}}
<li class="nav-item">
    <a data-bs-toggle="collapse" href="#patientsGlobalMenu"
       class="nav-link px-4 py-3 d-flex align-items-center 
       {{ request()->routeIs('patients.*') 
       || request()->routeIs('dossiers.*') 
       || request()->routeIs('documents.*') 
       ? 'active-link' : '' }}">

        <i class="bi bi-people-fill me-3 text-primary"></i>
        <span>Patients</span>
        <i class="bi bi-caret-down ms-auto"></i>
    </a>

    <div class="collapse" id="patientsGlobalMenu">
        <ul class="nav flex-column ms-4">

            {{-- Liste Patients --}}
            <li>
                <a class="sub-link {{ request()->routeIs('patients.index') ? 'active-sublink' : '' }}"
                   href="{{ route('patients.index') }}">
                    <i class="bi bi-person-lines-fill me-2 text-primary"></i>
                    Liste des patients
                </a>
            </li>

            {{-- Ajouter Patient --}}
            <li>
                <a class="sub-link {{ request()->routeIs('patients.create') ? 'active-sublink' : '' }}"
                   href="{{ route('patients.create') }}">
                    <i class="bi bi-person-plus-fill me-2 text-success"></i>
                    Nouveau patient
                </a>
            </li>

            {{-- Dossiers médicaux --}}
            <li>
                <a class="sub-link {{ request()->routeIs('dossiers.*') ? 'active-sublink' : '' }}"
                   href="{{ route('dossiers.index') }}">
                    <i class="bi bi-journal-medical me-2 text-info"></i>
                    Dossiers médicaux
                </a>
            </li>

            {{-- Documents patients --}}
            <li>
                <a class="sub-link {{ request()->routeIs('documents.*') ? 'active-sublink' : '' }}"
                   href="{{ route('documents.index') }}">
                    <i class="bi bi-folder2-open me-2 text-secondary"></i>
                    Documents patients
                </a>
            </li>

        </ul>
    </div>
</li>


      {{-- MEDECINS --}}
<li class="nav-item">
    <a data-bs-toggle="collapse" href="#medecinsMenu"
       class="nav-link px-4 py-3 d-flex align-items-center {{ request()->routeIs('medecins.*') || request()->routeIs('specialites.*') ? 'active-link' : '' }}">
        <i class="bi bi-heart-pulse me-3 text-danger"></i>
        <span>Médecins</span>
        <i class="bi bi-caret-down ms-auto"></i>
    </a>

    <div class="collapse" id="medecinsMenu">
        <ul class="nav flex-column ms-4">

            {{-- Liste des médecins --}}
            <li>
                <a class="sub-link d-flex align-items-center {{ request()->routeIs('medecins.index') ? 'active-sublink' : '' }}"
                   href="{{ route('medecins.index') }}">
                    <i class="bi bi-list-ul me-2"></i> Liste
                </a>
            </li>

            {{-- Ajouter médecin --}}
            <li>
                <a class="sub-link d-flex align-items-center {{ request()->routeIs('medecins.create') ? 'active-sublink' : '' }}"
                   href="{{ route('medecins.create') }}">
                    <i class="bi bi-plus-circle me-2"></i> Ajouter
                </a>
            </li>

            {{-- Spécialités --}}
            <li>
                <a class="sub-link d-flex align-items-center {{ request()->routeIs('specialites.index') ? 'active-sublink' : '' }}"
                   href="{{ route('specialites.index') }}">
                    <i class="bi bi-award me-2"></i> Spécialités
                </a>
            </li>

        </ul>
    </div>
</li>

<style>
.sub-link i { font-size: 0.9rem; }
.sub-link:hover { color: #dc3545; }
.active-sublink { color: #dc3545; font-weight: 600; }
</style>


        {{-- RENDEZ-VOUS --}}
        <li class="nav-item">
            <a data-bs-toggle="collapse" href="#rdvMenu"
               class="nav-link px-4 py-3 d-flex align-items-center {{ request()->routeIs('rendezvous.*') ? 'active-link' : '' }}">
                <i class="bi bi-calendar-check me-3 text-warning"></i>
                <span>Rendez-vous</span>
                <i class="bi bi-caret-down ms-auto"></i>
            </a>
            <div class="collapse" id="rdvMenu">
                <ul class="nav flex-column ms-4">
                    <li><a class="sub-link {{ request()->routeIs('rendezvous.index') ? 'active-sublink' : '' }}" href="{{ route('rendezvous.index') }}">Liste</a></li>
                    <li><a class="sub-link {{ request()->routeIs('rendezvous.create') ? 'active-sublink' : '' }}" href="{{ route('rendezvous.create') }}">Nouveau</a></li>
                    <li><a class="sub-link {{ request()->routeIs('rendezvous.calendar') ? 'active-sublink' : '' }}" href="{{ route('rendezvous.calendar') }}">Calendrier</a></li>
                </ul>
            </div>
        </li>

        {{-- CONSULTATIONS --}}
        <li class="nav-item">
            <a data-bs-toggle="collapse" href="#consultMenu"
               class="nav-link px-4 py-3 d-flex align-items-center {{ request()->routeIs('consultations.*') ? 'active-link' : '' }}">
                <i class="bi bi-journal-medical me-3 text-info"></i>
                <span>Consultations</span>
                <i class="bi bi-caret-down ms-auto"></i>
            </a>
            <div class="collapse" id="consultMenu">
                <ul class="nav flex-column ms-4">
                    <li><a class="sub-link {{ request()->routeIs('consultations.index') ? 'active-sublink' : '' }}" href="{{ route('consultations.index') }}">Liste</a></li>
                    <li><a class="sub-link {{ request()->routeIs('consultations.create') ? 'active-sublink' : '' }}" href="{{ route('consultations.create') }}">Nouvelle</a></li>
                </ul>
            </div>
        </li>

        {{-- MÉDICAMENTS --}}
        <li class="nav-item">
            <a href="{{ route('medicaments.index') }}"
               class="nav-link px-4 py-3 d-flex align-items-center {{ request()->routeIs('medicaments.*') ? 'active-link' : '' }}">
                <i class="bi bi-capsule-pill me-3 text-primary"></i>
                <span>Médicaments</span>
            </a>
        </li>

        {{-- PRESCRIPTIONS --}}
        <li class="nav-item">
            <a href="{{ route('prescriptions.index') }}"
               class="nav-link px-4 py-3 d-flex align-items-center {{ request()->routeIs('prescriptions.*') ? 'active-link' : '' }}">
                <i class="bi bi-file-medical me-3 text-success"></i>
                <span>Prescriptions</span>
            </a>
        </li>

        {{-- ORDONNANCES --}}
        <li class="nav-item">
            <a href="{{ route('ordonnances.index') }}"
               class="nav-link px-4 py-3 d-flex align-items-center {{ request()->routeIs('ordonnances.*') ? 'active-link' : '' }}">
                <i class="bi bi-clipboard2-pulse me-3 text-danger"></i>
                <span>Ordonnances</span>
            </a>
        </li>

  {{-- FINANCE --}}
<li class="nav-item">
    <a data-bs-toggle="collapse" href="#financeMenu"
       class="nav-link px-4 py-3 d-flex align-items-center 
       {{ request()->routeIs('factures.*') 
       || request()->routeIs('depenses.*') 
       || request()->routeIs('reglements.*') 
       || request()->routeIs('fournisseurs.*') 
       || request()->routeIs('recettes.*') 
       || request()->routeIs('rapports.*') 
       ? 'active-link' : '' }}">

        <i class="bi bi-cash-coin me-3 text-success"></i>
        <span>Finance</span>
        <i class="bi bi-caret-down ms-auto"></i>
    </a>

    <div class="collapse" id="financeMenu">
        <ul class="nav flex-column ms-4">

            {{-- Factures --}}
            <li>
                <a class="sub-link {{ request()->routeIs('factures.*') ? 'active-sublink' : '' }}"
                   href="{{ route('factures.index') }}">
                    <i class="bi bi-receipt me-2 text-success"></i>
                    Factures
                </a>
            </li>

            {{-- Dépenses --}}
            <li>
                <a class="sub-link {{ request()->routeIs('depenses.*') ? 'active-sublink' : '' }}"
                   href="{{ route('depenses.index') }}">
                    <i class="bi bi-cart-dash me-2 text-danger"></i>
                    Dépenses
                </a>
            </li>

            {{-- Règlements --}}
            <li>
                <a class="sub-link {{ request()->routeIs('reglements.*') ? 'active-sublink' : '' }}"
                   href="{{ route('reglements.index') }}">
                    <i class="bi bi-wallet2 me-2 text-info"></i>
                    Règlements
                </a>
            </li>

            {{-- Fournisseurs --}}
            <li>
                <a class="sub-link {{ request()->routeIs('fournisseurs.*') ? 'active-sublink' : '' }}"
                   href="{{ route('fournisseurs.index') }}">
                    <i class="bi bi-truck me-2 text-warning"></i>
                    Fournisseurs
                </a>
            </li>

            {{-- Recettes --}}
            <li>
                <a class="sub-link {{ request()->routeIs('recettes.*') ? 'active-sublink' : '' }}"
                   href="{{ route('recettes.index') }}">
                    <i class="bi bi-piggy-bank me-2 text-primary"></i>
                    Recettes
                </a>
            </li>

            {{-- Rapports --}}
            <li>
                <a data-bs-toggle="collapse" href="#rapportSubMenu"
                   class="sub-link d-flex align-items-center">
                    <i class="bi bi-graph-up me-2 text-success"></i>
                    Rapports
                    <i class="bi bi-caret-down ms-auto"></i>
                </a>

                <div class="collapse ms-3" id="rapportSubMenu">
                    <ul class="nav flex-column">

                        <li>
                            <a class="sub-link {{ request()->routeIs('rapports.mensuel') ? 'active-sublink' : '' }}"
                               href="{{ route('rapports.mensuel') }}">
                                <i class="bi bi-calendar-month me-2 text-info"></i>
                                Mensuel
                            </a>
                        </li>

                        <li>
                            <a class="sub-link {{ request()->routeIs('rapports.annuel') ? 'active-sublink' : '' }}"
                               href="{{ route('rapports.annuel') }}">
                                <i class="bi bi-calendar3 me-2 text-primary"></i>
                                Annuel
                            </a>
                        </li>

                    </ul>
                </div>
            </li>

        </ul>
    </div>
</li>

        {{-- PERSONNEL --}}
        <li class="nav-item">
            <a href="{{ route('personnels.index') }}"
               class="nav-link px-4 py-3 d-flex align-items-center {{ request()->routeIs('personnels.*') ? 'active-link' : '' }}">
                <i class="bi bi-people-fill me-3 text-primary"></i>
                <span>Personnel</span>
            </a>
        </li>

       {{-- UTILISATEURS --}}
<li class="nav-item">
    <a data-bs-toggle="collapse" href="#usersMenu"
       class="nav-link px-4 py-3 d-flex align-items-center {{ request()->routeIs('users.*') ? 'active-link' : '' }}">
        
        <i class="bi bi-person-gear me-3 text-dark"></i>
        <span>Utilisateurs</span>
        <i class="bi bi-caret-down ms-auto"></i>
    </a>

    <div class="collapse" id="usersMenu">
        <ul class="nav flex-column ms-4">

            {{-- Liste des utilisateurs --}}
            <li>
                <a class="sub-link d-flex align-items-center {{ request()->routeIs('users.index') ? 'active-sublink' : '' }}"
                   href="{{ route('users.index') }}">
                    <i class="bi bi-people-fill me-2 text-primary"></i>
                    <span>Liste</span>
                </a>
            </li>

            {{-- Ajouter un utilisateur --}}
            <li>
                <a class="sub-link d-flex align-items-center {{ request()->routeIs('users.create') ? 'active-sublink' : '' }}"
                   href="{{ route('users.create') }}">
                    <i class="bi bi-person-plus-fill me-2 text-success"></i>
                    <span>Ajouter</span>
                </a>
            </li>

        </ul>
    </div>
</li>


        {{-- DECONNEXION --}}
        <li class="nav-item mt-auto border-top">
            <form action="{{ route('logout') }}" method="POST">@csrf
                <button class="nav-link d-flex align-items-center px-4 py-3 w-100 bg-transparent border-0">
                    <i class="bi bi-box-arrow-right me-3 text-danger"></i>
                    <span>Déconnexion</span>
                </button>
            </form>
        </li>

    </ul>
</div>

{{-- STYLES PERSONNALISÉS --}}
<style>
    .nav-link { color:#444; font-weight:500; transition:0.3s; }
    .nav-link:hover { background:#f8f9fa; }
    .active-link { background:#e6f4ea; font-weight:600; border-right:4px solid #0d9e6f; }
    .sub-link { padding:6px 15px; display:block; color:#555; }
    .sub-link:hover { color:#0d6efd; }
    .active-sublink { color:#0d6efd; font-weight:600; }
</style>
