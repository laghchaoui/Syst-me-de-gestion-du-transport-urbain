<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CasaTransport - Transport Urbain à Casablanca</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Google Fonts & FontAwesome -->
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

        .user-sidebar {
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

        .user-section {
            display: none;
        }

        .user-section.active-section {
            display: block;
        }

        .card-bw {
            background-color: var(--white);
            border: 1px solid var(--gray-border);
            border-radius: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .card-bw:hover {
            border-color: var(--black);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.06);
        }

        .hero-bw {
            background-color: var(--black);
            color: var(--white);
            border-radius: 16px;
            padding: 2.5rem 2rem;
        }

        .form-control,
        .form-select {
            background-color: var(--white);
            color: var(--black);
            border: 1px solid var(--gray-border);
            border-radius: 10px;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--white);
            color: var(--black);
            border-color: var(--black);
            box-shadow: 0 0 0 0.15rem rgba(0, 0, 0, 0.15);
        }

        .btn-bw-dark {
            background-color: var(--black);
            color: var(--white);
            border: 1px solid var(--black);
        }

        .btn-bw-dark:hover {
            background-color: #262626;
            color: var(--white);
            border-color: #262626;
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

        /* Carte en couleur normale */
        #map {
            height: 480px;
            border-radius: 14px;
            z-index: 1;
            border: 1px solid var(--gray-border);
        }

        .map-placeholder-box {
            height: 380px;
            border-radius: 14px;
            border: 1px dashed var(--gray-border);
            background-color: var(--white);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            color: var(--gray-text);
        }

        .about-footer {
            background-color: var(--black);
            color: var(--white);
            border-radius: 14px;
            padding: 2rem;
            margin-top: 2rem;
        }

        @media (max-width: 991.98px) {
            .user-sidebar {
                position: fixed;
                left: -100%;
                top: 0;
                transition: left 0.22s ease;
            }
            .user-sidebar.open {
                left: 0;
            }
        }
    </style>
</head>
<body>
    @php
        $normalizeTrajetPoints = function ($rawTrajet) {
            $data = is_string($rawTrajet) ? json_decode($rawTrajet, true) : $rawTrajet;
            if (is_string($data)) {
                $data = json_decode($data, true);
            }
            if (!is_array($data)) {
                return [];
            }

            if (isset($data['type']) && $data['type'] === 'Feature' && isset($data['geometry'])) {
                $data = $data['geometry'];
            }
            if (isset($data['type']) && $data['type'] === 'LineString' && isset($data['coordinates']) && is_array($data['coordinates'])) {
                $pts = [];
                foreach ($data['coordinates'] as $coord) {
                    if (is_array($coord) && count($coord) >= 2 && is_numeric($coord[0]) && is_numeric($coord[1])) {
                        $pts[] = [(float) $coord[1], (float) $coord[0]];
                    }
                }
                return $pts;
            }

            $pts = [];
            foreach ($data as $point) {
                if (is_array($point) && count($point) >= 2 && is_numeric($point[0]) && is_numeric($point[1])) {
                    $lat = (float) $point[0];
                    $lng = (float) $point[1];
                    // Corrige automatiquement si les coordonnées ont été stockées en [lng, lat]
                    if ($lat < 0 && $lng > 0) {
                        [$lat, $lng] = [$lng, $lat];
                    }
                    $pts[] = [$lat, $lng];
                } elseif (is_array($point) && isset($point['lat'], $point['lng']) && is_numeric($point['lat']) && is_numeric($point['lng'])) {
                    $pts[] = [(float) $point['lat'], (float) $point['lng']];
                }
            }
            return $pts;
        };

        $validTransports = collect($transports ?? [])
            ->filter(function ($t) use ($normalizeTrajetPoints) {
                $typeRaw = trim((string) ($t->type ?? ''));
                $ligneRaw = trim((string) ($t->ligne ?? ''));
                $etatRaw = trim((string) ($t->etat_service ?? ''));
                $mapRaw = $t->map_trajet ?? null;

                if ($typeRaw === '' || $ligneRaw === '' || empty($mapRaw)) {
                    return false;
                }

                if ($etatRaw !== '') {
                    $etatNorm = mb_strtolower($etatRaw, 'UTF-8');
                    $indisponible = ['hors service', 'indisponible', 'panne', 'maintenance', 'inactif', 'inactive', 'arrêté', 'arrete'];
                    if (in_array($etatNorm, $indisponible, true)) {
                        return false;
                    }
                }

                $points = $normalizeTrajetPoints($mapRaw);
                return count($points) >= 2;
            })
            ->map(function ($t) use ($normalizeTrajetPoints) {
                $typeLower = mb_strtolower(trim((string) $t->type), 'UTF-8');
                if (in_array($typeLower, ['bus', 'casabus'], true)) {
                    $typeNorm = 'Casabus';
                } elseif (in_array($typeLower, ['busway', 'bhns'], true)) {
                    $typeNorm = 'Busway';
                } elseif (in_array($typeLower, ['tram', 'tramway'], true)) {
                    $typeNorm = 'Tramway';
                } else {
                    $typeNorm = trim((string) $t->type);
                }

                return [
                    'id'                    => $t->id,
                    'chauffeurs_id'         => $t->chauffeurs_id ?? null,
                    'numero'                => trim((string) ($t->code ?? $t->matricule ?? ('#' . $t->id))),
                    'ligne'                 => trim((string) $t->ligne),
                    'type_transport'        => $typeNorm,
                    'localisation_actuelle' => trim((string) ($t->localisation_actuelle ?? 'Casablanca')),
                    'etat_service'          => trim((string) ($t->etat_service ?? 'En service')),
                    'trajet'                => $normalizeTrajetPoints($t->map_trajet),
                ];
            })
            ->values();

        $lignesDisponibles = $validTransports
            ->pluck('ligne')
            ->map(fn($l) => trim((string) $l))
            ->filter()
            ->unique()
            ->values();
    @endphp

    <div class="app-shell">
        <!-- Sidebar -->
        <aside id="userSidebar" class="user-sidebar">
            <div>
                <div class="sidebar-brand">
                    <div class="brand-box">
                        <i class="fa-solid fa-bus-simple"></i>
                    </div>
                    <span class="fw-bold fs-5 text-dark">CasaTransport</span>
                </div>

                <div class="sidebar-section-title">Espace Voyageur</div>
                <nav class="sidebar-nav">
                    <button type="button" class="sidebar-btn active" id="btn-accueil" onclick="switchUserSection('accueil')">
                        <i class="fa-solid fa-house"></i>
                        <span>Accueil</span>
                    </button>
                    <button type="button" class="sidebar-btn" id="btn-trajet" onclick="switchUserSection('trajet')">
                        <i class="fa-solid fa-route"></i>
                        <span>Trajet</span>
                    </button>
                    <button type="button" class="sidebar-btn" id="btn-apropos" onclick="switchUserSection('apropos')">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>À propos</span>
                    </button>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="avatar-circle">CT</div>
                <div style="line-height: 1.2;">
                    <div class="fw-semibold small text-dark">CasaTransport</div>
                    <small class="text-muted" style="font-size: 0.74rem;">Réseau Casablanca</small>
                </div>
            </div>
        </aside>

        <!-- Contenu principal -->
        <div class="main-wrapper">
            <header class="top-header">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-bw-outline btn-sm d-lg-none" onclick="toggleMobileSidebar()">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div id="topPageTitle" class="fw-bold fs-5 text-dark">
                        <i class="fa-solid fa-house me-2"></i> Accueil
                    </div>
                </div>

                <a href="{{ route('adminLogin') }}" class="btn btn-bw-outline btn-sm fw-semibold rounded-3 px-3">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Admin
                </a>
            </header>

            <!-- 1. SECTION ACCUEIL -->
            <section id="section-accueil" class="user-section active-section">
                <main class="container-fluid p-4">
                    <div class="hero-bw mb-4">
                        <h1 class="h2 fw-bold mb-2">Déplacez-vous facilement à Casablanca</h1>
                        <p class="mb-0 text-white-50">
                            Choisissez un type de véhicule dans l'onglet <strong>Trajet</strong> pour visualiser l'itinéraire sur la carte et consulter les lignes disponibles.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h2 class="h5 fw-bold mb-1">Comment ça marche ?</h2>
                        <p class="text-muted small mb-0">Naviguez simplement sur le réseau en 3 étapes</p>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="card-bw h-100 p-4 text-center">
                                <div class="fs-2 text-dark mb-3"><i class="fa-solid fa-magnifying-glass-location"></i></div>
                                <h3 class="h6 fw-bold">1. Choisissez le véhicule</h3>
                                <p class="text-muted small mb-0">Sélectionnez Casabus, Busway ou Tramway pour activer la carte.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-bw h-100 p-4 text-center">
                                <div class="fs-2 text-dark mb-3"><i class="fa-solid fa-map"></i></div>
                                <h3 class="h6 fw-bold">2. Consultez le trajet</h3>
                                <p class="text-muted small mb-0">Visualisez l'itinéraire tracé directement sur Casablanca.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-bw h-100 p-4 text-center">
                                <div class="fs-2 text-dark mb-3"><i class="fa-solid fa-signs-post"></i></div>
                                <h3 class="h6 fw-bold">3. Identifiez votre ligne</h3>
                                <p class="text-muted small mb-0">Repérez les lignes et matricules disponibles pour vos déplacements.</p>
                            </div>
                        </div>
                    </div>
                </main>
            </section>

            <!-- 2. SECTION TRAJET + LIGNES -->
            <section id="section-trajet" class="user-section">
                <main class="container-fluid p-4">
                    <div class="card-bw p-4 mb-4">
                        <form id="searchForm" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="filterTypeMap" class="form-label fw-semibold small">Type de véhicule (requis pour la carte)</label>
                                <select id="filterTypeMap" class="form-select">
                                    <option value="">-- Choisir un type de véhicule --</option>
                                    <option value="Casabus">Casabus</option>
                                    <option value="Busway">Busway</option>
                                    <option value="Tramway">Tramway</option>
                                </select>
                            </div>

                            <div class="col-md-5">
                                <label for="selectLigne" class="form-label fw-semibold small">Choisir une ligne</label>
                                <select id="selectLigne" class="form-select">
                                    <option value="">-- Toutes les lignes --</option>
                                    @foreach($lignesDisponibles as $ligneNom)
                                        <option value="{{ $ligneNom }}">{{ $ligneNom }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 d-flex gap-2">
                                <button type="submit" class="btn btn-bw-dark fw-semibold rounded-3 w-100">
                                    <i class="fa-solid fa-magnifying-glass me-1"></i> Filtrer
                                </button>
                                <button type="button" id="resetMapBtn" class="btn btn-bw-outline rounded-3 px-3" title="Réinitialiser">
                                    <i class="fa-solid fa-rotate-left"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div id="mapPlaceholder" class="map-placeholder-box mb-4">
                        <i class="fa-solid fa-map-location-dot fs-1 mb-3 text-dark"></i>
                        <h2 class="h6 fw-bold text-dark">Sélectionnez un type de véhicule ou une ligne pour afficher la carte</h2>
                        <p class="mb-0 small">Veuillez choisir <strong>Casabus</strong>, <strong>Busway</strong> ou <strong>Tramway</strong>, ou sélectionner une <strong>ligne</strong>.</p>
                    </div>

                    <div id="mapControls" class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2" style="display: none;">
                        <div id="trajetInfoBadge" class="small fw-semibold text-dark"></div>
                        <div class="d-flex gap-2">
                            <button type="button" id="toggleSimBtn" class="btn btn-bw-dark btn-sm rounded-3 px-3">
                                <i class="fa-solid fa-play me-1"></i> Simuler le trajet
                            </button>
                            <button type="button" id="stopSimBtn" class="btn btn-bw-outline btn-sm rounded-3 px-3">
                                <i class="fa-solid fa-stop me-1"></i> Stop
                            </button>
                        </div>
                    </div>

                    <div id="map" class="mb-4" style="display: none;"></div>

                    <!-- Partie Lignes dans la même section Trajet -->
                    <div id="lignes-section" class="mt-4">
                        <div class="card-bw p-3 mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span class="fw-semibold text-dark small">Lignes disponibles</span>
                            <select id="filterTypeCards" class="form-select form-select-sm w-auto">
                                <option value="">Tous les types</option>
                                <option value="Casabus">Casabus</option>
                                <option value="Busway">Busway</option>
                                <option value="Tramway">Tramway</option>
                            </select>
                        </div>
                        <div id="lignesContainer" class="row g-4"></div>
                    </div>
                </main>
            </section>

            <!-- 3. SECTION À PROPOS (footer uniquement ici) -->
            <section id="section-apropos" class="user-section">
                <main class="container-fluid p-4">
                    <div class="card-bw p-4">
                        <h2 class="h5 fw-bold mb-2">À propos de CasaTransport</h2>
                        <p class="text-muted small mb-0">
                            Système de gestion et d'optimisation du transport urbain à Casablanca. Une solution moderne pour faciliter la mobilité des citoyens.
                        </p>
                    </div>

                    <footer class="about-footer">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold mb-2"><i class="fa-solid fa-bus-simple me-2"></i>CasaTransport</h5>
                                <p class="text-white-50 small mb-0">
                                    Système de gestion et d'optimisation du transport urbain à Casablanca. Une solution moderne pour faciliter la mobilité des citoyens.
                                </p>
                            </div>
                            <div class="col-md-3">
                                <h6 class="fw-bold mb-2">Liens rapides</h6>
                                <ul class="list-unstyled small mb-0">
                                    <li><a href="#" onclick="switchUserSection('accueil'); return false;" class="text-white-50 text-decoration-none">Accueil</a></li>
                                    <li><a href="#" onclick="switchUserSection('trajet'); return false;" class="text-white-50 text-decoration-none">Trajet & Lignes</a></li>
                                    <li><a href="#" onclick="switchUserSection('apropos'); return false;" class="text-white-50 text-decoration-none">À propos</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <h6 class="fw-bold mb-2">Cadre académique</h6>
                                <p class="text-white-50 small mb-0">Projet de Fin d'Études (PFE) — Casablanca, Maroc.</p>
                            </div>
                        </div>
                        <hr class="border-secondary my-3">
                        <div class="text-center text-white-50 small">
                            &copy; 2026 CasaTransport. Tous droits réservés.
                        </div>
                    </footer>
                </main>
            </section>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        const transportData = @json($validTransports);

        let casaMapInstance = null;
        let casaMapLayerGroup = null;
        let simTimer = null;
        let simMarker = null;
        let activeSimPoints = [];
        let simIndex = 0;

        const casaCoords = [33.5731, -7.5898];
        const casaBounds = L.latLngBounds([33.4300, -7.8200], [33.6800, -7.3500]);

        function stopSimulation() {
            if (simTimer) {
                clearInterval(simTimer);
                simTimer = null;
            }
            if (simMarker && casaMapLayerGroup) {
                casaMapLayerGroup.removeLayer(simMarker);
                simMarker = null;
            }
            simIndex = 0;
            const btn = document.getElementById('toggleSimBtn');
            if (btn) {
                btn.innerHTML = '<i class="fa-solid fa-play me-1"></i> Simuler le trajet';
            }
        }

        function startSimulation(points, label) {
            stopSimulation();
            if (!Array.isArray(points) || points.length < 2 || !casaMapLayerGroup) return;

            activeSimPoints = points;
            simIndex = 0;

            simMarker = L.circleMarker(activeSimPoints[0], {
                radius: 8,
                color: '#000000',
                fillColor: '#16a34a',
                fillOpacity: 1,
                weight: 3
            }).bindPopup(`<strong>Simulation :</strong> ${label}`).addTo(casaMapLayerGroup);

            const btn = document.getElementById('toggleSimBtn');
            if (btn) {
                btn.innerHTML = '<i class="fa-solid fa-pause me-1"></i> En cours...';
            }

            simTimer = setInterval(() => {
                simIndex++;
                if (simIndex >= activeSimPoints.length) {
                    stopSimulation();
                    return;
                }
                if (simMarker) {
                    simMarker.setLatLng(activeSimPoints[simIndex]);
                }
            }, 800);
        }

        function toggleMobileSidebar() {
            document.getElementById('userSidebar').classList.toggle('open');
        }

        function switchUserSection(sectionName) {
            document.querySelectorAll('.user-section').forEach(sec => sec.classList.remove('active-section'));
            const target = document.getElementById('section-' + sectionName);
            if (target) {
                target.classList.add('active-section');
            }

            document.querySelectorAll('.sidebar-btn').forEach(btn => btn.classList.remove('active'));
            const activeBtn = document.getElementById('btn-' + sectionName);
            if (activeBtn) {
                activeBtn.classList.add('active');
            }

            const titleEl = document.getElementById('topPageTitle');
            if (titleEl) {
                if (sectionName === 'accueil') {
                    titleEl.innerHTML = '<i class="fa-solid fa-house me-2"></i> Accueil';
                } else if (sectionName === 'trajet') {
                    titleEl.innerHTML = '<i class="fa-solid fa-route me-2"></i> Trajet & Lignes';
                } else if (sectionName === 'apropos') {
                    titleEl.innerHTML = '<i class="fa-solid fa-circle-info me-2"></i> À propos';
                }
            }

            document.getElementById('userSidebar').classList.remove('open');

            if (sectionName === 'trajet' && casaMapInstance) {
                setTimeout(() => casaMapInstance.invalidateSize(), 150);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            casaMapInstance = L.map('map', {
                center: casaCoords,
                zoom: 12,
                minZoom: 11,
                maxZoom: 18,
                maxBounds: casaBounds,
                maxBoundsViscosity: 0.7
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(casaMapInstance);

            casaMapLayerGroup = L.layerGroup().addTo(casaMapInstance);

            const filterTypeCards = document.getElementById('filterTypeCards');
            const filterTypeMap = document.getElementById('filterTypeMap');
            const selectLigne = document.getElementById('selectLigne');
            const mapEl = document.getElementById('map');
            const controlsEl = document.getElementById('mapControls');
            const infoBadgeEl = document.getElementById('trajetInfoBadge');
            const placeholderEl = document.getElementById('mapPlaceholder');

            function normalizeType(val) {
                if (!val) return '';
                const v = String(val).trim().toLowerCase();
                if (v === 'bus' || v === 'casabus') return 'Casabus';
                if (v === 'busway' || v === 'bhns') return 'Busway';
                if (v === 'tram' || v === 'tramway') return 'Tramway';
                return String(val).trim();
            }

            function syncLigneOptions(selectedType, keepSelected = true) {
                const typeNorm = normalizeType(selectedType);
                const previousLigne = keepSelected ? selectLigne.value : '';

                selectLigne.innerHTML = '<option value="">-- Toutes les lignes --</option>';

                const lignesFiltrees = [...new Set(
                    transportData
                        .filter(item => !typeNorm || normalizeType(item.type_transport) === typeNorm)
                        .map(item => String(item.ligne).trim())
                        .filter(Boolean)
                )];

                lignesFiltrees.forEach(ligneNom => {
                    const opt = document.createElement('option');
                    opt.value = ligneNom;
                    opt.textContent = ligneNom;
                    if (previousLigne && ligneNom === previousLigne) {
                        opt.selected = true;
                    }
                    selectLigne.appendChild(opt);
                });
            }

            function drawTrajetOnMap(ligne, index = 0) {
                if (!Array.isArray(ligne.trajet) || ligne.trajet.length < 2) {
                    return [];
                }

                const strokeColor = index === 0 ? '#000000' : '#334155';
                const polyline = L.polyline(ligne.trajet, {
                    color: strokeColor,
                    weight: 5,
                    opacity: 0.9
                }).bindPopup(
                    `<strong>${ligne.type_transport} — ${ligne.numero}</strong><br>` +
                    `Ligne : ${ligne.ligne}<br>` +
                    `Position : ${ligne.localisation_actuelle}<br>` +
                    `État : ${ligne.etat_service}`
                );

                casaMapLayerGroup.addLayer(polyline);

                const startPt = ligne.trajet[0];
                const endPt = ligne.trajet[ligne.trajet.length - 1];

                casaMapLayerGroup.addLayer(
                    L.circleMarker(startPt, {
                        radius: 6,
                        color: '#000000',
                        fillColor: '#ffffff',
                        fillOpacity: 1,
                        weight: 3
                    }).bindPopup(`<strong>Départ :</strong> ${ligne.ligne}`)
                );

                casaMapLayerGroup.addLayer(
                    L.circleMarker(endPt, {
                        radius: 6,
                        color: '#000000',
                        fillColor: '#000000',
                        fillOpacity: 1,
                        weight: 2
                    }).bindPopup(`<strong>Terminus :</strong> ${ligne.ligne}`)
                );

                return ligne.trajet;
            }

            function updateMapDisplay(autoSimulate = false) {
                stopSimulation();
                const typeNorm = normalizeType(filterTypeMap.value);
                const selectedLigne = String(selectLigne.value || '').trim();
                casaMapLayerGroup.clearLayers();

                if (!typeNorm && !selectedLigne) {
                    mapEl.style.display = 'none';
                    controlsEl.style.display = 'none';
                    placeholderEl.style.display = 'flex';
                    return;
                }

                mapEl.style.display = 'block';
                controlsEl.style.display = 'flex';
                placeholderEl.style.display = 'none';

                const matchingLines = transportData.filter(item => {
                    const matchType = !typeNorm || normalizeType(item.type_transport) === typeNorm;
                    const matchLigne = !selectedLigne || String(item.ligne).trim() === selectedLigne;
                    return matchType && matchLigne;
                });

                if (matchingLines.length === 0) {
                    infoBadgeEl.textContent = 'Aucun tracé enregistré pour cette sélection.';
                    casaMapInstance.invalidateSize();
                    casaMapInstance.setView(casaCoords, 12);
                    return;
                }

                infoBadgeEl.textContent = selectedLigne
                    ? `Itinéraire : ${selectedLigne} (${matchingLines[0].trajet.length} points)`
                    : `${matchingLines.length} ligne(s) affichée(s) — ${typeNorm}`;

                const allBoundsPoints = [];
                matchingLines.forEach((ligne, idx) => {
                    const pts = drawTrajetOnMap(ligne, idx);
                    pts.forEach(pt => allBoundsPoints.push(pt));
                });

                casaMapInstance.invalidateSize();
                if (allBoundsPoints.length > 0) {
                    casaMapInstance.fitBounds(allBoundsPoints, { padding: [35, 35], maxZoom: 15 });
                } else {
                    casaMapInstance.setView(casaCoords, 12);
                }

                if (autoSimulate && matchingLines[0] && matchingLines[0].trajet.length >= 2) {
                    startSimulation(matchingLines[0].trajet, matchingLines[0].ligne);
                }
            }

            function renderLignes(lignes) {
                const container = document.getElementById('lignesContainer');
                container.innerHTML = '';

                if (lignes.length === 0) {
                    container.innerHTML = `
                        <div class="col-12 text-center py-5">
                            <p class="text-muted">Aucun transport disponible ne correspond à cette sélection.</p>
                        </div>
                    `;
                    return;
                }

                lignes.forEach(ligne => {
                    const col = document.createElement('div');
                    col.className = 'col-md-6 col-lg-4 ligne-item';
                    col.innerHTML = `
                        <div class="card-bw h-100 p-4 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge rounded-pill bg-dark text-white px-3 py-2">
                                        ${ligne.type_transport}
                                    </span>
                                    <span class="fw-bold text-dark">${ligne.numero}</span>
                                </div>
                                <h3 class="h6 fw-bold text-dark mb-2">${ligne.ligne}</h3>
                                <p class="text-muted small mb-1">
                                    <i class="fa-solid fa-location-dot me-1"></i> ${ligne.localisation_actuelle}
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fa-solid fa-circle-info me-1"></i> ${ligne.etat_service}
                                </p>
                            </div>
                            <button type="button" class="btn btn-bw-outline btn-sm rounded-3 w-100 mt-2 select-ligne-btn" data-id="${ligne.id}">
                                <i class="fa-solid fa-eye me-1"></i> Voir l'itinéraire
                            </button>
                        </div>
                    `;
                    container.appendChild(col);
                });

                attachSelectListeners();
            }

            function filterAndSearch(autoSimulate = false) {
                const typeVal = normalizeType(filterTypeMap.value || filterTypeCards.value);
                const selectedLigne = String(selectLigne.value || '').trim();

                const filtered = transportData.filter(ligne => {
                    const matchType = !typeVal || normalizeType(ligne.type_transport) === typeVal;
                    const matchLigne = !selectedLigne || String(ligne.ligne).trim() === selectedLigne;
                    return matchType && matchLigne;
                });

                renderLignes(filtered);
                updateMapDisplay(autoSimulate);
            }

            function attachSelectListeners() {
                document.querySelectorAll('.select-ligne-btn').forEach(button => {
                    button.addEventListener('click', function () {
                        const ligneId = this.getAttribute('data-id');
                        const ligne = transportData.find(l => String(l.id) === String(ligneId));
                        if (!ligne) return;

                        const typeNorm = normalizeType(ligne.type_transport);
                        filterTypeMap.value = typeNorm;
                        filterTypeCards.value = typeNorm;
                        syncLigneOptions(typeNorm, false);
                        selectLigne.value = String(ligne.ligne).trim();

                        filterAndSearch(true);
                        document.getElementById('map').scrollIntoView({ behavior: 'smooth' });
                    });
                });
            }

            filterTypeMap.addEventListener('change', function () {
                filterTypeCards.value = this.value;
                selectLigne.value = '';
                syncLigneOptions(this.value, false);
                filterAndSearch(false);
            });

            filterTypeCards.addEventListener('change', function () {
                filterTypeMap.value = this.value;
                selectLigne.value = '';
                syncLigneOptions(this.value, false);
                filterAndSearch(false);
            });

            selectLigne.addEventListener('change', function () {
                const chosenLigne = String(this.value || '').trim();
                if (chosenLigne) {
                    const found = transportData.find(item => String(item.ligne).trim() === chosenLigne);
                    if (found && !filterTypeMap.value) {
                        const typeNorm = normalizeType(found.type_transport);
                        filterTypeMap.value = typeNorm;
                        filterTypeCards.value = typeNorm;
                        syncLigneOptions(typeNorm, false);
                        selectLigne.value = chosenLigne;
                    }
                }
                filterAndSearch(true);
            });

            document.getElementById('toggleSimBtn').addEventListener('click', function () {
                const selectedLigne = String(selectLigne.value || '').trim();
                const typeNorm = normalizeType(filterTypeMap.value);
                const target = transportData.find(item => {
                    const mLigne = !selectedLigne || String(item.ligne).trim() === selectedLigne;
                    const mType = !typeNorm || normalizeType(item.type_transport) === typeNorm;
                    return mLigne && mType && Array.isArray(item.trajet) && item.trajet.length >= 2;
                });
                if (target) {
                    startSimulation(target.trajet, target.ligne);
                }
            });

            document.getElementById('stopSimBtn').addEventListener('click', stopSimulation);

            document.getElementById('searchForm').addEventListener('submit', function (e) {
                e.preventDefault();
                filterAndSearch(false);
            });

            document.getElementById('resetMapBtn').addEventListener('click', function () {
                stopSimulation();
                filterTypeMap.value = '';
                filterTypeCards.value = '';
                selectLigne.value = '';
                syncLigneOptions('', false);
                renderLignes(transportData);
                updateMapDisplay(false);
            });

            syncLigneOptions('', false);
            renderLignes(transportData);
            updateMapDisplay(false);
        });
    </script>
</body>
</html>