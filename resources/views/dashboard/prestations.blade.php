@extends('dashboard.layout')

@section('page-title', 'Liste des prestations')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="content-page-header">
                <h5>Liste Complète des prestations</h5>
                <div class="list-btn">
                    <ul class="filter-list">
                        <li>
                            <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_prestation">
                                <i class="fa fa-plus-circle me-2"></i> Ajouter une prestation
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card-table">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-center table-hover Datatable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Nom</th>
                                        <th>Enregistré le</th>
                                        <th class="no-sort">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($prestations as $prestation)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $prestation->description }}</td>
                                            <td>{{ $prestation->created_at ? $prestation->created_at->translatedFormat('d F Y') : 'N/A' }}
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-primary me-2 edit-prestation"
                                                    data-id="{{ $prestation->id }}"
                                                    data-prestation="{{ $prestation->description }}">
                                                    <i class="far fa-edit me-2"></i>Modifier
                                                </button>
                                                <button class="btn btn-sm btn-danger me-2 delete-prestation"
                                                    data-id="{{ $prestation->id }}"
                                                    data-prestation="{{ $prestation->description }}">
                                                    <i class="far fa-trash-alt me-2"></i>Supprimer
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Aucune prestation trouvée</td>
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

    <!-- Modal Ajouter une prestation -->
    <div class="modal custom-modal fade" id="add_prestation" tabindex="-1" aria-labelledby="addprestationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addprestationModalLabel">Ajouter une prestation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addprestationForm">
                    @csrf
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="description" placeholder="Nom de la prestation"
                                required>
                            <label for="description">Nom de la prestation</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Modifier une prestation -->
    <div class="modal custom-modal fade" id="edit_prestation" tabindex="-1" aria-labelledby="editprestationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editprestationModalLabel">Modifier la prestation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editprestationForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="prestation_id" id="edit-prestation-id">
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="description" id="edit-prestation" required>
                            <label for="edit-prestation">Nom de la prestation</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script>
        $(document).ready(function() {
            // Ajouter une prestation
            $('#addprestationForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);
                var submitButton = form.find('button[type="submit"]');

                // Désactiver le bouton pendant la requête
                submitButton.prop('disabled', true);

                // Affichage du loader SweetAlert
                Swal.fire({
                    title: 'Enregistrement en cours',
                    html: 'Veuillez patienter...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('prestations.store') }}",
                    type: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        Swal.close();

                        Swal.fire({
                            title: 'Succès',
                            text: response.message || 'Prestation ajoutée avec succès',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            $('#add_prestation').modal('hide');
                            form[0].reset();
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.close();
                        submitButton.prop('disabled', false);

                        var errorMessage = 'Une erreur s\'est produite. Veuillez réessayer';

                        // Gestion des erreurs de validation
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            errorMessage = Object.values(xhr.responseJSON.errors).join('<br>');
                        }
                        // Gestion des autres erreurs avec message
                        else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            title: 'Erreur',
                            html: errorMessage,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    },
                    complete: function() {
                        submitButton.prop('disabled', false);
                    }
                });
            });

            // Modifier une prestation
            $(document).on('click', '.edit-prestation', function() {
                $('#edit-prestation-id').val($(this).data('id'));
                $('#edit-prestation').val($(this).data('prestation'));
                $('#edit_prestation').modal('show');
            });

            $('#editprestationForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);
                var prestationId = $('#edit-prestation-id').val();
                var submitButton = form.find('button[type="submit"]');

                // Désactiver le bouton pendant la requête
                submitButton.prop('disabled', true);

                // Afficher le loader
                Swal.fire({
                    title: 'Modification en cours',
                    html: 'Veuillez patienter...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('prestations.update', '') }}/" + prestationId,
                    type: 'PUT',
                    data: form.serialize(),
                    success: function(response) {
                        Swal.close();

                        if (response.success) {
                            Swal.fire({
                                title: 'Succès',
                                text: response.message,
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                $('#edit_prestation').modal('hide');
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Erreur',
                                text: response.message ||
                                    'Erreur lors de la modification',
                                icon: 'error'
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        submitButton.prop('disabled', false);

                        var errorMessage = 'Une erreur s\'est produite. Veuillez réessayer';

                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            errorMessage = Object.values(xhr.responseJSON.errors).join('<br>');
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 403) {
                            errorMessage = 'Action non autorisée';
                        }

                        Swal.fire({
                            title: 'Erreur',
                            html: errorMessage,
                            icon: 'error'
                        });
                    },
                    complete: function() {
                        submitButton.prop('disabled', false);
                    }
                });
            });

            // Supprimer une prestation
            $(document).on('click', '.delete-prestation', function() {
                var prestationId = $(this).data('id');
                var prestationName = $(this).data('prestation');

                Swal.fire({
                    title: 'Confirmer la suppression',
                    html: `Êtes-vous sûr de vouloir supprimer <b>${prestationName}</b> ? Cette action est irréversible.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler',
                    showLoaderOnConfirm: true,
                    allowOutsideClick: () => !Swal.isLoading(),
                    preConfirm: () => {
                        return $.ajax({
                            url: `{{ route('prestations.destroy', '') }}/${prestationId}`,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content')
                            }
                        }).then(response => {
                            return response;
                        }).catch(error => {
                            Swal.showValidationMessage(
                                `Erreur: ${error.responseJSON?.message || 'La suppression a échoué'}`
                            );
                        });
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Supprimé !',
                            text: result.value?.message || 'La prestation a été supprimée',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        Swal.fire(
                            'Annulé',
                            'La suppression a été annulée',
                            'info'
                        );
                    }
                });
            });
        });
    </script>
@endsection
