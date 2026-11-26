<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Responsable Transport - CasaTransport</title>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Leaflet CSS & JS (Carte Casablanca) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Feuille de style CSS externe -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .casa-map-box {
            height: 380px;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            z-index: 1;
        }
        .map-actions-bar {
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .points-counter {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 600;
        }
    </style>
</head>
<body>
    @php
        $transportsCollection = collect($transports ?? []);
        $transportsById = $transportsCollection->keyBy('id');
        $busEnService = $transportsCollection->where('etat_service', 'En service');
    @endphp

    <div id="app-layout">
        <!-- SIDEBAR -->
        <aside id="sidebar">
            <div>
                <div class="brand-header">
                    <div class="brand-logo">
                        <i class="fa-solid fa-bus-simple"></i>
                    </div>
                    <div class="brand-title">
                        <h1>CasaTransport</h1>
                    </div>
                </div>

                <nav class="nav-menu">
                    <div class="nav-section-label">Espace Responsable</div>
                    
                    <button type="button" class="nav-item active" onclick="switchTab('transports')" id="nav-transports">
                        <i class="fa-solid fa-bus-simple" style="color: var(--emerald-green);"></i>
                        <span>Véhicules Stockés</span>
                    </button>

                    <button type="button" class="nav-item" onclick="switchTab('chauffeurs')" id="nav-chauffeurs">
                        <i class="fa-solid fa-users-gear" style="color: var(--accent-amber);"></i>
                        <span>Gestion Chauffeurs</span>
                    </button>

                    <div class="nav-section-label" style="margin-top: 15px;">Cartographie / Maps</div>

                    <button type="button" class="nav-item" onclick="switchTab('map-bus')" id="nav-map-bus">
                        <i class="fa-solid fa-map-location-dot" style="color: var(--emerald-green);"></i>
                        <span>Ajouter Map au Bus</span>
                    </button>

                    <button type="button" class="nav-item" onclick="switchTab('map-busway')" id="nav-map-busway">
                        <i class="fa-solid fa-route" style="color: #0284c7;"></i>
                        <span>Ajouter Map au Busway</span>
                    </button>

                    <button type="button" class="nav-item" onclick="switchTab('map-tramway')" id="nav-map-tramway">
                        <i class="fa-solid fa-train-tram" style="color: var(--accent-amber);"></i>
                        <span>Ajouter Map au Tramway</span>
                    </button>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="admin-profile">
                    <div class="avatar" style="background: var(--accent-amber);">RT</div>
                    <div class="admin-info">
                        <p>Responsable Transport</p>
                        <span>Gestion Flotte & Équipe</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT CONTAINER -->
        <main id="main-content">
            <header>
                <div class="header-title-container">
                    <div class="header-title" id="page-header-title">
                        <i class="fa-solid fa-bus-simple" style="color: var(--emerald-green);"></i> Véhicules Enregistrés dans la Base
                    </div>
                </div>
                <div>
                    <a href="{{ route('adminLogin') }}" class="btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Se déconnecter</span>
                    </a>
                </div>
            </header>

            <div class="content-body">
                
                <!-- AFFICHAGE DES MESSAGES DE SUCCÈS OU D'ERREUR -->
                @if(session('success'))
                    <div style="background-color: #d1fae5; color: #065f46; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                        <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div style="background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px;">
                        <ul style="margin-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- 1. VUE : VOIR LES TRANSPORTS STOCKÉS -->
                <section id="view-transports" class="tab-view active-view">
                    <div class="toolbar-box">
                        <div class="filter-group">
                            <span style="font-weight: 600; color: var(--text-muted);">Liste de tous les moyens de transport disponibles</span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Code / Matricule</th>
                                    <th>Type</th>
                                    <th>Ligne / Zone</th>
                                    <th>Capacité</th>
                                    <th>Localisation</th>
                                    <th>État de Service</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transportsCollection as $transport)
                                    <tr>
                                        <td><strong>{{ $transport->code }}</strong></td>
                                        <td>
                                            <span class="type-badge">
                                                <i class="fa-solid fa-circle-dot"></i>
                                                {{ $transport->type }}
                                            </span>
                                        </td>
                                        <td>{{ $transport->ligne }}</td>
                                        <td>{{ $transport->capacite }} passagers</td>
                                        <td>
                                            <i class="fa-solid fa-location-dot"></i>
                                            {{ $transport->localisation_actuelle }}
                                        </td>
                                        <td>
                                            <span class="status-pill {{ $transport->etat_service == 'En service' ? 'fluid' : ($transport->etat_service == 'En maintenance' ? 'delay' : 'alert') }}">
                                                {{ $transport->etat_service }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="text-align:center; color: var(--text-muted);">
                                            Aucun véhicule stocké dans la base de données.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- 2. VUE : GESTION DES CHAUFFEURS & AFFECTATION -->
                <section id="view-chauffeurs" class="tab-view">
                    <div class="toolbar-box">
                        <div class="filter-group">
                            <span style="font-weight: 600; color: var(--text-muted);">Liste des chauffeurs et affectation des bus</span>
                        </div>
                        <button type="button" class="btn btn-amber" onclick="openChauffeurModal()">
                            <i class="fa-solid fa-user-plus"></i> Employer un Chauffeur
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Identifiant Matricule</th>
                                    <th>Chauffeur</th>
                                    <th>Bus Attribué</th>
                                    <th style="text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($chauffeurs ?? [] as $chauffeur)
                                    @php
                                        $assignedBus = $chauffeur->bus_assigne ? $transportsById->get($chauffeur->bus_assigne) : null;
                                    @endphp
                                    <tr>
                                        <td>{{ $chauffeur->matricule }}</td>
                                        <td>
                                            <strong>{{ $chauffeur->nom }} {{ $chauffeur->prenom }}</strong><br>
                                            <small style="color: var(--text-muted);">{{ $chauffeur->gmail }}</small>
                                        </td>
                                        <td>
                                            <span class="type-badge" style="background: #e0f2fe; color: #0369a1;">
                                                <i class="fa-solid fa-bus"></i>
                                                {{ $assignedBus->code ?? ($chauffeur->bus_assigne ? 'Bus #' . $chauffeur->bus_assigne : 'Aucun bus assigné') }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-btns" style="display: flex; justify-content: flex-end; gap: 8px;">
                                                <button type="button" class="btn btn-amber" style="padding: 6px 12px; font-size: 12px;" onclick="openEditChauffeurModal({{ $chauffeur->id }}, '{{ addslashes($chauffeur->matricule) }}', '{{ addslashes($chauffeur->nom) }}', '{{ addslashes($chauffeur->prenom) }}', '{{ addslashes($chauffeur->gmail) }}')">
                                                    <i class="fa-solid fa-pen-to-square"></i> Modifier
                                                </button>
                                                <button type="button" class="btn btn-emerald" style="padding: 6px 12px; font-size: 12px;" onclick="openAssignModal({{ $chauffeur->id }}, '{{ addslashes($chauffeur->nom . ' ' . $chauffeur->prenom) }}')">
                                                    <i class="fa-solid fa-key"></i> Assigner un Bus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="text-align:center; color: var(--text-muted);">
                                            Aucun chauffeur enregistré pour le moment.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- 3. VUE : AJOUTER MAP AU BUS -->
                <section id="view-map-bus" class="tab-view">
                    <div class="toolbar-box">
                        <div class="filter-group">
                            <span style="font-weight: 600; color: var(--text-muted);">Choisissez un matricule/code puis cliquez sur la carte de Casablanca pour tracer le trajet</span>
                        </div>
                    </div>

                    <div class="card" style="background: #fff; padding: 20px; border-radius: 10px;">
                        <form id="form-map-bus" method="POST" action="" onsubmit="return validateMapSubmit('bus')">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="map_trajet" id="input-trajet-bus">

                            <div class="form-grid">
                                <div class="form-group-full">
                                    <label class="form-label">Matricule / Code du Bus</label>
                                    <select id="select-map-bus" class="select-control" style="width: 100%;" required onchange="updateMapFormAction('bus')">
                                        <option value="">-- Choisir un matricule / code de bus --</option>
                                        @foreach($transportsCollection->where('type', 'Casabus') as $bus)
                                            <option value="{{ $bus->id }}" data-trajet="{{ $bus->map_trajet }}">
                                                {{ $bus->code }} — Ligne {{ $bus->ligne }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group-full">
                                    <label class="form-label">Carte de Casablanca — Tracé du trajet (ligne)</label>
                                    <div id="map-bus" class="casa-map-box"></div>
                                </div>
                            </div>

                            <div class="map-actions-bar">
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <button type="button" class="btn btn-secondary" onclick="undoLastPoint('bus')">
                                        <i class="fa-solid fa-undo"></i> Annuler dernier point
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="clearTrajet('bus')">
                                        <i class="fa-solid fa-rotate-left"></i> Effacer le tracé
                                    </button>
                                    <span id="points-count-bus" class="points-counter">0 point(s) tracé(s)</span>
                                </div>

                                <button type="submit" class="btn btn-emerald">
                                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer Map Bus
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

                <!-- 4. VUE : AJOUTER MAP AU BUSWAY -->
                <section id="view-map-busway" class="tab-view">
                    <div class="toolbar-box">
                        <div class="filter-group">
                            <span style="font-weight: 600; color: var(--text-muted);">Choisissez un matricule/code puis cliquez sur la carte de Casablanca pour tracer le trajet</span>
                        </div>
                    </div>

                    <div class="card" style="background: #fff; padding: 20px; border-radius: 10px;">
                        <form id="form-map-busway" method="POST" action="" onsubmit="return validateMapSubmit('busway')">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="map_trajet" id="input-trajet-busway">

                            <div class="form-grid">
                                <div class="form-group-full">
                                    <label class="form-label">Matricule / Code du Busway</label>
                                    <select id="select-map-busway" class="select-control" style="width: 100%;" required onchange="updateMapFormAction('busway')">
                                        <option value="">-- Choisir un matricule / code de busway --</option>
                                        @foreach($transportsCollection->where('type', 'Busway') as $busway)
                                            <option value="{{ $busway->id }}" data-trajet="{{ $busway->map_trajet }}">
                                                {{ $busway->code }} — Ligne {{ $busway->ligne }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group-full">
                                    <label class="form-label">Carte de Casablanca — Tracé du trajet (ligne)</label>
                                    <div id="map-busway" class="casa-map-box"></div>
                                </div>
                            </div>

                            <div class="map-actions-bar">
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <button type="button" class="btn btn-secondary" onclick="undoLastPoint('busway')">
                                        <i class="fa-solid fa-undo"></i> Annuler dernier point
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="clearTrajet('busway')">
                                        <i class="fa-solid fa-rotate-left"></i> Effacer le tracé
                                    </button>
                                    <span id="points-count-busway" class="points-counter">0 point(s) tracé(s)</span>
                                </div>

                                <button type="submit" class="btn btn-emerald">
                                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer Map Busway
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

                <!-- 5. VUE : AJOUTER MAP AU TRAMWAY -->
                <section id="view-map-tramway" class="tab-view">
                    <div class="toolbar-box">
                        <div class="filter-group">
                            <span style="font-weight: 600; color: var(--text-muted);">Choisissez un matricule/code puis cliquez sur la carte de Casablanca pour tracer le trajet</span>
                        </div>
                    </div>

                    <div class="card" style="background: #fff; padding: 20px; border-radius: 10px;">
                        <form id="form-map-tramway" method="POST" action="" onsubmit="return validateMapSubmit('tramway')">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="map_trajet" id="input-trajet-tramway">

                            <div class="form-grid">
                                <div class="form-group-full">
                                    <label class="form-label">Matricule / Code du Tramway</label>
                                    <select id="select-map-tramway" class="select-control" style="width: 100%;" required onchange="updateMapFormAction('tramway')">
                                        <option value="">-- Choisir un matricule / code de tramway --</option>
                                        @foreach($transportsCollection->where('type', 'Tramway') as $tram)
                                            <option value="{{ $tram->id }}" data-trajet="{{ $tram->map_trajet }}">
                                                {{ $tram->code }} — Ligne {{ $tram->ligne }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group-full">
                                    <label class="form-label">Carte de Casablanca — Tracé du trajet (ligne)</label>
                                    <div id="map-tramway" class="casa-map-box"></div>
                                </div>
                            </div>

                            <div class="map-actions-bar">
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <button type="button" class="btn btn-secondary" onclick="undoLastPoint('tramway')">
                                        <i class="fa-solid fa-undo"></i> Annuler dernier point
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="clearTrajet('tramway')">
                                        <i class="fa-solid fa-rotate-left"></i> Effacer le tracé
                                    </button>
                                    <span id="points-count-tramway" class="points-counter">0 point(s) tracé(s)</span>
                                </div>

                                <button type="submit" class="btn btn-emerald">
                                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer Map Tramway
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

            </div>
        </main>
    </div>

    <!-- MODALE : EMPLOYER UN CHAUFFEUR -->
    <div class="modal-backdrop" id="modal-chauffeur">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Ajouter / Employer un Chauffeur</h3>
                <button type="button" class="btn-icon" onclick="closeChauffeurModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form action="{{ route('responsable.ajouterChauffeur') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group-full">
                        <label class="form-label">Identifiant / Matricule</label>
                        <input type="text" name="matricule" class="form-control" required style="width: 100%;" placeholder="Ex: CH-001">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" class="form-control" required style="width: 100%;" placeholder="Ex: Alami">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" class="form-control" required style="width: 100%;" placeholder="Ex: Mehdi">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Gmail</label>
                        <input type="email" name="gmail" class="form-control" required style="width: 100%;" placeholder="Ex: chauffeur@casatransport.ma">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Mot de passe temporaire</label>
                        <input type="password" name="password" class="form-control" required style="width: 100%;" placeholder="••••••••">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeChauffeurModal()">Annuler</button>
                    <button type="submit" class="btn btn-amber">Confirmer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODALE : MODIFIER UN CHAUFFEUR -->
    <div class="modal-backdrop" id="modal-edit-chauffeur">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Modifier les informations du Chauffeur</h3>
                <button type="button" class="btn-icon" onclick="closeEditChauffeurModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form id="form-edit-chauffeur" method="POST" action="">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group-full">
                        <label class="form-label">Identifiant / Matricule</label>
                        <input type="text" id="edit-matricule" name="matricule" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Nom</label>
                        <input type="text" id="edit-nom" name="nom" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Prénom</label>
                        <input type="text" id="edit-prenom" name="prenom" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Gmail</label>
                        <input type="email" id="edit-gmail" name="gmail" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                        <input type="password" name="password" class="form-control" style="width: 100%;" placeholder="••••••••">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeEditChauffeurModal()">Annuler</button>
                    <button type="submit" class="btn btn-amber">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODALE : ASSIGNER UN BUS À UN CHAUFFEUR -->
    <div class="modal-backdrop" id="modal-assign">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Attribuer un Véhicule</h3>
                <button type="button" class="btn-icon" onclick="closeAssignModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form id="form-assign-bus" method="POST" action="">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group-full">
                        <label class="form-label" id="assign-chauffeur-label" style="font-weight: bold; color: var(--emerald-green);">Chauffeur : </label>
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Choisir le Code du Bus (En service uniquement)</label>
                        <select name="bus_id" id="select-bus-code" class="select-control" style="width: 100%;" required onchange="fillBusDetails()">
                            <option value="">-- Choisir un code de bus --</option>
                            @foreach($busEnService as $t)
                                <option value="{{ $t->id }}"
                                        data-type="{{ $t->type }}"
                                        data-ligne="{{ $t->ligne }}"
                                        data-localisation="{{ $t->localisation_actuelle }}">
                                    {{ $t->code }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Type</label>
                        <input type="text" id="bus-type" class="form-control" style="width: 100%;" disabled placeholder="Sélectionnez un bus...">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Ligne / Zone</label>
                        <input type="text" id="bus-ligne" class="form-control" style="width: 100%;" disabled placeholder="Sélectionnez un bus...">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Localisation Actuelle</label>
                        <input type="text" id="bus-localisation" class="form-control" style="width: 100%;" disabled placeholder="Sélectionnez un bus...">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeAssignModal()">Annuler</button>
                    <button type="submit" class="btn btn-emerald">Valider l'affectation</button>
                </div>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT POUR LA NAVIGATION, LES MODALES ET LES CARTES CASA -->
    <script>
        const casaMaps = {
            bus:    { map: null, polyline: null, markers: [], points: [], mapId: 'map-bus',    color: '#059669' },
            busway: { map: null, polyline: null, markers: [], points: [], mapId: 'map-busway', color: '#0284c7' },
            tramway:{ map: null, polyline: null, markers: [], points: [], mapId: 'map-tramway',color: '#d97706' }
        };

        function switchTab(tabId) {
            document.querySelectorAll('.tab-view').forEach(el => el.classList.remove('active-view'));
            document.getElementById('view-' + tabId).classList.add('active-view');

            document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
            document.getElementById('nav-' + tabId).classList.add('active');

            const titleElement = document.getElementById('page-header-title');
            if (tabId === 'transports') {
                titleElement.innerHTML = '<i class="fa-solid fa-bus-simple" style="color: var(--emerald-green);"></i> Véhicules Enregistrés dans la Base';
            } else if (tabId === 'chauffeurs') {
                titleElement.innerHTML = '<i class="fa-solid fa-users-gear" style="color: var(--accent-amber);"></i> Gestion des Chauffeurs & Affectations';
            } else if (tabId === 'map-bus') {
                titleElement.innerHTML = '<i class="fa-solid fa-map-location-dot" style="color: var(--emerald-green);"></i> Ajouter Map au Bus';
                initCasaMap('bus');
            } else if (tabId === 'map-busway') {
                titleElement.innerHTML = '<i class="fa-solid fa-route" style="color: #0284c7;"></i> Ajouter Map au Busway';
                initCasaMap('busway');
            } else if (tabId === 'map-tramway') {
                titleElement.innerHTML = '<i class="fa-solid fa-train-tram" style="color: var(--accent-amber);"></i> Ajouter Map au Tramway';
                initCasaMap('tramway');
            }
        }

        function initCasaMap(key) {
            const cfg = casaMaps[key];
            if (cfg.map) {
                setTimeout(() => cfg.map.invalidateSize(), 150);
                return;
            }

            // Centre sur Casablanca
            const map = L.map(cfg.mapId).setView([33.5731, -7.5898], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const polyline = L.polyline([], { color: cfg.color, weight: 4 }).addTo(map);

            map.on('click', function (e) {
                addPointToMap(key, [e.latlng.lat, e.latlng.lng]);
            });

            cfg.map = map;
            cfg.polyline = polyline;
        }

        function addPointToMap(key, latLng) {
            const cfg = casaMaps[key];
            cfg.points.push(latLng);
            cfg.polyline.setLatLngs(cfg.points);

            const marker = L.circleMarker(latLng, {
                radius: 5,
                color: cfg.color,
                fillColor: '#ffffff',
                fillOpacity: 1,
                weight: 2
            }).addTo(cfg.map);
            cfg.markers.push(marker);

            syncTrajetState(key);
        }

        function undoLastPoint(key) {
            const cfg = casaMaps[key];
            if (cfg.points.length === 0) return;

            cfg.points.pop();
            cfg.polyline.setLatLngs(cfg.points);

            const lastMarker = cfg.markers.pop();
            if (lastMarker && cfg.map) {
                cfg.map.removeLayer(lastMarker);
            }

            syncTrajetState(key);
        }

        function clearTrajet(key) {
            const cfg = casaMaps[key];
            cfg.points = [];
            if (cfg.polyline) {
                cfg.polyline.setLatLngs([]);
            }
            if (cfg.map && cfg.markers.length) {
                cfg.markers.forEach(m => cfg.map.removeLayer(m));
            }
            cfg.markers = [];
            syncTrajetState(key);
        }

        function syncTrajetState(key) {
            const cfg = casaMaps[key];
            document.getElementById('input-trajet-' + key).value = JSON.stringify(cfg.points);
            const counter = document.getElementById('points-count-' + key);
            if (counter) {
                counter.innerText = cfg.points.length + ' point(s) tracé(s)';
            }
        }

        function updateMapFormAction(key) {
            initCasaMap(key);
            const select = document.getElementById('select-map-' + key);
            const transportId = select.value;
            document.getElementById('form-map-' + key).action = transportId
                ? '/responsable/transports/' + transportId + '/trajet'
                : '';

            clearTrajet(key);

            const selectedOption = select.options[select.selectedIndex];
            const existingTrajet = selectedOption ? selectedOption.getAttribute('data-trajet') : null;

            if (existingTrajet) {
                try {
                    const parsed = JSON.parse(existingTrajet);
                    if (Array.isArray(parsed) && parsed.length > 0) {
                        parsed.forEach(pt => {
                            if (Array.isArray(pt) && pt.length >= 2) {
                                addPointToMap(key, [Number(pt[0]), Number(pt[1])]);
                            }
                        });
                        const bounds = casaMaps[key].polyline.getBounds();
                        if (bounds.isValid()) {
                            casaMaps[key].map.fitBounds(bounds, { padding: [25, 25] });
                        }
                    }
                } catch (e) {}
            }
        }

        function validateMapSubmit(key) {
            const cfg = casaMaps[key];
            if (!cfg.points || cfg.points.length < 2) {
                alert('Veuillez cliquer sur au moins 2 points sur la carte pour tracer le trajet.');
                return false;
            }
            syncTrajetState(key);
            return true;
        }

        function openChauffeurModal() {
            document.getElementById('modal-chauffeur').classList.add('show');
        }

        function closeChauffeurModal() {
            document.getElementById('modal-chauffeur').classList.remove('show');
        }

        function openEditChauffeurModal(id, matricule, nom, prenom, gmail) {
            document.getElementById('edit-matricule').value = matricule;
            document.getElementById('edit-nom').value = nom;
            document.getElementById('edit-prenom').value = prenom;
            document.getElementById('edit-gmail').value = gmail;
            
            document.getElementById('form-edit-chauffeur').action = '/responsable/chauffeurs/' + id;
            
            document.getElementById('modal-edit-chauffeur').classList.add('show');
        }

        function closeEditChauffeurModal() {
            document.getElementById('modal-edit-chauffeur').classList.remove('show');
        }

        function openAssignModal(chauffeurId, chauffeurNom) {
            document.getElementById('assign-chauffeur-label').innerText = "Chauffeur : " + chauffeurNom;
            document.getElementById('form-assign-bus').action = '/responsable/chauffeurs/' + chauffeurId + '/assigner';

            document.getElementById('select-bus-code').value = "";
            document.getElementById('bus-type').value = "";
            document.getElementById('bus-ligne').value = "";
            document.getElementById('bus-localisation').value = "";

            document.getElementById('modal-assign').classList.add('show');
        }

        function fillBusDetails() {
            const select = document.getElementById('select-bus-code');
            const selectedOption = select.options[select.selectedIndex];

            if (!selectedOption || !selectedOption.value) {
                document.getElementById('bus-type').value = "";
                document.getElementById('bus-ligne').value = "";
                document.getElementById('bus-localisation').value = "";
                return;
            }

            document.getElementById('bus-type').value = selectedOption.getAttribute('data-type') || '';
            document.getElementById('bus-ligne').value = selectedOption.getAttribute('data-ligne') || '';
            document.getElementById('bus-localisation').value = selectedOption.getAttribute('data-localisation') || '';
        }

        function closeAssignModal() {
            document.getElementById('modal-assign').classList.remove('show');
        }
    </script>
</body>
</html>