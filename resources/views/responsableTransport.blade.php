<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Responsable Transport - CasaTransport</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        #sidebar {
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        #sidebar::-webkit-scrollbar {
            width: 6px;
        }

        #sidebar::-webkit-scrollbar-thumb {
            background: rgba(100, 116, 139, 0.35);
            border-radius: 999px;
        }

        #sidebar i.fa-solid,
        #sidebar i.fa-regular,
        #sidebar i.fa-brands {
            display: inline-block;
            width: 20px;
            min-width: 20px;
            text-align: center;
            margin-right: 8px;
            font-style: normal;
        }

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
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }
        .kpi-card {
            border-radius: 12px;
            padding: 18px;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
        }
        .kpi-green { background: linear-gradient(135deg, #059669, #10b981); }
        .kpi-amber { background: linear-gradient(135deg, #d97706, #f59e0b); }
        .kpi-blue  { background: linear-gradient(135deg, #0284c7, #38bdf8); }
        .kpi-red   { background: linear-gradient(135deg, #dc2626, #f87171); }
        .kpi-card small {
            display: block;
            font-size: 12px;
            opacity: 0.92;
            font-weight: 600;
        }
        .kpi-card strong {
            font-size: 24px;
            margin-top: 6px;
            display: block;
        }
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 18px;
        }
        .chart-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
        }
        .chart-card h3 {
            font-size: 15px;
            margin-bottom: 12px;
            color: #0f172a;
        }
        .chat-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 16px;
            background: #fff;
            padding: 18px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        .contact-item {
            width: 100%;
            text-align: left;
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 8px;
            margin-bottom: 8px;
            cursor: pointer;
        }
        .contact-item.active {
            background: #0f172a;
            color: #fff;
            border-color: #0f172a;
        }
        .chat-box {
            min-height: 240px;
            max-height: 340px;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 12px;
            background: #f8fafc;
        }
        .msg-bubble {
            padding: 8px 12px;
            border-radius: 8px;
            margin-bottom: 8px;
            max-width: 80%;
            font-size: 13px;
        }
        .msg-sent {
            background: #0f172a;
            color: #fff;
            margin-left: auto;
        }
        .msg-received {
            background: #fff;
            border: 1px solid #cbd5e1;
        }
        @media (max-width: 768px) {
            .chat-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    @php
        $transportsCollection = collect($transports ?? []);
        $transportsById = $transportsCollection->keyBy('id');
        $chauffeursCollection = collect($chauffeurs ?? []);
        $chauffeursById = $chauffeursCollection->keyBy('id');
        $busEnService = $transportsCollection->where('etat_service', 'En service');
        $heuresCollection = collect($heuresTravail ?? []);
        $reclamationsCollection = collect($reclamations ?? []);
        $messagesCollection = collect($messages ?? []);
        $respId = $responsableActifId ?? (auth()->id() ?? 1);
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

                    <button type="button" class="nav-item active" onclick="switchTab('dashboard')" id="nav-dashboard">
                        <i class="fa-solid fa-chart-pie" style="color: #0284c7;"></i>
                        <span>Dashboard Graphique</span>
                    </button>

                    <button type="button" class="nav-item" onclick="switchTab('transports')" id="nav-transports">
                        <i class="fa-solid fa-bus-simple" style="color: var(--emerald-green);"></i>
                        <span>Véhicules Stockés</span>
                    </button>

                    <button type="button" class="nav-item" onclick="switchTab('chauffeurs')" id="nav-chauffeurs">
                        <i class="fa-solid fa-users-gear" style="color: var(--accent-amber);"></i>
                        <span>Gestion Chauffeurs</span>
                    </button>

                    <button type="button" class="nav-item" onclick="switchTab('heures')" id="nav-heures">
                        <i class="fa-solid fa-clock" style="color: #0284c7;"></i>
                        <span>Heures de Travail</span>
                    </button>

                    <button type="button" class="nav-item" onclick="switchTab('reclamations')" id="nav-reclamations">
                        <i class="fa-solid fa-triangle-exclamation" style="color: #dc2626;"></i>
                        <span>Réclamations Chauffeurs</span>
                    </button>

                    <button type="button" class="nav-item" onclick="switchTab('chat')" id="nav-chat">
                        <i class="fa-solid fa-comments" style="color: #059669;"></i>
                        <span>Messagerie Chauffeurs</span>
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
                        <p>{{ auth()->user()->name ?? auth()->user()->nom ?? 'Responsable Transport' }}</p>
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
                        <i class="fa-solid fa-chart-pie" style="color: #0284c7;"></i> Dashboard Graphique Responsable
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

                <!-- 0. VUE : DASHBOARD GRAPHIQUE COLORÉ (UNIQUEMENT DANS L'ONGLET DASHBOARD) -->
                <section id="view-dashboard" class="tab-view active-view">
                    <div class="kpi-grid">
                        <div class="kpi-card kpi-green">
                            <small>Véhicules en service</small>
                            <strong>{{ $busEnService->count() }} / {{ $transportsCollection->count() }}</strong>
                        </div>
                        <div class="kpi-card kpi-amber">
                            <small>Chauffeurs actifs</small>
                            <strong>{{ $chauffeursCollection->count() }}</strong>
                        </div>
                        <div class="kpi-card kpi-blue">
                            <small>Total heures affectées</small>
                            <strong>{{ number_format($heuresCollection->sum('heures_normales') + $heuresCollection->sum('heures_supplementaires'), 2) }} h</strong>
                        </div>
                        <div class="kpi-card kpi-red">
                            <small>Réclamations chauffeurs</small>
                            <strong>{{ $reclamationsCollection->count() }}</strong>
                        </div>
                    </div>

                    <div class="charts-grid">
                        <div class="chart-card">
                            <h3><i class="fa-solid fa-bus" style="color:#059669;"></i> État de la flotte de transport</h3>
                            <canvas id="chartFlotteEtat" height="220"></canvas>
                        </div>

                        <div class="chart-card">
                            <h3><i class="fa-solid fa-clock" style="color:#0284c7;"></i> Heures travaillées par chauffeur</h3>
                            <canvas id="chartHeuresChauffeur" height="220"></canvas>
                        </div>
                    </div>
                </section>

                <!-- 1. VUE : VOIR LES TRANSPORTS STOCKÉS -->
                <section id="view-transports" class="tab-view">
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
                            <span style="font-weight: 600; color: var(--text-muted);">Liste des chauffeurs, salaire total et affectation des bus</span>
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
                                    <th>Salaire Total</th>
                                    <th style="text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($chauffeursCollection as $chauffeur)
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
                                        <td><strong>{{ number_format((float) ($chauffeur->salaire_total ?? 0), 2) }} MAD</strong></td>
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
                                        <td colspan="5" style="text-align:center; color: var(--text-muted);">
                                            Aucun chauffeur enregistré pour le moment.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- 3. VUE : AFFECTER & VALIDER LES HEURES DE TRAVAIL -->
                <section id="view-heures" class="tab-view">
                    <div class="toolbar-box">
                        <div class="filter-group">
                            <span style="font-weight: 600; color: var(--text-muted);">Affectation et validation des heures de travail</span>
                        </div>
                    </div>

                    <div class="card" style="background: #fff; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
                        <form method="POST" action="{{ route('responsable.heures.store') }}">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group-full">
                                    <label class="form-label">Chauffeur</label>
                                    <select name="chauffeur_id" class="select-control" style="width: 100%;" required>
                                        <option value="">-- Sélectionner un chauffeur --</option>
                                        @foreach($chauffeursCollection as $c)
                                            <option value="{{ $c->id }}">{{ $c->matricule }} — {{ $c->nom }} {{ $c->prenom }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="form-label">Date de travail</label>
                                    <input type="date" name="date_travail" class="form-control" value="{{ date('Y-m-d') }}" required style="width: 100%;">
                                </div>

                                <div>
                                    <label class="form-label">Heures normales</label>
                                    <input type="number" step="0.25" min="0" name="heures_normales" id="input-heures-normales" class="form-control" value="8" required style="width: 100%;" oninput="calculerSalaireEstime()">
                                </div>

                                <div>
                                    <label class="form-label">Heures supplémentaires</label>
                                    <input type="number" step="0.25" min="0" name="heures_supplementaires" id="input-heures-sup" class="form-control" value="0" style="width: 100%;" oninput="calculerSalaireEstime()">
                                </div>

                                <div>
                                    <label class="form-label">Taux horaire (MAD / h)</label>
                                    <input type="number" step="0.5" min="0" name="taux_horaire" id="input-taux-horaire" class="form-control" value="45" required style="width: 100%;" oninput="calculerSalaireEstime()">
                                </div>

                                <div class="form-group-full">
                                    <label class="form-label">Salaire estimé calculé (MAD)</label>
                                    <input type="text" id="preview-salaire-estime" class="form-control" value="360.00 MAD" disabled style="width: 100%; font-weight: 700;">
                                </div>
                            </div>

                            <div class="map-actions-bar">
                                <span class="points-counter">Ajouté au salaire total uniquement après confirmation du responsable</span>
                                <button type="submit" class="btn btn-emerald">
                                    <i class="fa-solid fa-clock"></i> Affecter les heures
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Chauffeur</th>
                                    <th>Date</th>
                                    <th>Heures</th>
                                    <th>Salaire</th>
                                    <th>État Chauffeur</th>
                                    <th>État Responsable</th>
                                    <th style="text-align: right;">Validation</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($heuresCollection as $ht)
                                    @php
                                        $chInfo = $chauffeursById->get($ht->chauffeur_id);
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $chInfo ? ($chInfo->nom . ' ' . $chInfo->prenom) : ('Chauffeur #' . $ht->chauffeur_id) }}</strong></td>
                                        <td>{{ $ht->date_travail }}</td>
                                        <td>{{ number_format($ht->heures_normales + $ht->heures_supplementaires, 2) }} h</td>
                                        <td><strong>{{ number_format($ht->salaire_estime, 2) }} MAD</strong></td>
                                        <td><span class="status-pill {{ ($ht->statut_chauffeur ?? 'En attente') == 'Confirmé' ? 'fluid' : 'delay' }}">{{ $ht->statut_chauffeur ?? 'En attente' }}</span></td>
                                        <td><span class="status-pill {{ ($ht->statut_responsable ?? 'En attente') == 'Confirmé' ? 'fluid' : (($ht->statut_responsable ?? '') == 'Annulé' ? 'alert' : 'delay') }}">{{ $ht->statut_responsable ?? 'En attente' }}</span></td>
                                        <td style="text-align: right;">
                                            <div style="display: flex; justify-content: flex-end; gap: 6px;">
                                                <form method="POST" action="{{ route('responsable.heures.valider', $ht->id) }}" style="display:inline;">
                                                    @csrf
                                                    <input type="hidden" name="action" value="confirmer">
                                                    <button type="submit" class="btn btn-emerald" style="padding: 5px 10px; font-size: 12px;">
                                                        <i class="fa-solid fa-check"></i> Confirmer
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('responsable.heures.valider', $ht->id) }}" style="display:inline;">
                                                    @csrf
                                                    <input type="hidden" name="action" value="annuler">
                                                    <button type="submit" class="btn btn-secondary" style="padding: 5px 10px; font-size: 12px;">
                                                        <i class="fa-solid fa-xmark"></i> Annuler
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" style="text-align:center; color: var(--text-muted);">
                                            Aucune heure de travail enregistrée.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- 4. VUE : RÉCLAMATIONS DES CHAUFFEURS -->
                <section id="view-reclamations" class="tab-view">
                    <div class="toolbar-box">
                        <div class="filter-group">
                            <span style="font-weight: 600; color: var(--text-muted);">Suivi et traitement des réclamations soumises par les chauffeurs</span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Chauffeur</th>
                                    <th>Matricule Bus</th>
                                    <th>Objet</th>
                                    <th>État</th>
                                    <th style="text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reclamationsCollection as $rec)
                                    @php
                                        $chRec = $chauffeursById->get($rec->chauffeur_id);
                                        $nomChauffeur = $chRec ? trim(($chRec->nom ?? '') . ' ' . ($chRec->prenom ?? '')) : ('Chauffeur #' . $rec->chauffeur_id);
                                        $trRec = $rec->transport_id
                                            ? $transportsById->get($rec->transport_id)
                                            : ($chRec && ($chRec->bus_assigne ?? null) ? $transportsById->get($chRec->bus_assigne) : null);
                                        $matriculeBus = $trRec->code ?? 'Non assigné';

                                        $rawImage = $rec->image_path ?? $rec->image ?? '';
                                        $imageUrl = '';
                                        if (!empty($rawImage)) {
                                            if (is_resource($rawImage)) {
                                                $rawImage = stream_get_contents($rawImage);
                                            }
                                            if (str_starts_with($rawImage, 'data:image/')) {
                                                $imageUrl = $rawImage;
                                            } elseif (preg_match('/^[a-zA-Z0-9\/\r\n+]+={0,2}$/', $rawImage) && strlen($rawImage) > 100) {
                                                $imageUrl = 'data:image/jpeg;base64,' . preg_replace('/\s+/', '', $rawImage);
                                            } else {
                                                $imageUrl = 'data:image/jpeg;base64,' . base64_encode($rawImage);
                                            }
                                        }
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $nomChauffeur }}</strong></td>
                                        <td><span class="type-badge"><i class="fa-solid fa-bus"></i> {{ $matriculeBus }}</span></td>
                                        <td>{{ $rec->objet }}</td>
                                        <td>
                                            <span class="status-pill {{ $rec->etat == 'Traité' ? 'fluid' : ($rec->etat == 'En cours' ? 'delay' : 'alert') }}">
                                                {{ $rec->etat }}
                                            </span>
                                        </td>
                                        <td style="text-align: right;">
                                            <div style="display: flex; justify-content: flex-end; gap: 6px;">
                                                <button type="button" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;"
                                                        onclick="openDetailReclamationModal(this)"
                                                        data-chauffeur="{{ e($nomChauffeur) }}"
                                                        data-matricule="{{ e($matriculeBus) }}"
                                                        data-objet="{{ e($rec->objet) }}"
                                                        data-description="{{ e($rec->description) }}"
                                                        data-image="{{ e($imageUrl) }}">
                                                    <i class="fa-solid fa-eye"></i> Détails & Image
                                                </button>
                                                <button type="button" class="btn btn-amber" style="padding: 6px 10px; font-size: 12px;"
                                                        onclick="openReclamationModal({{ $rec->id }}, '{{ addslashes($rec->objet) }}', '{{ addslashes($rec->etat) }}', '{{ addslashes($rec->reponse_admin ?? '') }}')">
                                                    <i class="fa-solid fa-reply"></i> Statut
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align:center; color: var(--text-muted);">
                                            Aucune réclamation enregistrée pour le moment.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- 5. VUE : MESSAGERIE / CHAT AVEC CHAUFFEURS -->
                <section id="view-chat" class="tab-view">
                    <div class="chat-layout">
                        <div>
                            <div class="form-label" style="margin-bottom: 10px;">Contacts Chauffeurs</div>
                            @forelse($chauffeursCollection as $idx => $c)
                                <button type="button"
                                        class="contact-item {{ $idx === 0 ? 'active' : '' }}"
                                        data-chauffeur-id="{{ $c->id }}"
                                        data-chauffeur-nom="{{ $c->nom }} {{ $c->prenom }}"
                                        onclick="selectChauffeurContact(this)">
                                    <strong>{{ $c->nom }} {{ $c->prenom }}</strong><br>
                                    <small style="opacity: 0.75;">Matricule : {{ $c->matricule }}</small>
                                </button>
                            @empty
                                <p style="color: var(--text-muted); font-size: 13px;">Aucun chauffeur.</p>
                            @endforelse
                        </div>

                        <div>
                            <div style="font-weight: 700; margin-bottom: 10px;" id="respChatHeader">
                                Conversation avec : {{ $chauffeursCollection->first() ? ($chauffeursCollection->first()->nom . ' ' . $chauffeursCollection->first()->prenom) : '-' }}
                            </div>
                            <div id="respChatMessages" class="chat-box"></div>
                            <form method="POST" action="{{ route('responsable.messages.store') }}">
                                @csrf
                                <input type="hidden" name="expediteur_id" value="{{ $respId }}">
                                <input type="hidden" name="destinataire_id" id="respDestinataireId" value="{{ $chauffeursCollection->first()->id ?? '' }}">
                                <div style="display: flex; gap: 8px;">
                                    <input type="text" name="contenu" class="form-control" required style="width: 100%;" placeholder="Écrire un message au chauffeur...">
                                    <button type="submit" class="btn btn-emerald"><i class="fa-solid fa-paper-plane"></i> Envoyer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>

                <!-- 6. VUE : AJOUTER MAP AU BUS -->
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
                                    <button type="button" class="btn btn-secondary" onclick="undoLastPoint('bus')"><i class="fa-solid fa-undo"></i> Annuler dernier point</button>
                                    <button type="button" class="btn btn-secondary" onclick="clearTrajet('bus')"><i class="fa-solid fa-rotate-left"></i> Effacer le tracé</button>
                                    <span id="points-count-bus" class="points-counter">0 point(s) tracé(s)</span>
                                </div>
                                <button type="submit" class="btn btn-emerald"><i class="fa-solid fa-floppy-disk"></i> Enregistrer Map Bus</button>
                            </div>
                        </form>
                    </div>
                </section>

                <!-- 7. VUE : AJOUTER MAP AU BUSWAY -->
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
                                    <button type="button" class="btn btn-secondary" onclick="undoLastPoint('busway')"><i class="fa-solid fa-undo"></i> Annuler dernier point</button>
                                    <button type="button" class="btn btn-secondary" onclick="clearTrajet('busway')"><i class="fa-solid fa-rotate-left"></i> Effacer le tracé</button>
                                    <span id="points-count-busway" class="points-counter">0 point(s) tracé(s)</span>
                                </div>
                                <button type="submit" class="btn btn-emerald"><i class="fa-solid fa-floppy-disk"></i> Enregistrer Map Busway</button>
                            </div>
                        </form>
                    </div>
                </section>

                <!-- 8. VUE : AJOUTER MAP AU TRAMWAY -->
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
                                    <button type="button" class="btn btn-secondary" onclick="undoLastPoint('tramway')"><i class="fa-solid fa-undo"></i> Annuler dernier point</button>
                                    <button type="button" class="btn btn-secondary" onclick="clearTrajet('tramway')"><i class="fa-solid fa-rotate-left"></i> Effacer le tracé</button>
                                    <span id="points-count-tramway" class="points-counter">0 point(s) tracé(s)</span>
                                </div>
                                <button type="submit" class="btn btn-emerald"><i class="fa-solid fa-floppy-disk"></i> Enregistrer Map Tramway</button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <!-- MODALE : DÉTAILS RÉCLAMATION -->
    <div class="modal-backdrop" id="modal-detail-reclamation">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Détails de la Réclamation</h3>
                <button type="button" class="btn-icon" onclick="closeDetailReclamationModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div style="padding: 15px 0;">
                <p><strong>Chauffeur :</strong> <span id="detail-rec-chauffeur"></span></p>
                <p><strong>Matricule du Bus :</strong> <span id="detail-rec-matricule"></span></p>
                <p><strong>Objet :</strong> <span id="detail-rec-objet"></span></p>
                <p><strong>Description :</strong></p>
                <div id="detail-rec-description" style="background:#f8fafc; padding:10px; border-radius:8px; border:1px solid #e2e8f0; margin-bottom:12px;"></div>
                <div id="detail-rec-image-wrap"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeDetailReclamationModal()">Fermer</button>
            </div>
        </div>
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
                    <div class="form-group-full"><label class="form-label">Identifiant / Matricule</label><input type="text" name="matricule" class="form-control" required style="width: 100%;"></div>
                    <div class="form-group-full"><label class="form-label">Nom</label><input type="text" name="nom" class="form-control" required style="width: 100%;"></div>
                    <div class="form-group-full"><label class="form-label">Prénom</label><input type="text" name="prenom" class="form-control" required style="width: 100%;"></div>
                    <div class="form-group-full"><label class="form-label">Gmail</label><input type="email" name="gmail" class="form-control" required style="width: 100%;"></div>
                    <div class="form-group-full"><label class="form-label">Mot de passe temporaire</label><input type="password" name="password" class="form-control" required style="width: 100%;"></div>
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
                    <div class="form-group-full"><label class="form-label">Identifiant / Matricule</label><input type="text" id="edit-matricule" name="matricule" class="form-control" required style="width: 100%;"></div>
                    <div class="form-group-full"><label class="form-label">Nom</label><input type="text" id="edit-nom" name="nom" class="form-control" required style="width: 100%;"></div>
                    <div class="form-group-full"><label class="form-label">Prénom</label><input type="text" id="edit-prenom" name="prenom" class="form-control" required style="width: 100%;"></div>
                    <div class="form-group-full"><label class="form-label">Gmail</label><input type="email" id="edit-gmail" name="gmail" class="form-control" required style="width: 100%;"></div>
                    <div class="form-group-full"><label class="form-label">Nouveau mot de passe</label><input type="password" name="password" class="form-control" style="width: 100%;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeEditChauffeurModal()">Annuler</button>
                    <button type="submit" class="btn btn-amber">Enregistrer</button>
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
                    <div class="form-group-full"><label class="form-label" id="assign-chauffeur-label" style="font-weight: bold; color: var(--emerald-green);">Chauffeur : </label></div>
                    <div class="form-group-full">
                        <label class="form-label">Choisir le Code du Bus (En service uniquement)</label>
                        <select name="bus_id" id="select-bus-code" class="select-control" style="width: 100%;" required onchange="fillBusDetails()">
                            <option value="">-- Choisir un code de bus --</option>
                            @foreach($busEnService as $t)
                                <option value="{{ $t->id }}" data-type="{{ $t->type }}" data-ligne="{{ $t->ligne }}" data-localisation="{{ $t->localisation_actuelle }}">{{ $t->code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group-full"><label class="form-label">Type</label><input type="text" id="bus-type" class="form-control" style="width: 100%;" disabled></div>
                    <div class="form-group-full"><label class="form-label">Ligne / Zone</label><input type="text" id="bus-ligne" class="form-control" style="width: 100%;" disabled></div>
                    <div class="form-group-full"><label class="form-label">Localisation Actuelle</label><input type="text" id="bus-localisation" class="form-control" style="width: 100%;" disabled></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeAssignModal()">Annuler</button>
                    <button type="submit" class="btn btn-emerald">Valider l'affectation</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODALE : TRAITER UNE RÉCLAMATION CHAUFFEUR -->
    <div class="modal-backdrop" id="modal-reclamation">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Traiter la Réclamation</h3>
                <button type="button" class="btn-icon" onclick="closeReclamationModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form id="form-reclamation-update" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group-full"><label class="form-label" id="rec-objet-label" style="font-weight: bold;">Objet : </label></div>
                    <div class="form-group-full">
                        <label class="form-label">État de la réclamation</label>
                        <select name="etat" id="rec-etat" class="select-control" style="width: 100%;" required>
                            <option value="En attente">En attente</option>
                            <option value="En cours">En cours</option>
                            <option value="Traité">Traité</option>
                            <option value="Rejeté">Rejeté</option>
                        </select>
                    </div>
                    <div class="form-group-full">
                        <label class="form-label">Réponse au chauffeur</label>
                        <textarea name="reponse_admin" id="rec-reponse" rows="3" class="form-control" style="width: 100%;"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeReclamationModal()">Annuler</button>
                    <button type="submit" class="btn btn-emerald">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const allMessages = @json($messagesCollection);
        const statsTransports = @json($statsTransports ?? ['en_service' => 0, 'en_maintenance' => 0, 'arret' => 0]);
        const heuresParChauffeur = @json($heuresParChauffeur ?? []);
        let selectedChauffeurChatId = @json($chauffeursCollection->first()->id ?? null);
        let chartsInitialized = false;

        const casaMaps = {
            bus:    { map: null, polyline: null, markers: [], points: [], mapId: 'map-bus',    color: '#059669' },
            busway: { map: null, polyline: null, markers: [], points: [], mapId: 'map-busway', color: '#0284c7' },
            tramway:{ map: null, polyline: null, markers: [], points: [], mapId: 'map-tramway',color: '#d97706' }
        };

        function initDashboardCharts() {
            if (chartsInitialized || typeof Chart === 'undefined') return;
            chartsInitialized = true;

            const ctxFlotte = document.getElementById('chartFlotteEtat');
            if (ctxFlotte) {
                new Chart(ctxFlotte, {
                    type: 'doughnut',
                    data: {
                        labels: ['En service', 'En maintenance', 'Autre état'],
                        datasets: [{
                            data: [
                                statsTransports.en_service || 0,
                                statsTransports.en_maintenance || 0,
                                statsTransports.arret || 0
                            ],
                            backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                            borderWidth: 1
                        }]
                    },
                    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
                });
            }

            const ctxHeures = document.getElementById('chartHeuresChauffeur');
            if (ctxHeures) {
                new Chart(ctxHeures, {
                    type: 'bar',
                    data: {
                        labels: heuresParChauffeur.map(item => item.nom),
                        datasets: [{
                            label: 'Heures travaillées (h)',
                            data: heuresParChauffeur.map(item => item.heures),
                            backgroundColor: ['#0284c7', '#059669', '#d97706', '#7c3aed', '#ec4899'],
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: { y: { beginAtZero: true } }
                    }
                });
            }
        }

        function switchTab(tabId) {
            document.querySelectorAll('.tab-view').forEach(el => el.classList.remove('active-view'));
            const targetView = document.getElementById('view-' + tabId);
            if (!targetView) return;
            targetView.classList.add('active-view');

            document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
            const activeNav = document.getElementById('nav-' + tabId);
            if (activeNav) activeNav.classList.add('active');

            const titleElement = document.getElementById('page-header-title');
            const titles = {
                dashboard: '<i class="fa-solid fa-chart-pie" style="color: #0284c7;"></i> Dashboard Graphique Responsable',
                transports: '<i class="fa-solid fa-bus-simple" style="color: var(--emerald-green);"></i> Véhicules Enregistrés dans la Base',
                chauffeurs: '<i class="fa-solid fa-users-gear" style="color: var(--accent-amber);"></i> Gestion des Chauffeurs & Affectations',
                heures: '<i class="fa-solid fa-clock" style="color: #0284c7;"></i> Heures de Travail & Validation',
                reclamations: '<i class="fa-solid fa-triangle-exclamation" style="color: #dc2626;"></i> Réclamations des Chauffeurs',
                chat: '<i class="fa-solid fa-comments" style="color: #059669;"></i> Messagerie Chauffeurs',
                'map-bus': '<i class="fa-solid fa-map-location-dot" style="color: var(--emerald-green);"></i> Ajouter Map au Bus',
                'map-busway': '<i class="fa-solid fa-route" style="color: #0284c7;"></i> Ajouter Map au Busway',
                'map-tramway': '<i class="fa-solid fa-train-tram" style="color: var(--accent-amber);"></i> Ajouter Map au Tramway'
            };
            titleElement.innerHTML = titles[tabId] || 'Espace Responsable';

            if (tabId === 'dashboard') {
                initDashboardCharts();
            } else if (tabId === 'chat') {
                renderRespChat();
            } else if (tabId.startsWith('map-')) {
                initCasaMap(tabId.replace('map-', ''));
            }
        }

        function selectChauffeurContact(btn) {
            document.querySelectorAll('.contact-item').forEach(el => el.classList.remove('active'));
            btn.classList.add('active');
            selectedChauffeurChatId = btn.getAttribute('data-chauffeur-id');
            document.getElementById('respDestinataireId').value = selectedChauffeurChatId;
            document.getElementById('respChatHeader').textContent = 'Conversation avec : ' + btn.getAttribute('data-chauffeur-nom');
            renderRespChat();
        }

        function renderRespChat() {
            const box = document.getElementById('respChatMessages');
            if (!box) return;
            const filtered = allMessages.filter(m =>
                (m.expediteur_type === 'chauffeur' && String(m.expediteur_id) === String(selectedChauffeurChatId)) ||
                (m.destinataire_type === 'chauffeur' && String(m.destinataire_id) === String(selectedChauffeurChatId))
            );
            if (filtered.length === 0) {
                box.innerHTML = '<p style="color: var(--text-muted); font-size: 13px;">Aucun message avec ce chauffeur.</p>';
                return;
            }
            box.innerHTML = filtered.map(m => {
                const isMine = m.expediteur_type === 'responsable';
                return `<div class="msg-bubble ${isMine ? 'msg-sent' : 'msg-received'}">${m.contenu}</div>`;
            }).join('');
            box.scrollTop = box.scrollHeight;
        }

        function openDetailReclamationModal(btn) {
            document.getElementById('detail-rec-chauffeur').textContent = btn.getAttribute('data-chauffeur');
            document.getElementById('detail-rec-matricule').textContent = btn.getAttribute('data-matricule');
            document.getElementById('detail-rec-objet').textContent = btn.getAttribute('data-objet');
            document.getElementById('detail-rec-description').textContent = btn.getAttribute('data-description');
            const imgUrl = btn.getAttribute('data-image');
            document.getElementById('detail-rec-image-wrap').innerHTML = imgUrl
                ? `<img src="${imgUrl}" alt="Image réclamation" onerror="this.replaceWith(Object.assign(document.createElement('p'), {textContent: 'Format d\\'image invalide dans la base.', style: 'color:#dc2626;font-size:13px;'}));" style="max-width:100%; max-height:260px; border-radius:8px; border:1px solid #cbd5e1;">`
                : '<p style="color: var(--text-muted); font-size: 13px;">Aucune image jointe.</p>';
            document.getElementById('modal-detail-reclamation').classList.add('show');
        }

        function closeDetailReclamationModal() {
            document.getElementById('modal-detail-reclamation').classList.remove('show');
        }

        function calculerSalaireEstime() {
            const hn = parseFloat(document.getElementById('input-heures-normales').value) || 0;
            const hs = parseFloat(document.getElementById('input-heures-sup').value) || 0;
            const taux = parseFloat(document.getElementById('input-taux-horaire').value) || 0;
            document.getElementById('preview-salaire-estime').value = ((hn + hs) * taux).toFixed(2) + ' MAD';
        }

        function openReclamationModal(id, objet, etat, reponse) {
            document.getElementById('rec-objet-label').innerText = 'Objet : ' + objet;
            document.getElementById('rec-etat').value = etat || 'En attente';
            document.getElementById('rec-reponse').value = reponse || '';
            document.getElementById('form-reclamation-update').action = '/responsable/reclamations/' + id;
            document.getElementById('modal-reclamation').classList.add('show');
        }

        function closeReclamationModal() {
            document.getElementById('modal-reclamation').classList.remove('show');
        }

        function initCasaMap(key) {
            const cfg = casaMaps[key];
            if (cfg.map) {
                setTimeout(() => cfg.map.invalidateSize(), 150);
                return;
            }
            const map = L.map(cfg.mapId).setView([33.5731, -7.5898], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
            const polyline = L.polyline([], { color: cfg.color, weight: 4 }).addTo(map);
            map.on('click', function (e) { addPointToMap(key, [e.latlng.lat, e.latlng.lng]); });
            cfg.map = map;
            cfg.polyline = polyline;
        }

        function addPointToMap(key, latLng) {
            const cfg = casaMaps[key];
            cfg.points.push(latLng);
            cfg.polyline.setLatLngs(cfg.points);
            const marker = L.circleMarker(latLng, { radius: 5, color: cfg.color, fillColor: '#ffffff', fillOpacity: 1, weight: 2 }).addTo(cfg.map);
            cfg.markers.push(marker);
            syncTrajetState(key);
        }

        function undoLastPoint(key) {
            const cfg = casaMaps[key];
            if (cfg.points.length === 0) return;
            cfg.points.pop();
            cfg.polyline.setLatLngs(cfg.points);
            const lastMarker = cfg.markers.pop();
            if (lastMarker && cfg.map) cfg.map.removeLayer(lastMarker);
            syncTrajetState(key);
        }

        function clearTrajet(key) {
            const cfg = casaMaps[key];
            cfg.points = [];
            if (cfg.polyline) cfg.polyline.setLatLngs([]);
            if (cfg.map && cfg.markers.length) cfg.markers.forEach(m => cfg.map.removeLayer(m));
            cfg.markers = [];
            syncTrajetState(key);
        }

        function syncTrajetState(key) {
            const cfg = casaMaps[key];
            document.getElementById('input-trajet-' + key).value = JSON.stringify(cfg.points);
            const counter = document.getElementById('points-count-' + key);
            if (counter) counter.innerText = cfg.points.length + ' point(s) tracé(s)';
        }

        function updateMapFormAction(key) {
            initCasaMap(key);
            const select = document.getElementById('select-map-' + key);
            const transportId = select.value;
            document.getElementById('form-map-' + key).action = transportId ? '/responsable/transports/' + transportId + '/trajet' : '';
            clearTrajet(key);
            const selectedOption = select.options[select.selectedIndex];
            const existingTrajet = selectedOption ? selectedOption.getAttribute('data-trajet') : null;
            if (existingTrajet) {
                try {
                    const parsed = JSON.parse(existingTrajet);
                    if (Array.isArray(parsed) && parsed.length > 0) {
                        parsed.forEach(pt => { if (Array.isArray(pt) && pt.length >= 2) addPointToMap(key, [Number(pt[0]), Number(pt[1])]); });
                        const bounds = casaMaps[key].polyline.getBounds();
                        if (bounds.isValid()) casaMaps[key].map.fitBounds(bounds, { padding: [25, 25] });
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

        function openChauffeurModal() { document.getElementById('modal-chauffeur').classList.add('show'); }
        function closeChauffeurModal() { document.getElementById('modal-chauffeur').classList.remove('show'); }
        function openEditChauffeurModal(id, matricule, nom, prenom, gmail) {
            document.getElementById('edit-matricule').value = matricule;
            document.getElementById('edit-nom').value = nom;
            document.getElementById('edit-prenom').value = prenom;
            document.getElementById('edit-gmail').value = gmail;
            document.getElementById('form-edit-chauffeur').action = '/responsable/chauffeurs/' + id;
            document.getElementById('modal-edit-chauffeur').classList.add('show');
        }
        function closeEditChauffeurModal() { document.getElementById('modal-edit-chauffeur').classList.remove('show'); }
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
            document.getElementById('bus-type').value = selectedOption?.getAttribute('data-type') || '';
            document.getElementById('bus-ligne').value = selectedOption?.getAttribute('data-ligne') || '';
            document.getElementById('bus-localisation').value = selectedOption?.getAttribute('data-localisation') || '';
        }
        function closeAssignModal() { document.getElementById('modal-assign').classList.remove('show'); }

        const urlParams = new URLSearchParams(window.location.search);
        const initialTab = urlParams.get('tab');
        const initialChauffeurChatId = urlParams.get('chauffeur_chat_id');

        if (initialChauffeurChatId) {
            const targetBtn = document.querySelector(`.contact-item[data-chauffeur-id="${initialChauffeurChatId}"]`);
            if (targetBtn) {
                selectChauffeurContact(targetBtn);
            }
        }

        if (initialTab && document.getElementById('view-' + initialTab)) {
            switchTab(initialTab);
        } else {
            initDashboardCharts();
        }
    </script>
</body>
</html>