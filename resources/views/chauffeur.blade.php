<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Chauffeur - CasaTransport</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --black: #000000;
            --white: #ffffff;
            --gray-bg: #f5f5f5;
            --gray-hover: #efefef;
            --gray-border: #d4d4d4;
            --gray-text: #525252;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--gray-bg);
            color: var(--black);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .chauffeur-sidebar {
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            background-color: var(--white);
            border-right: 1px solid var(--gray-border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 1.35rem 1rem;
            z-index: 1000;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 0.4rem 1.35rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid var(--gray-bg);
        }

        .brand-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: var(--black);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
        }

        .sidebar-section-title {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--gray-text);
            padding: 0.75rem 0.75rem 0.35rem;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-btn {
            width: 100%;
            background: transparent;
            border: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.72rem 0.9rem;
            border-radius: 10px;
            color: var(--gray-text);
            text-align: left;
            font-weight: 500;
            font-size: 0.93rem;
            cursor: pointer;
            transition: all 0.16s ease;
            position: relative;
        }

        .sidebar-btn:hover {
            background-color: var(--gray-hover);
            color: var(--black);
        }

        .sidebar-btn.active {
            background-color: var(--gray-hover);
            color: var(--black);
            font-weight: 700;
        }

        .sidebar-btn.active::before {
            content: "";
            position: absolute;
            left: 0;
            top: 8px;
            bottom: 8px;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background-color: var(--black);
        }

        .sidebar-footer {
            border-top: 1px solid var(--gray-border);
            padding-top: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--black);
            color: var(--white);
            font-weight: 700;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .top-header {
            background-color: var(--white);
            border-bottom: 1px solid var(--gray-border);
            padding: 1rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .main-wrapper {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .chauffeur-section {
            display: none;
        }

        .chauffeur-section.active-section {
            display: block;
        }

        .card-bw {
            background-color: var(--white);
            border: 1px solid var(--gray-border);
            border-radius: 14px;
        }

        .form-control,
        .form-select {
            background-color: var(--white);
            color: var(--black);
            border: 1px solid var(--gray-border);
            border-radius: 10px;
        }

        .btn-bw-dark {
            background-color: var(--black);
            color: var(--white);
            border: 1px solid var(--black);
        }

        .btn-bw-dark:hover {
            background-color: #262626;
            color: var(--white);
        }

        .btn-bw-outline {
            background-color: var(--white);
            color: var(--black);
            border: 1px solid var(--black);
        }

        .btn-bw-outline:hover {
            background-color: var(--black);
            color: var(--white);
        }

        #chauffeurMap {
            height: 440px;
            border-radius: 14px;
            border: 1px solid var(--gray-border);
            z-index: 1;
        }

        .chat-box {
            min-height: 240px;
            max-height: 340px;
            overflow-y: auto;
            border: 1px solid var(--gray-border);
            border-radius: 10px;
            padding: 12px;
            background: var(--gray-bg);
        }

        .msg-bubble {
            padding: 8px 12px;
            border-radius: 10px;
            margin-bottom: 8px;
            max-width: 80%;
            font-size: 0.9rem;
        }

        .msg-sent {
            background: var(--black);
            color: var(--white);
            margin-left: auto;
        }

        .msg-received {
            background: var(--white);
            border: 1px solid var(--gray-border);
        }

        @media (max-width: 991.98px) {
            .chauffeur-sidebar {
                position: fixed;
                left: -100%;
                top: 0;
                transition: left 0.22s ease;
            }
            .chauffeur-sidebar.open {
                left: 0;
            }
        }
    </style>
</head>
<body>
    @php
        $nomChauffeurActuel = trim(($chauffeur->nom ?? $chauffeur->name ?? '') . ' ' . ($chauffeur->prenom ?? ''));
        if ($nomChauffeurActuel === '') {
            $nomChauffeurActuel = 'Chauffeur #' . $chauffeurId;
        }
        $responsablesList = collect($responsables ?? []);
    @endphp

    <div class="app-shell">
        <aside id="chauffeurSidebar" class="chauffeur-sidebar">
            <div>
                <div class="sidebar-brand">
                    <div class="brand-box">
                        <i class="fa-solid fa-bus-simple"></i>
                    </div>
                    <span class="fw-bold fs-5 text-dark">CasaTransport</span>
                </div>

                <div class="sidebar-section-title">Espace Chauffeur</div>
                <nav class="sidebar-nav">
                    <button type="button" class="sidebar-btn active" id="nav-heures" onclick="switchSection('heures')">
                        <i class="fa-solid fa-clock"></i>
                        <span>Heures & Salaire</span>
                    </button>
                    <button type="button" class="sidebar-btn" id="nav-bus" onclick="switchSection('bus')">
                        <i class="fa-solid fa-bus"></i>
                        <span>Mon Bus & Trajet</span>
                    </button>
                    <button type="button" class="sidebar-btn" id="nav-planning" onclick="switchSection('planning')">
                        <i class="fa-solid fa-calendar-days"></i>
                        <span>Planning</span>
                    </button>
                    <button type="button" class="sidebar-btn" id="nav-reclamations" onclick="switchSection('reclamations')">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>Réclamations</span>
                    </button>
                    <button type="button" class="sidebar-btn" id="nav-chat" onclick="switchSection('chat')">
                        <i class="fa-solid fa-comments"></i>
                        <span>Chat Responsable</span>
                    </button>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="avatar-circle">CH</div>
                <div style="line-height: 1.2;">
                    <div class="fw-semibold small text-dark">{{ $nomChauffeurActuel }}</div>
                    <small class="text-muted" style="font-size: 0.74rem;">Réseau Casablanca</small>
                </div>
            </div>
        </aside>

        <div class="main-wrapper">
            <header class="top-header">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-bw-outline btn-sm d-lg-none" onclick="toggleSidebar()">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div id="headerTitle" class="fw-bold fs-5 text-dark">
                        <i class="fa-solid fa-clock me-2"></i> Heures & Salaire
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    @if(isset($chauffeurs) && $chauffeurs->count() > 0)
                        <form method="GET" action="{{ route('chauffeur.index') }}" class="d-flex align-items-center">
                            <select name="chauffeur_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                @foreach($chauffeurs as $c)
                                    <option value="{{ $c->id }}" {{ (string) $c->id === (string) $chauffeurId ? 'selected' : '' }}>
                                        {{ $c->nom ?? $c->name ?? ('Chauffeur #' . $c->id) }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @endif
                    <a href="{{ url('/') }}" class="btn btn-bw-outline btn-sm fw-semibold rounded-3 px-3">
                        <i class="fa-solid fa-route me-1"></i> Voyageurs
                    </a>
                </div>
            </header>

            <main class="container-fluid p-4">
                <!-- DASHBOARD CHAUFFEUR -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card-bw p-4 h-100">
                            <div class="text-muted small mb-1">Heures travaillées</div>
                            <div class="fs-3 fw-bold text-dark">{{ number_format($totalHeuresTravaillees, 2) }} h</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-bw p-4 h-100">
                            <div class="text-muted small mb-1">Salaire estimé</div>
                            <div class="fs-3 fw-bold text-dark">{{ number_format($salaireEstime, 2) }} MAD</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-bw p-4 h-100">
                            <div class="text-muted small mb-1">Salaire total (confirmé)</div>
                            <div class="fs-3 fw-bold text-dark">{{ number_format($salaireTotal ?? 0, 2) }} MAD</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-bw p-4 h-100">
                            <div class="text-muted small mb-1">Nbr de réclamations</div>
                            <div class="fs-3 fw-bold text-dark">{{ $nbrReclamations ?? $reclamations->count() }}</div>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success rounded-3">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- 1. HEURES & CONFIRMATION CHAUFFEUR -->
                <section id="section-heures" class="chauffeur-section active-section">
                    <div class="card-bw p-4">
                        <h2 class="h6 fw-bold mb-3">Mes heures de travail (temps à travailler : {{ number_format($heuresPlanifiees, 2) }} h)</h2>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Heures</th>
                                        <th>Salaire</th>
                                        <th>Confirmation Chauffeur</th>
                                        <th>Validation Responsable</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($heures as $h)
                                        <tr>
                                            <td>{{ $h->date_travail }}</td>
                                            <td>{{ number_format($h->heures_normales + $h->heures_supplementaires, 2) }} h</td>
                                            <td class="fw-bold">{{ number_format($h->salaire_estime, 2) }} MAD</td>
                                            <td><span class="badge rounded-pill bg-dark text-white px-3 py-1">{{ $h->statut_chauffeur ?? 'En attente' }}</span></td>
                                            <td><span class="badge rounded-pill bg-secondary text-white px-3 py-1">{{ $h->statut_responsable ?? 'En attente' }}</span></td>
                                            <td class="text-end">
                                                @if(($h->statut_chauffeur ?? 'En attente') !== 'Confirmé')
                                                    <form method="POST" action="{{ route('chauffeur.heures.confirmer', $h->id) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-bw-dark btn-sm rounded-3 px-3">
                                                            Confirmer
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="small text-muted">Confirmé</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center text-muted py-3">Aucune donnée d'heures enregistrée.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- 2. MON BUS & TRAJET -->
                <section id="section-bus" class="chauffeur-section">
                    <div class="row g-4">
                        <div class="col-lg-4">
                            <div class="card-bw p-4 h-100">
                                <h2 class="h6 fw-bold mb-3">Informations du bus / transport</h2>
                                <label for="selectBusChauffeur" class="form-label small fw-semibold">Sélectionner un transport</label>
                                <select id="selectBusChauffeur" class="form-select mb-3" onchange="updateBusDetails()">
                                    @foreach($trajetsFormates as $idx => $tf)
                                        <option value="{{ $idx }}">{{ $tf['ligne'] }} ({{ $tf['type'] }} — {{ $tf['code'] }})</option>
                                    @endforeach
                                </select>
                                <div id="busInfoBox" class="border rounded-3 p-3" style="background-color: var(--gray-bg); border-color: var(--gray-border) !important;">
                                    <div class="fw-bold text-dark mb-2" id="busLigneTitle">-</div>
                                    <div class="small text-muted mb-1" id="busCodeType">-</div>
                                    <div class="small text-muted mb-1" id="busLocalisation">-</div>
                                    <div class="small fw-semibold text-dark mt-2" id="busEtat">-</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="card-bw p-4">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                    <h2 class="h6 fw-bold mb-0">Carte du trajet assigné</h2>
                                    <button type="button" class="btn btn-bw-dark btn-sm rounded-3 px-3" onclick="simulateBusRoute()">
                                        <i class="fa-solid fa-play me-1"></i> Simuler le trajet
                                    </button>
                                </div>
                                <div id="chauffeurMap"></div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 3. PLANNING -->
                <section id="section-planning" class="chauffeur-section">
                    <div class="card-bw p-4">
                        <h2 class="h6 fw-bold mb-3">Mon planning de service</h2>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Heure début</th>
                                        <th>Heure fin</th>
                                        <th>Ligne / Véhicule</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($plannings as $p)
                                        <tr>
                                            <td>{{ $p->date_service }}</td>
                                            <td>{{ $p->heure_debut }}</td>
                                            <td>{{ $p->heure_fin }}</td>
                                            <td>{{ $p->transport->ligne ?? '-' }}</td>
                                            <td><span class="badge rounded-pill bg-dark text-white px-3 py-1">{{ $p->statut }}</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center text-muted py-3">Aucun planning enregistré.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- 4. RÉCLAMATIONS -->
                <section id="section-reclamations" class="chauffeur-section">
                    <div class="row g-4">
                        <div class="col-lg-5">
                            <div class="card-bw p-4">
                                <h2 class="h6 fw-bold mb-3">Soumettre une réclamation</h2>
                                <form method="POST" action="{{ route('chauffeur.reclamations.store') }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="chauffeur_id" value="{{ $chauffeurId }}">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Véhicule / Ligne concernée</label>
                                        <select name="transport_id" class="form-select">
                                            <option value="">-- Optionnel --</option>
                                            @foreach($trajets as $t)
                                                <option value="{{ $t->id }}">{{ $t->ligne }} ({{ $t->code }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Objet</label>
                                        <input type="text" name="objet" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Description</label>
                                        <textarea name="description" rows="3" class="form-control" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Joindre une image (optionnel)</label>
                                        <input type="file" name="image" accept="image/*" class="form-control">
                                    </div>
                                    <button type="submit" class="btn btn-bw-dark w-100 fw-semibold rounded-3">Envoyer la réclamation</button>
                                </form>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="card-bw p-4">
                                <h2 class="h6 fw-bold mb-3">État de mes réclamations</h2>
                                <div class="table-responsive">
                                    <table class="table table-sm align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Objet</th>
                                                <th>Image</th>
                                                <th>État</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($reclamations as $rec)
                                                <tr>
                                                    <td>
                                                        <div class="fw-semibold">{{ $rec->objet }}</div>
                                                        <div class="small text-muted">{{ $rec->description }}</div>
                                                    </td>
                                                    <td>
                                                        @if($rec->image_path)
                                                            <a href="{{ asset('storage/' . $rec->image_path) }}" target="_blank" class="btn btn-sm btn-bw-outline rounded-3">Voir</a>
                                                        @else
                                                            <span class="text-muted small">-</span>
                                                        @endif
                                                    </td>
                                                    <td><span class="badge rounded-pill bg-dark text-white px-3 py-1">{{ $rec->etat }}</span></td>
                                                    <td class="small">{{ optional($rec->created_at)->format('d/m/Y') ?? '-' }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="4" class="text-center text-muted py-3">Aucune réclamation soumise.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 5. CHAT AVEC RESPONSABLES TRANSPORT -->
                <section id="section-chat" class="chauffeur-section">
                    <div class="row g-4">
                        <div class="col-lg-4">
                            <div class="card-bw p-4 h-100">
                                <h2 class="h6 fw-bold mb-3">Responsables Transport</h2>
                                <div class="d-grid gap-2">
                                    @forelse($responsablesList as $idx => $resp)
                                        @php $respNom = $resp->name ?? $resp->nom ?? ('Responsable #' . $resp->id); @endphp
                                        <button type="button"
                                                class="btn {{ $idx === 0 ? 'btn-bw-dark' : 'btn-bw-outline' }} text-start rounded-3 resp-contact-btn"
                                                data-resp-id="{{ $resp->id }}"
                                                data-resp-nom="{{ $respNom }}"
                                                onclick="selectResponsableContact(this)">
                                            <i class="fa-solid fa-user-tie me-2"></i> {{ $respNom }}
                                        </button>
                                    @empty
                                        <p class="text-muted small mb-0">Aucun responsable trouvé.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="card-bw p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h2 class="h6 fw-bold mb-0" id="chChatHeader">
                                        {{ $nomChauffeurActuel }} — Responsable
                                    </h2>
                                </div>
                                <div id="chChatMessages" class="chat-box mb-3"></div>
                                <form method="POST" action="{{ route('chauffeur.messages.store') }}">
                                    @csrf
                                    <input type="hidden" name="chauffeur_id" value="{{ $chauffeurId }}">
                                    <input type="hidden" name="destinataire_id" id="chDestinataireId" value="{{ $responsablesList->first()->id ?? 1 }}">
                                    <div class="d-flex gap-2">
                                        <input type="text" name="contenu" class="form-control" required placeholder="Écrire au responsable de transport...">
                                        <button type="submit" class="btn btn-bw-dark rounded-3 px-4">Envoyer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        const chauffeurTransports = @json($trajetsFormates);
        const chauffeurMessages = @json($messages ?? []);
        const currentChauffeurId = @json($chauffeurId);
        const currentChauffeurName = @json($nomChauffeurActuel);
        let selectedRespId = @json($responsablesList->first()->id ?? 1);

        let mapInstance = null;
        let mapLayer = null;
        let simInterval = null;
        let simMarker = null;

        function toggleSidebar() {
            document.getElementById('chauffeurSidebar').classList.toggle('open');
        }

        function switchSection(name) {
            document.querySelectorAll('.chauffeur-section').forEach(el => el.classList.remove('active-section'));
            const target = document.getElementById('section-' + name);
            if (target) target.classList.add('active-section');

            document.querySelectorAll('.sidebar-btn').forEach(btn => btn.classList.remove('active'));
            const activeBtn = document.getElementById('nav-' + name);
            if (activeBtn) activeBtn.classList.add('active');

            const titles = {
                heures: '<i class="fa-solid fa-clock me-2"></i> Heures & Salaire',
                bus: '<i class="fa-solid fa-bus me-2"></i> Mon Bus & Trajet',
                planning: '<i class="fa-solid fa-calendar-days me-2"></i> Planning',
                reclamations: '<i class="fa-solid fa-triangle-exclamation me-2"></i> Réclamations',
                chat: '<i class="fa-solid fa-comments me-2"></i> Chat Responsable'
            };
            document.getElementById('headerTitle').innerHTML = titles[name] || 'Profil Chauffeur';
            document.getElementById('chauffeurSidebar').classList.remove('open');

            if (name === 'bus') {
                initOrRefreshMap();
                updateBusDetails();
            } else if (name === 'chat') {
                renderChauffeurChat();
            }
        }

        function selectResponsableContact(btn) {
            document.querySelectorAll('.resp-contact-btn').forEach(b => {
                b.classList.remove('btn-bw-dark');
                b.classList.add('btn-bw-outline');
            });
            btn.classList.remove('btn-bw-outline');
            btn.classList.add('btn-bw-dark');

            selectedRespId = btn.getAttribute('data-resp-id');
            document.getElementById('chDestinataireId').value = selectedRespId;
            document.getElementById('chChatHeader').textContent = `${currentChauffeurName} ↔ ${btn.getAttribute('data-resp-nom')}`;
            renderChauffeurChat();
        }

        function renderChauffeurChat() {
            const box = document.getElementById('chChatMessages');
            if (!box) return;
            const list = chauffeurMessages.filter(m =>
                (m.expediteur_type === 'chauffeur' && String(m.expediteur_id) === String(currentChauffeurId) && String(m.destinataire_id) === String(selectedRespId)) ||
                (m.expediteur_type === 'responsable' && String(m.expediteur_id) === String(selectedRespId) && String(m.destinataire_id) === String(currentChauffeurId))
            );
            if (list.length === 0) {
                box.innerHTML = '<p class="text-muted small mb-0">Aucun message échangé.</p>';
                return;
            }
            box.innerHTML = list.map(m => {
                const mine = m.expediteur_type === 'chauffeur';
                const author = mine ? currentChauffeurName : 'Responsable';
                return `<div class="msg-bubble ${mine ? 'msg-sent' : 'msg-received'}"><small class="d-block opacity-75">${author}</small>${m.contenu}</div>`;
            }).join('');
            box.scrollTop = box.scrollHeight;
        }

        function initOrRefreshMap() {
            if (!mapInstance) {
                mapInstance = L.map('chauffeurMap', { center: [33.5731, -7.5898], zoom: 12 });
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(mapInstance);
                mapLayer = L.layerGroup().addTo(mapInstance);
            }
            setTimeout(() => mapInstance.invalidateSize(), 150);
        }

        function stopBusSimulation() {
            if (simInterval) { clearInterval(simInterval); simInterval = null; }
            if (simMarker && mapLayer) { mapLayer.removeLayer(simMarker); simMarker = null; }
        }

        function updateBusDetails() {
            stopBusSimulation();
            const selectEl = document.getElementById('selectBusChauffeur');
            if (!selectEl || chauffeurTransports.length === 0) return;
            const bus = chauffeurTransports[parseInt(selectEl.value || '0', 10)] || chauffeurTransports[0];
            document.getElementById('busLigneTitle').textContent = bus.ligne;
            document.getElementById('busCodeType').textContent = `Type : ${bus.type} • Matricule : ${bus.code}`;
            document.getElementById('busLocalisation').textContent = `Position actuelle : ${bus.localisation_actuelle}`;
            document.getElementById('busEtat').textContent = `État : ${bus.etat_service}`;

            initOrRefreshMap();
            mapLayer.clearLayers();

            if (Array.isArray(bus.trajet) && bus.trajet.length >= 2) {
                const poly = L.polyline(bus.trajet, { color: '#000000', weight: 5 }).addTo(mapLayer);
                L.circleMarker(bus.trajet[0], { radius: 6, color: '#000', fillColor: '#fff', fillOpacity: 1, weight: 3 }).addTo(mapLayer);
                L.circleMarker(bus.trajet[bus.trajet.length - 1], { radius: 6, color: '#000', fillColor: '#000', fillOpacity: 1, weight: 2 }).addTo(mapLayer);
                setTimeout(() => {
                    mapInstance.invalidateSize();
                    mapInstance.fitBounds(poly.getBounds(), { padding: [30, 30] });
                }, 150);
            }
        }

        function simulateBusRoute() {
            stopBusSimulation();
            const selectEl = document.getElementById('selectBusChauffeur');
            if (!selectEl || chauffeurTransports.length === 0) return;
            const bus = chauffeurTransports[parseInt(selectEl.value || '0', 10)] || chauffeurTransports[0];
            if (!Array.isArray(bus.trajet) || bus.trajet.length < 2) return;

            initOrRefreshMap();
            let i = 0;
            simMarker = L.circleMarker(bus.trajet[0], {
                radius: 8,
                color: '#000000',
                fillColor: '#16a34a',
                fillOpacity: 1,
                weight: 3
            }).addTo(mapLayer);

            simInterval = setInterval(() => {
                i++;
                if (i >= bus.trajet.length) {
                    stopBusSimulation();
                    return;
                }
                simMarker.setLatLng(bus.trajet[i]);
            }, 800);
        }

        renderChauffeurChat();
    </script>
</body>
</html>