@extends('dashboard.layout')

@section('page-title', 'Liste des Articles')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="content-page-header">
                <h5>Liste Complète des Articles</h5>
                <div class="list-btn">
                    <ul class="filter-list">
                        <li>
                            <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_article">
                                <i class="fa fa-plus-circle me-2"></i> Ajouter un article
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
                                    @forelse ($articles as $article)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $article->nom }}</td>
                                            <td>{{ $article->created_at ? $article->created_at->translatedFormat('d F Y') : 'N/A' }}
                                            </td>
                                            <td class="d-flex align-items-center">
                                                <button class="btn btn-sm btn-primary me-2 edit-article" data-id="{{ $article->id }}"
                                                    data-nom="{{ $article->nom }}">
                                                    <i class="far fa-edit me-2"></i>Modifier
                                                </button>
                                                <button class="btn btn-sm me-2 btn-danger delete-article"
                                                    data-id="{{ $article->id }}" data-nom="{{ $article->nom }}">
                                                    <i class="far fa-trash-alt me-2"></i>Supprimer
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Aucun article trouvé</td>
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

    <!-- Modal Ajouter un Article -->
    <div class="modal custom-modal fade" id="add_article" tabindex="-1" aria-labelledby="addArticleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addArticleModalLabel">Ajouter un Article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addArticleForm">
                    @csrf
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nom" placeholder="Nom de l'article"
                                required>
                            <label for="nom">Nom de l'article</label>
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

    <!-- Modal Modifier un Article -->
    <div class="modal custom-modal fade" id="edit_article" tabindex="-1" aria-labelledby="editArticleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editArticleModalLabel">Modifier l'Article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editArticleForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="article_id" id="edit-article-id">
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nom" id="edit-article-nom" required>
                            <label for="edit-article-nom">Nom de l'article</label>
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
            // Ajouter un article
            $('#addArticleForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);
                var submitButton = form.find('button[type="submit"]');

                // Désactiver le bouton pendant la requête
                submitButton.prop('disabled', true);

                // Afficher le loader SweetAlert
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
                    url: '{{ route('articles.store') }}',
                    type: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        Swal.close(); // Fermer le loader

                        Swal.fire({
                            title: response.title,
                            text: response.message,
                            icon: response.icone,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            $('#add_article').modal('hide');
                            form[0].reset();
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.close(); // Fermer le loader

                        var errorMessage = 'Une erreur s\'est produite. Veuillez réessayer';

                        // Si la réponse contient des erreurs de validation
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            errorMessage = '';
                            // Concaténer tous les messages d'erreur
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += value[0] + '\n';
                            });
                        }
                        // Si autre erreur avec message
                        else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            title: 'Erreur',
                            text: errorMessage,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    },
                    complete: function() {
                        // Réactiver le bouton après la requête
                        submitButton.prop('disabled', false);
                    }
                });
            });

            // Modifier un article
            $(document).on('click', '.edit-article', function() {
                var articleId = $(this).data('id');
                var articleNom = $(this).data('nom');
                $('#edit-article-id').val(articleId);
                $('#edit-article-nom').val(articleNom);
                $('#edit_article').modal('show');
            });

            $('#editArticleForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);
                var articleId = $('#edit-article-id').val();
                var submitButton = form.find('button[type="submit"]');

                // Désactiver le bouton pendant la requête
                submitButton.prop('disabled', true);
                // Afficher le loader SweetAlert
                let timerInterval;
                Swal.fire({
                    title: 'Traitement en cours',
                    html: 'Veuillez patienter...',
                    timerProgressBar: true,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                    willClose: () => {
                        clearInterval(timerInterval);
                    }
                });

                // Effectuer la requête AJAX pour mettre à jour l'article
                $.ajax({
                    url: "{{ route('articles.update', '') }}/" + articleId,
                    type: 'PUT',
                    data: form.serialize(),
                    success: function(response) {
                        Swal.fire({
                            title: response.title,
                            text: response.message,
                            icon: response.icone,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            $('#edit_article').modal('hide');
                            form[0].reset();
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        var errorMessage = 'Une erreur s\'est produite. Veuillez réessayer';

                        // Si on reçoit une réponse JSON avec un message d'erreur
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 403) {
                            errorMessage = 'Action non autorisée';
                        }

                        Swal.fire({
                            title: 'Erreur',
                            text: errorMessage,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    },
                    complete: function() {
                        // Réactiver le bouton après la requête
                        submitButton.prop('disabled', false);
                    }
                });
            });

            // Supprimer un article
            $(document).on('click', '.delete-article', function() {
                var articleId = $(this).data('id');
                var articleNom = $(this).data('nom');

                Swal.fire({
                    title: 'Êtes-vous sûr ?',
                    text: `Voulez-vous vraiment supprimer l'article "${articleNom}" ? Cette action est irréversible.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Oui, supprimer !',
                    cancelButtonText: 'Annuler',
                    showLoaderOnConfirm: true,
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ route('articles.destroy', '') }}/${articleId}`,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: 'Supprimé !',
                                    text: response.message ||
                                        `L'article "${articleNom}" a été supprimé avec succès.`,
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                let errorMessage =
                                    'Une erreur s\'est produite lors de la suppression';

                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                } else if (xhr.status === 404) {
                                    errorMessage = 'Article introuvable';
                                } else if (xhr.status === 403) {
                                    errorMessage = 'Action non autorisée';
                                }

                                Swal.fire({
                                    title: 'Erreur',
                                    text: errorMessage,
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
