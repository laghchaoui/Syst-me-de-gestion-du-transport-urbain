<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration du Transport Urbain</title>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Feuille de style CSS externe -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    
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
                    <div class="nav-section-label">Modules d'Administration</div>
                    
                    <button class="nav-item active" onclick="switchTab('transport')" id="nav-transport">
                        <i class="fa-solid fa-bus-simple" style="color: var(--emerald-green);"></i>
                        <span>Moyens de Transport</span>
                    </button>

                    <button class="nav-item" onclick="switchTab('users')" id="nav-users">
                        <i class="fa-solid fa-users-gear" style="color: var(--accent-amber);"></i>
                        <span>Gestion Utilisateurs</span>
                    </button>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="admin-profile">
                    <div class="avatar">YL</div>
                    <div class="admin-info">
                        <p>Yahya Laghchaoui</p>
                        <span>Super Administrateur</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT CONTAINER -->
        <main id="main-content">
            <header>
                <div class="header-title-container">
                    <div class="header-title" id="page-header-title">
                        <i class="fa-solid fa-bus-simple" style="color: var(--emerald-green);"></i> Gestion des Moyens de Transport
                    </div>
                </div>
                <div>
                    <a href="{{route('adminLogin')}}" class="btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Se déconnecter</span>
                    </a>
                </div>
            </header>

            <div class="content-body">
                
                <!-- 1. VUE GÉRER LES MOYENS DE TRANSPORT -->
                <section id="view-transport" class="tab-view active-view">
                    <div class="toolbar-box">
                        <div class="filter-group">
                            <span style="font-weight: 600; color: var(--text-muted);">Liste des véhicules enregistrés</span>
                        </div>
                        <button class="btn btn-emerald" onclick="openTransportModal()">
                            <i class="fa-solid fa-plus"></i> Ajouter un Véhicule
                        </button>
                    </div>

                    @if ($errors->any())
                        <div style="background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; font-size: 13px;">
                            <ul style="margin-left: 20px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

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
                                    <th style="text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transports ?? [] as $transport)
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
                                        <td>
                                            <div class="action-btns" style="display: flex; justify-content: flex-end;">
                                                <button type="button" class="btn-icon" title="Modifier" onclick="openEditModal({{ $transport }})">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" style="text-align:center; color: var(--text-muted);">
                                            Aucun véhicule enregistré.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- 2. VUE GÉRER LES UTILISATEURS -->
                <section id="view-users" class="tab-view">
                    <div class="toolbar-box">
                        <div class="filter-group">
                            <span style="font-weight: 600; color: var(--text-muted);">Liste des utilisateurs et agents</span>
                        </div>
                        <button class="btn btn-emerald" onclick="openUserModal()">
                            <i class="fa-solid fa-user-plus"></i> Ajouter un Utilisateur
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Identifiant Matricule</th>
                                    <th>Agent</th>
                                    <th>Rôle</th>
                                    <th style="text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users ?? [] as $user)
                                    <tr>
                                        <td>{{ $user->matricule }}</td>
                                        <td>
                                            <strong>{{ $user->nom }} {{ $user->prenom }}</strong><br>
                                            <small style="color: var(--text-muted);">{{ $user->gmail }}</small>
                                        </td>
                                        <td>
                                            <span class="type-badge">
                                                {{ $user->role }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-btns" style="display: flex; justify-content: flex-end;">
                                                <button type="button" class="btn-icon" title="Modifier" onclick="openEditUserModal({{ $user }})">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align:center; color: var(--text-muted);">
                                            Aucun utilisateur supplémentaire enregistré.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

            </div>
        </main>
    </div>

    <!-- MODALE AJOUT DE VÉHICULE -->
    <div class="modal-backdrop" id="modal-transport">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Ajouter un Véhicule</h3>
                <button class="btn-icon" onclick="closeTransportModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form action="{{ route('transports.ajouterTransport') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group-full">
                        <label class="form-label">Code / Matricule</label>
                        <input type="text" name="code" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Type de Véhicule</label>
                        <select name="type" class="select-control" style="width: 100%;">
                            <option value="Tramway">Tramway</option>
                            <option value="Busway">Busway</option>
                            <option value="Casabus">Casabus</option>
                        </select>
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Ligne / Zone Assignée</label>
                        <input type="text" name="ligne" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Capacité (passagers)</label>
                        <input type="number" name="capacite" class="form-control" required min="1" placeholder="Ex: 50" style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Localisation Actuelle</label>
                        <input type="text" name="localisation_actuelle" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">État de Service</label>
                        <select name="etat_service" class="select-control" style="width: 100%;">
                            <option value="En service">En service</option>
                            <option value="En maintenance">En maintenance</option>
                            <option value="Hors service">Hors service</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeTransportModal()">Annuler</button>
                    <button type="submit" class="btn btn-emerald">Enregistrer le Véhicule</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODALE MODIFIER DE VÉHICULE -->
    <div class="modal-backdrop" id="modal-edit-transport">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Modifier le Véhicule</h3>
                <button class="btn-icon" onclick="closeEditModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form id="form-edit-transport" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group-full">
                        <label class="form-label">Code / Matricule</label>
                        <input type="text" name="code" id="edit-code" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Type de Véhicule</label>
                        <select name="type" id="edit-type" class="select-control" style="width: 100%;">
                            <option value="Tramway">Tramway</option>
                            <option value="Busway">Busway</option>
                            <option value="Casabus">Casabus</option>
                        </select>
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Ligne / Zone Assignée</label>
                        <input type="text" name="ligne" id="edit-ligne" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Capacité (passagers)</label>
                        <input type="number" name="capacite" id="edit-capacite" class="form-control" required min="1" style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Localisation Actuelle</label>
                        <input type="text" name="localisation_actuelle" id="edit-localisation" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">État de Service</label>
                        <select name="etat_service" id="edit-etat" class="select-control" style="width: 100%;">
                            <option value="En service">En service</option>
                            <option value="En maintenance">En maintenance</option>
                            <option value="Hors service">Hors service</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Annuler</button>
                    <button type="submit" class="btn btn-emerald">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODALE AJOUT D'UTILISATEUR -->
    <div class="modal-backdrop" id="modal-user">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Ajouter un Utilisateur</h3>
                <button class="btn-icon" onclick="closeUserModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form action="{{ route('users.ajouterUtilisateur') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group-full">
                        <label class="form-label">Identifiant / Matricule</label>
                        <input type="text" name="matricule" class="form-control" required style="width: 100%;" placeholder="Ex: MAT-001">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" class="form-control" required style="width: 100%;" placeholder="Ex: Laghchaoui">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" class="form-control" required style="width: 100%;" placeholder="Ex: Yahya">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Gmail</label>
                        <input type="email" name="gmail" class="form-control" required style="width: 100%;" placeholder="Ex: exemple@gmail.com">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Rôle</label>
                        <select name="role" class="select-control" style="width: 100%;">
                            <option value="responsable">Responsable transport</option>
                            <option value="administrateur">Administrateur</option>
                        </select>
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required style="width: 100%;" placeholder="••••••••">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeUserModal()">Annuler</button>
                    <button type="submit" class="btn btn-emerald">Enregistrer l'Utilisateur</button>
                </div>
            </form>
        </div>
    </div>


    <!-- MODALE MODIFIER D'UTILISATEUR -->
    <div class="modal-backdrop" id="modal-edit-user">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Modifier l'Utilisateur</h3>
                <button class="btn-icon" onclick="closeEditUserModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form id="form-edit-user" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group-full">
                        <label class="form-label">Identifiant / Matricule</label>
                        <input type="text" name="matricule" id="edit-user-matricule" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" id="edit-user-nom" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" id="edit-user-prenom" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Gmail</label>
                        <input type="email" name="gmail" id="edit-user-gmail" class="form-control" required style="width: 100%;">
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Rôle</label>
                        <select name="role" id="edit-user-role" class="select-control" style="width: 100%;">
                            <option value="responsable">Responsable transport</option>
                            <option value="administrateur">Administrateur</option>
                        </select>
                    </div>

                    <div class="form-group-full">
                        <label class="form-label">Nouveau mot de passe (laisser vide si inchangé)</label>
                        <input type="password" name="password" class="form-control" style="width: 100%;" placeholder="••••••••">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeEditUserModal()">Annuler</button>
                    <button type="submit" class="btn btn-emerald">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT POUR LA NAVIGATION ET LES MODALES -->
    <script>
        function switchTab(tabId) {
            // Gestion des vues
            document.querySelectorAll('.tab-view').forEach(el => el.classList.remove('active-view'));
            document.getElementById('view-' + tabId).classList.add('active-view');

            // Gestion de la sidebar active
            document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
            document.getElementById('nav-' + tabId).classList.add('active');

            // Titre du header
            const titleElement = document.getElementById('page-header-title');
            if (tabId === 'transport') {
                titleElement.innerHTML = '<i class="fa-solid fa-bus-simple" style="color: var(--emerald-green);"></i> Gestion des Moyens de Transport';
            } else if (tabId === 'users') {
                titleElement.innerHTML = '<i class="fa-solid fa-users-gear" style="color: var(--accent-amber);"></i> Gestion des Utilisateurs';
            }
        }

        function openTransportModal() {
            document.getElementById('modal-transport').classList.add('show');
        }

        function closeTransportModal() {
            document.getElementById('modal-transport').classList.remove('show');
        }

        function openUserModal() {
            document.getElementById('modal-user').classList.add('show');
        }

        function closeUserModal() {
            document.getElementById('modal-user').classList.remove('show');
        }

        function openEditModal(transport) {
            // Remplir les champs avec les données du transport cliqué
            document.getElementById('edit-code').value = transport.code;
            document.getElementById('edit-type').value = transport.type;
            document.getElementById('edit-ligne').value = transport.ligne;
            document.getElementById('edit-capacite').value = transport.capacite;
            document.getElementById('edit-localisation').value = transport.localisation_actuelle;
            document.getElementById('edit-etat').value = transport.etat_service;

            // Définir l'URL d'action du formulaire avec l'ID du transport
            document.getElementById('form-edit-transport').action = '/admin/transports/' + transport.id;

            // Afficher la modale
            document.getElementById('modal-edit-transport').classList.add('show');
        }

        function closeEditModal() {
            document.getElementById('modal-edit-transport').classList.remove('show');
        }

        function openEditUserModal(user) {
            // Remplir les champs avec les données de l'utilisateur cliqué
            document.getElementById('edit-user-matricule').value = user.matricule;
            document.getElementById('edit-user-nom').value = user.nom;
            document.getElementById('edit-user-prenom').value = user.prenom;
            document.getElementById('edit-user-gmail').value = user.gmail;
            document.getElementById('edit-user-role').value = user.role;

            // Définir l'URL d'action du formulaire avec l'ID de l'utilisateur
            document.getElementById('form-edit-user').action = '/admin/users/' + user.id;

            // Afficher la modale
            document.getElementById('modal-edit-user').classList.add('show');
        }

        function closeEditUserModal() {
            document.getElementById('modal-edit-user').classList.remove('show');
        }
    </script>
</body>
</html>