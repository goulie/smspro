@extends('dashboard.layout')

@section('page-title', 'Gestion des pénalités')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="content-page-header">
                <h5>Liste Complète des pénalités</h5>
                <div class="list-btn">
                    <ul class="filter-list">
                        <li>
                            <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_penalite">
                                <i class="fa fa-plus-circle me-2"></i> Ajouter une pénalité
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
                            <table class="table table-center table-hover {{ $penalites->count() > 0 ? 'Datatable' : null }}">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Type</th>
                                        <th>Unité</th>
                                        <th>Valeur</th>
                                        <th>Date création</th>
                                        <th class="no-sort">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($penalites as $penalite)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $penalite->type }}</td>
                                            <td>{{ $penalite->unite }}</td>
                                            <td>
                                                @if ($penalite->unite === 'pourcentage')
                                                    {{ $penalite->valeur }}%
                                                @else
                                                    {{ number_format($penalite->valeur, 2) }} FCfa
                                                @endif
                                            </td>
                                            <td>{{ $penalite->created_at?->translatedFormat('d F Y') ?? 'N/A' }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-primary me-2 edit-penalite"
                                                    data-id="{{ $penalite->id }}" data-type="{{ $penalite->type }}"
                                                    data-unite="{{ $penalite->unite }}"
                                                    data-valeur="{{ $penalite->valeur }}">
                                                    <i class="far fa-edit me-2"></i>Modifier
                                                </button>
                                                <button class="btn btn-sm btn-danger delete-penalite"
                                                    data-id="{{ $penalite->id }}"
                                                    data-libelle="{{ $penalite->type }}">
                                                    <i class="far fa-trash-alt me-2"></i>Supprimer
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Aucune pénalité trouvée</td>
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

    <!-- Modal Ajouter une pénalité -->
    <div class="modal custom-modal fade" id="add_penalite" tabindex="-1" aria-labelledby="addpenaliteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addpenaliteModalLabel">Ajouter une pénalité</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addpenaliteForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="type" required>
                                @foreach (App\Models\RegleRetraitTarif::getTypes() as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Unité </label>
                            <select class="form-select" name="unite" required>
                                @foreach (App\Models\RegleRetraitTarif::getUnites() as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Valeur</label>
                            <input type="number" step="0.01" class="form-control" name="valeur" required>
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

    <!-- Modal Modifier une pénalité -->
    <div class="modal custom-modal fade" id="edit_penalite" tabindex="-1" aria-labelledby="editpenaliteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editpenaliteModalLabel">Modifier la pénalité</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editpenaliteForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="penalite_id" id="edit-penalite-id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="type" id="edit-type" required>
                                @foreach (App\Models\RegleRetraitTarif::getTypes() as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Unité</label>
                            <select class="form-select" name="unite" id="edit-unite" required>
                                @foreach (App\Models\RegleRetraitTarif::getUnites() as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Valeur</label>
                            <input type="number" step="0.01" class="form-control" name="valeur" id="edit-valeur"
                                required>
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
            // Gestion de l'édition - pré-remplir le modal
            $(document).on('click', '.edit-penalite', function() {
                $('#edit-penalite-id').val($(this).data('id'));
                $('#edit-type').val($(this).data('type'));
                $('#edit-unite').val($(this).data('unite'));
                $('#edit-valeur').val($(this).data('valeur'));
                $('#edit_penalite').modal('show');
            });

            // Les autres fonctions AJAX restent identiques à votre version originale
            // Ajouter une pénalité
            $('#addpenaliteForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);
                var submitButton = form.find('button[type="submit"]');

                submitButton.prop('disabled', true);

                Swal.fire({
                    title: 'Enregistrement en cours',
                    html: 'Veuillez patienter...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('penalites.store') }}",
                    type: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        Swal.fire({
                            title: 'Succès',
                            text: 'Pénalité ajoutée avec succès',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            $('#add_penalite').modal('hide');
                            form[0].reset();
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = xhr.responseJSON?.message ||
                            'Erreur lors de l\'ajout';
                        if (xhr.status === 422) {
                            errorMessage = Object.values(xhr.responseJSON.errors).join('<br>');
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

            // Modifier une pénalité
            $('#editpenaliteForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);
                var penaliteId = $('#edit-penalite-id').val();
                var submitButton = form.find('button[type="submit"]');

                submitButton.prop('disabled', true);

                Swal.fire({
                    title: 'Mise à jour en cours',
                    html: 'Veuillez patienter...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('penalites.update', '') }}/" + penaliteId,
                    type: 'PUT',
                    data: form.serialize(),
                    success: function(response) {
                        Swal.fire({
                            title: 'Succès',
                            text: 'Pénalité modifiée avec succès',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            $('#edit_penalite').modal('hide');
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = xhr.responseJSON?.message ||
                            'Erreur lors de la modification';
                        if (xhr.status === 422) {
                            errorMessage = Object.values(xhr.responseJSON.errors).join('<br>');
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

            // Supprimer une pénalité
            $(document).on('click', '.delete-penalite', function() {
                var penaliteId = $(this).data('id');
                var penaliteLibelle = $(this).data('libelle');

                Swal.fire({
                    title: 'Confirmer la suppression',
                    html: `Êtes-vous sûr de vouloir supprimer la pénalité <b>${penaliteLibelle}</b> ?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Supprimer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('penalites.destroy', '') }}/" + penaliteId,
                            type: 'DELETE',
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: 'Supprimé',
                                    text: 'La pénalité a été supprimée',
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    title: 'Erreur',
                                    text: xhr.responseJSON?.message ||
                                        'Erreur lors de la suppression',
                                    icon: 'error'
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
