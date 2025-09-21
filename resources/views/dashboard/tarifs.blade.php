@extends('dashboard.layout')

@section('page-title', 'Gestion des Tarifs')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="content-page-header">
                <h5>Liste Complète des Tarifs</h5>
                <div class="list-btn">
                    <ul class="filter-list">
                        <li>
                            <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tarifModal">
                                <i class="fa fa-plus-circle me-2"></i> Ajouter un Tarif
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
                            <table class="table table-center table-hover tarifsDatatable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#ID</th>
                                        <th>Article</th>
                                        <th>Prestation</th>
                                        <th>Prix Unitaire</th>
                                        <th>Unité</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($tarifs as $tarif)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $tarif->article->nom ?? null }}</td>
                                            <td>{{ $tarif->prestation->description ?? null }}</td>
                                            <td>{{ number_format($tarif->prix_unitaire, 2) }}</td>
                                            <td>{{ $tarif->unite }}</td>

                                            <td class="d-flex align-items-center">
                                                <button class="btn btn-sm btn-primary me-2 edit-tarif"
                                                    data-id="{{ $tarif->id }}" data-article="{{ $tarif->id_article }}"
                                                    data-prestation="{{ $tarif->id_prestation }}"
                                                    data-prix="{{ $tarif->prix_unitaire }}" data-unite="{{ $tarif->unite }}"
                                                    data-pressing="{{ $tarif->pressing_id }}">
                                                    <i class="far fa-edit me-1"></i>Modifier
                                                </button>
                                                <button class="btn btn-sm btn-danger delete-tarif"
                                                    data-id="{{ $tarif->id }}">
                                                    <i class="far fa-trash-alt me-1"></i>Supprimer
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Aucun tarif trouvé</td>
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

    <!-- Modal Ajouter un tarif -->
    <div class="modal custom-modal fade" id="tarifModal" tabindex="-1" aria-labelledby="tarifModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tarifModalLabel">Ajouter un Tarif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="tarifForm" action="{{ route('tarifs.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_article">Article</label>
                                    <select class="form-select" id="id_article" name="id_article" required>
                                        <option value="">Sélectionner un article</option>
                                        @foreach ($articles as $article)
                                            <option value="{{ $article->id }}">{{ $article->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_prestation">Prestation</label>
                                    <select class="form-select" id="id_prestation" name="id_prestation" required>
                                        <option value="">Sélectionner une prestation</option>
                                        @foreach ($prestations as $prestation)
                                            <option value="{{ $prestation->id }}">{{ $prestation->description }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="prix_unitaire">Prix Unitaire</label>
                                    <input type="number" step="0.01" class="form-control" id="prix_unitaire"
                                        name="prix_unitaire" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="unite">Unité</label>
                                    <select id="unite" name="unite" class="form-select" required>
                                        <option value="metre">Mètre</option>
                                        <option value="unite" selected>Unité</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Modifier un tarif -->
    <div class="modal custom-modal fade" id="editTarifModal" tabindex="-1" aria-labelledby="editTarifModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editTarifModalLabel">Modifier le Tarif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editTarifForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit-tarif-id" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit-id_article">Article</label>
                                    <select class="form-select" id="edit-id_article" name="id_article" required>
                                        @foreach ($articles as $article)
                                            <option value="{{ $article->id }}">{{ $article->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit-id_prestation">Prestation</label>
                                    <select class="form-select" id="edit-id_prestation" name="id_prestation" required>
                                        @foreach ($prestations as $prestation)
                                            <option value="{{ $prestation->id }}">{{ $prestation->description }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit-prix_unitaire">Prix Unitaire</label>
                                    <input type="number" step="0.01" class="form-control" id="edit-prix_unitaire"
                                        name="prix_unitaire" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit-unite">Unité</label>
                                    <select id="edit-unite" name="unite" class="form-select">
                                        <option value="">Choisir</option>
                                        <option value="metre">Mètre</option>
                                        <option value="unite">Unité</option>
                                    </select>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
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
            // Initialisation du DataTable
            $('.tarifsDatatable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
                }

            });

            $('#tarifForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const submitButton = form.find('button[type="submit"]');
                submitButton.prop('disabled', true);

                Swal.fire({
                    title: 'Enregistrement en cours',
                    html: 'Veuillez patienter...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => Swal.showLoading(),
                    willClose: () => submitButton.prop('disabled', false)
                });

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),
                    success: (response) => {
                        Swal.fire({
                            title: 'Succès',
                            text: response.message || 'Tarif ajouté avec succès',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            $('#tarifModal').modal('hide');
                            form[0].reset();
                            location.reload();
                        });
                    },
                    error: (xhr) => {
                        let errorMessage = 'Une erreur s\'est produite';
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            errorMessage = Object.values(xhr.responseJSON.errors).join('<br>');
                        } else if (xhr.responseJSON?.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            title: 'Erreur',
                            html: errorMessage,
                            icon: 'error'
                        });
                    }
                });
            });

            // Pré-remplir le formulaire de modification
            $(document).on('click', '.edit-tarif', function() {
                var tarifId = $(this).data('id');
                $('#edit-tarif-id').val(tarifId);
                $('#edit-id_article').val($(this).data('article'));
                $('#edit-id_prestation').val($(this).data('prestation'));
                $('#edit-prix_unitaire').val($(this).data('prix'));
                $('#edit-unite').val($(this).data('unite'));
                $('#editTarifModal').modal('show');
            });

            $('#editTarifForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const submitButton = form.find('button[type="submit"]');
                submitButton.prop('disabled', true);

                Swal.fire({
                    title: 'Mise à jour en cours',
                    html: 'Veuillez patienter...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => Swal.showLoading(),
                    willClose: () => submitButton.prop('disabled', false)
                });

                $.ajax({
                    url: "{{ route('tarifs.update', '') }}/" + $('#edit-tarif-id').val(),
                    type: 'PUT',
                    data: form.serialize(),
                    success: (response) => {
                        Swal.fire({
                            title: 'Succès',
                            text: response.message || 'Tarif modifié avec succès',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            $('#editTarifModal').modal('hide');
                            location.reload();
                        });
                    },
                    error: (xhr) => {
                        let errorMessage = 'Erreur lors de la modification';
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            errorMessage = Object.values(xhr.responseJSON.errors).join('<br>');
                        } else if (xhr.responseJSON?.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            title: 'Erreur',
                            html: errorMessage,
                            icon: 'error'
                        });
                    }
                });
            });

            // Supprimer un tarif
            $(document).on('click', '.delete-tarif', function() {
                const button = $(this);
                const tarifId = button.data('id');
                const tarifName = button.data('name') || 'ce tarif';
                const row = button.closest('tr'); // Stocke la référence à la ligne

                Swal.fire({
                    title: 'Confirmer la suppression',
                    html: `Voulez-vous vraiment supprimer <b>${tarifName}</b> ?<br>Cette action est irréversible.`,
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
                            url: "{{ route('tarifs.destroy', '') }}/" + tarifId,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            dataType: 'json'
                        }).catch(error => {
                            Swal.showValidationMessage(
                                error.responseJSON?.message ||
                                'Échec de la suppression'
                            );
                            return null; // Important pour éviter un rejet non capturé
                        });
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (result.value?.success) {
                            Swal.fire({
                                title: 'Supprimé !',
                                html: result.value.message ||
                                    `Le tarif ${tarifName} a été supprimé`,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false,
                                willClose: () => {
                                    row.fadeOut(300, () => row.remove());
                                }
                            });
                        } else {
                            Swal.fire({
                                title: 'Erreur',
                                text: result.value?.message || 'La suppression a échoué',
                                icon: 'error'
                            });
                        }
                    }
                });
            });
        });
    </script>
@endsection
