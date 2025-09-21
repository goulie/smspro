@extends('dashboard.layout')

@section('page-title', 'Accueil')

@section('content')

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="content-page-header ">
                <h5>Liste Complète des clients</h5>
                <div class="list-btn">
                    <ul class="filter-list">

                        <li>
                            <a class="btn btn-primary" href="javascript:void(0);" data-bs-toggle="modal"
                                data-bs-target="#add_client"><i class="fa fa-plus-circle me-2" aria-hidden="true"></i>
                                Ajouter un utilisateur
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="row">
            <div class="col-sm-12">
                <div class="card-table">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table
                                class="table table-center table-hover @if ($clients->count() > 0) Datatable @endif">
                                <thead class="thead-light">
                                    <tr>

                                        <th>#</th>
                                        <th>Nom complet</th>
                                        <th>Téléphone</th>
                                        <th>Genre</th>
                                        <th>Adresse Email</th>
                                        <th>Enregistré le</th>
                                        <th Class="no-sort">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($clients as $client)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                {{ $client->fullname }}
                                            </td>
                                            <td>{{ $client->phone }}</td>
                                            <td>{{ $client->gender }}</td>
                                            <td>{{ $client->email }}</td>
                                            <td>{{ $client->created_at ? $client->created_at->translatedFormat('d F Y') : 'N/A' }}
                                            </td>
                                            <td class="d-flex align-items-center">
                                                <div class="dropdown dropdown-action">
                                                    <a href="#" class=" btn-action-icon " data-bs-toggle="dropdown"
                                                        aria-expanded="false"><i class="fas fa-ellipsis-v"></i></a>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <ul>
                                                            <li>
                                                                <button class="dropdown-item btn-sm view-client"
                                                                    data-id="{{ $client->id }}">
                                                                    <i class="bi bi-eye"></i> Voir
                                                                </button>
                                                            </li>
                                                            <li>
                                                                <button class="dropdown-item edit-client"
                                                                    data-id="{{ $client->id }}"
                                                                    data-fullname="{{ $client->fullname }}"
                                                                    data-gender="{{ $client->gender }}"
                                                                    data-phone="{{ $client->phone }}"
                                                                    data-email="{{ $client->email }}"
                                                                    data-adresse="{{ $client->adresse }}"><i
                                                                        class="far fa-edit me-2"></i>Modifier</button>
                                                            </li>
                                                            <li>
                                                                <button class="dropdown-item btn-danger delete-client"
                                                                    data-id="{{ $client->id }}"
                                                                    data-fullname="{{ $client->fullname }}">
                                                                    <i class="far fa-trash-alt me-2"></i>Supprimer
                                                                </button>
                                                            </li>


                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="7" class="text-center">Aucun utilisateur trouvé</td>
                                        </tr>
                                    @endforelse


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour afficher les détails du client -->
    <div class="modal custom-modal modal-lg fade" id="view_client" tabindex="-1" aria-labelledby="viewClientModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <div class="form-header modal-header-title text-start mb-0">
                        <h4 class="mb-0" id="viewClientModalLabel">Détails du Client</h4>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Nom et Prénoms -->
                        <div class="col-lg-6 col-md-12 mb-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="view_fullname" readonly>
                                <label for="view_fullname">Nom et Prénoms</label>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-lg-6 col-md-12 mb-3">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="view_email" readonly>
                                <label for="view_email">Email</label>
                            </div>
                        </div>

                        <!-- Numéro de téléphone -->
                        <div class="col-lg-6 col-md-12 mb-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="view_phone" readonly>
                                <label for="view_phone">Numéro de téléphone</label>
                            </div>
                        </div>

                        <!-- Adresse -->
                        <div class="col-lg-6 col-md-12 mb-3">
                            <div class="form-floating">
                                <textarea class="form-control" id="view_adresse" rows="3" readonly></textarea>
                                <label for="view_adresse">Adresse</label>
                            </div>
                        </div>

                        <!-- Genre -->
                        <div class="col-lg-6 col-md-12 mb-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="view_gender" readonly>
                                <label for="view_gender">Genre</label>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 mb-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="view_date" readonly>
                                <label for="view_date">Date d'enregistrement</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" data-bs-dismiss="modal" class="btn btn-outline-secondary me-2">Fermer</button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal custom-modal modal-lg fade" id="add_client" tabindex="-1" aria-labelledby="addClientModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <div class="form-header modal-header-title text-start mb-0">
                        <h4 class="mb-0">Ajouter un Client</h4>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addClientForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <!-- Nom et Prénoms -->
                            <div class="col-lg-6 col-md-12 mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="fullname" name="fullname"
                                        placeholder="Nom et Prénoms" required>
                                    <label for="fullname">Nom et Prénoms</label>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-lg-6 col-md-12 mb-3">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email"
                                        placeholder="Email" required>
                                    <label for="email">Email</label>
                                </div>
                            </div>

                            <!-- Numéro de téléphone -->
                            <div class="col-lg-6 col-md-12 mb-3">
                                <div class="form-floating">
                                    <input type="tel" class="form-control" name="phone" id="phoneInput" autocomplete="off"
                                        placeholder="0612345678" pattern="^0\d{9,}$"
                                        title="Le numéro doit commencer par 0 et contenir 10 chiffres sans espaces"
                                        onkeypress="return validatePhoneInput(event)" oninput="formatPhoneNumber(this)">

                                    <small class="text-danger">Numéro de téléphone doit être de 10 chiffres</small>
                                    <br>
                                    <label for="phone">Numéro de téléphone</label>
                                </div>
                            </div>

                            <!-- Adresse -->
                            <div class="col-lg-6 col-md-12 mb-3">
                                <div class="form-floating">
                                    <textarea class="form-control" id="adresse" name="adresse" placeholder="Adresse" rows="3"></textarea>
                                    <label for="adresse">Adresse</label>
                                </div>
                            </div>

                            <!-- Genre -->
                            <div class="col-lg-6 col-md-12 mb-3">
                                <div class="form-floating">
                                    <select class="form-select" id="gender" name="gender" required>
                                        <option value="" disabled selected>-- Sélectionner --</option>
                                        <option value="Homme">Homme</option>
                                        <option value="Femme">Femme</option>
                                    </select>
                                    <label for="gender">Genre</label>
                                </div>
                            </div>

                            <!-- Pressing ID caché -->
                            <input type="hidden" name="pressing_id" value="{{ auth()->user()->pressing_id }}">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" data-bs-dismiss="modal"
                            class="btn btn-outline-secondary me-2">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer le Client</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- /Add User -->

    <!-- Add User -->
    <div class="modal custom-modal modal-lg fade" id="edit_user" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <div class="form-header modal-header-title text-start mb-0">
                        <h4 class="mb-0">Modifier le Client</h4>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                    </button>
                </div>
                <form id="EditClientForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="client_id" id="edit-client-id">
                    <div class="modal-body">
                        <div class="row">
                            <!-- Nom et Prénoms -->
                            <div class="col-lg-6 col-md-12 mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="edit-client-fullname" name="fullname"
                                        placeholder="Nom et Prénoms" required>
                                    <label for="fullname">Nom et Prénoms</label>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-lg-6 col-md-12 mb-3">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="edit-client-email" name="email"
                                        placeholder="Email" required>
                                    <label for="email">Email</label>
                                </div>
                            </div>

                            <!-- Numéro de téléphone -->
                            <div class="col-lg-6 col-md-12 mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="edit-client-phone" name="phone"
                                        placeholder="Numéro de téléphone" required>
                                    <label for="phone">Numéro de téléphone</label>
                                </div>
                            </div>

                            <!-- Adresse -->
                            <div class="col-lg-6 col-md-12 mb-3">
                                <div class="form-floating">
                                    <textarea class="form-control" id="edit-client-adresse" name="adresse" placeholder="Adresse" rows="3"></textarea>
                                    <label for="adresse">Adresse</label>
                                </div>
                            </div>

                            <!-- Genre -->
                            <div class="col-lg-6 col-md-12 mb-3">
                                <div class="form-floating">
                                    <select class="form-select" id="edit-client-gender" name="gender" required>
                                        <option value="" disabled selected>-- Sélectionner --</option>
                                        <option value="Homme">Homme</option>
                                        <option value="Femme">Femme</option>
                                    </select>
                                    <label for="gender">Genre</label>
                                </div>
                            </div>

                            <!-- Pressing ID caché -->
                            <input type="hidden" name="pressing_id" value="{{ auth()->user()->pressing_id }}">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" data-bs-dismiss="modal"
                            class="btn btn-outline-secondary me-2">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer le Client</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Edit User -->



@endsection

@section('js')
    <script>
        $(document).ready(function() {
            // Enregistrement d'un nouveau client
            $('#addClientForm').on('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Enregistrement...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '{{ route('clients.store') }}',
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#add_client').modal('hide');
                        Swal.close();
                        Swal.fire({
                            icon: response.icon,
                            title: response.title,
                            text: response.message,
                        }).then(() => {
                            if (response.icon == 'success') {
                                location.reload();
                            }

                        });
                    }

                });
            });

            // Pré-remplissage du formulaire de modification
            $('.edit-client').on('click', function() {
                const clientId = $(this).data('id');
                const fullname = $(this).data('fullname');
                const gender = $(this).data('gender');
                const phone = $(this).data('phone');
                const email = $(this).data('email');
                const adresse = $(this).data('adresse');

                $('#edit-client-id').val(clientId);
                $('#edit-client-fullname').val(fullname);
                $('#edit-client-phone').val(phone);
                $('#edit-client-email').val(email);
                $('#edit-client-adresse').val(adresse);
                $('#edit-client-gender').val(gender);

                $('#edit_user').modal('show');
            });

            // Mise à jour d'un client
            $('#EditClientForm').on('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Mise à jour...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                const clientId = $('#edit-client-id').val();

                $.ajax({
                    url:  "{{ route('clients.update', '') }}/" + clientId,
                    method: 'PUT',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#edit_user').modal('hide');
                        Swal.close();
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès',
                            text: 'Client mis à jour avec succès',
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        let message = '';

                        if (errors) {
                            Object.values(errors).forEach(function(error) {
                                message += error.join('<br>');
                            });
                        } else {
                            message = 'Une erreur inattendue est survenue.';
                        }
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Une erreur est survenue lors de la mise à jour.',
                        });
                    }
                });
            });

            // Empêche la saisie de caractères non numériques (sauf backspace, delete, tab)
            function validatePhoneInput(event) {
                const key = event.key;
                const isNumber = /[0-9]/.test(key);
                const isAllowedKey = [
                    'Backspace', 'Delete', 'Tab', 'ArrowLeft',
                    'ArrowRight', 'Home', 'End'
                ].includes(key);

                // Autoriser seulement les chiffres et touches de contrôle
                if (!isNumber && !isAllowedKey) {
                    event.preventDefault();
                    return false;
                }

                return true;
            }

            // Formatage et validation en temps réel
            function formatPhoneNumber(input) {
                // Supprimer tous les caractères non numériques
                let phoneNumber = input.value.replace(/\D/g, '');

                // Vérifier si le numéro commence par 0
                if (phoneNumber.length > 0 && phoneNumber[0] !== '0') {
                    phoneNumber = '0' + phoneNumber;
                }

                // Limiter à 10 chiffres maximum
                if (phoneNumber.length > 10) {
                    phoneNumber = phoneNumber.substring(0, 10);
                }

                // Mettre à jour la valeur de l'input
                input.value = phoneNumber;

                // Validation visuelle
                validatePhoneInputStyle(input);
            }

            // Changement de style selon la validité
            function validatePhoneInputStyle(input) {
                const isValid = input.value.length === 10 && input.value.startsWith('0');

                if (input.value.length > 0) {
                    input.style.borderColor = isValid ? 'green' : 'red';
                } else {
                    input.style.borderColor = '';
                }
            }

        });

        // Suppression
        $(document).on('click', '.delete-client', function() {
            const clientId = $(this).data('id');
            const clientName = $(this).data('fullname');

            if (!clientId) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Aucun client sélectionné pour la suppression.',
                });
                return;
            }

            Swal.fire({
                title: 'Êtes-vous sûr ?',
                text: `Voulez-vous vraiment supprimer le client "${clientName}" ? Cette action est irréversible.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Suppression en cours...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: "{{ route('clients.destroy', '') }}/" + clientId,
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.close();
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès',
                                text: 'Client supprimé avec succès.',
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            let message = 'Une erreur inattendue est survenue.';

                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }

                            Swal.close();
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                html: message,
                            });
                        }
                    });
                }
            });
        });

        // Affichage des détails du client
        // Affichage des détails du client
        $(document).ready(function() {
            $('.view-client').on('click', function() {
                const clientId = $(this).data('id');

                // Affichage du loader SweetAlert
                Swal.fire({
                    title: 'Chargement...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Requête AJAX pour récupérer les informations du client
                $.ajax({
                    url: "{{ route('clients.show', '') }}/" + clientId,
                    method: 'GET',
                    success: function(response) {
                        Swal.close();

                        // Pré-remplir les champs du modal
                        $('#view_fullname').val(response.fullname);
                        $('#view_email').val(response.email);
                        $('#view_phone').val(response.phone);
                        $('#view_adresse').val(response.adresse);
                        $('#view_gender').val(response.gender);
                        $('#view_date').val(
                            response.created_at ?
                            new Date(response.created_at).toLocaleString('fr-FR', {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit',
                                second: '2-digit'
                            }) :
                            'N/A'
                        );


                        // Afficher le modal
                        $('#view_client').modal('show');
                    },
                    error: function() {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Impossible de récupérer les informations du client.',
                        });
                    }
                });

            });
        });
    </script>
@endsection
