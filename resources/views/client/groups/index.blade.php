@extends('client.layout')

@section('title', 'Groupes')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Liste des groupes</h3>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGroupModal">
                        <i class="bi bi-plus-circle"></i> Ajouter un groupe
                    </button>
                </div>
            </div>
        </div>

        {{-- Liste des groupes --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped Datatable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Nom du groupe</th>
                                        <th>Description</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="groupTable">
                                    @forelse ($groups as $group)
                                        <tr id="groupe-{{ $group->id }}">
                                            <td>{{ $group->name }}</td>
                                            <td>{{ $group->description }}</td>
                                            <td class="text-end">
                                                <div class="dropdown dropdown-action">
                                                    <a href="#" class="action-icon dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <a class="dropdown-item edit-group" href="#"
                                                            data-id="{{ $group->id }}" data-name="{{ $group->name }}"
                                                            data-description="{{ $group->description }}">
                                                            <i class="far fa-edit me-2"></i>Modifier
                                                        </a>
                                                        <a class="dropdown-item delete-group" href="javascript:void(0);"
                                                            data-id="{{ $group->id }}">
                                                            <i class="far fa-trash-alt me-2"></i>Supprimer
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">Aucun groupe trouvé</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal création --}}
        <div class="modal fade" id="addGroupModal" tabindex="-1">
            <div class="modal-dialog">
                <form id="addGroupForm" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Ajouter un groupe</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="name" class="form-control mb-2" placeholder="Nom du groupe" required>
                        <textarea name="description" class="form-control" placeholder="Description"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-success">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal édition --}}
        <div class="modal fade" id="editGroupModal" tabindex="-1">
            <div class="modal-dialog">
                <form id="editGroupForm" class="modal-content">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="editGroupId">
                    <div class="modal-header">
                        <h5 class="modal-title">Modifier le groupe</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="name" id="editGroupName" class="form-control mb-2" required>
                        <textarea name="description" id="editGroupDescription" class="form-control"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary">Modifier</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function() {
            // CREATE
            $('#addGroupForm').submit(function(e) {
                e.preventDefault();
                $.post("{{ route('groupes.store') }}", $(this).serialize())
                    .done(function(res) {
                        $('#groupTable').prepend(`
                <tr id="groupe-${res.group.id}">
                    <td>${res.group.name}</td>
                    <td>${res.group.description ?? ''}</td>
                    <td class="text-end">
                        <div class="dropdown dropdown-action">
                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-h"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item edit-group" href="#"
                                    data-id="${res.group.id}" 
                                    data-name="${res.group.name}" 
                                    data-description="${res.group.description ?? ''}">
                                    <i class="far fa-edit me-2"></i>Modifier
                                </a>
                                <a class="dropdown-item delete-group" href="javascript:void(0);" data-id="${res.group.id}">
                                    <i class="far fa-trash-alt me-2"></i>Supprimer
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
            `);
                        $('#addGroupModal').modal('hide');
                        $('#addGroupForm')[0].reset();
                        Swal.fire("Succès", res.message, "success").then(() => {
                            window.location.reload();
                        });;
                    }).fail(function(xhr) {
                        Swal.fire("Erreur", xhr.responseJSON.message, "error");
                    });
            });

            // OPEN EDIT
            $(document).on('click', '.edit-group', function() {
                $('#editGroupId').val($(this).data('id'));
                $('#editGroupName').val($(this).data('name'));
                $('#editGroupDescription').val($(this).data('description'));
                $('#editGroupModal').modal('show');
            });

            // UPDATE
            $('#editGroupForm').submit(function(e) {
                e.preventDefault();
                let id = $('#editGroupId').val();
                $.ajax({
                    url: "/pro/groupes/" + id,
                    type: "PUT",
                    data: $(this).serialize(),
                    success: function(res) {
                        $(`#groupe-${id} td:nth-child(1)`).text(res.group.name);
                        $(`#groupe-${id} td:nth-child(2)`).text(res.group.description ?? '');
                        $('#editGroupModal').modal('hide');
                        Swal.fire("Succès", res.message, "success").then(() => {
                            window.location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire("Erreur", xhr.responseJSON.message, "error");
                    }
                });
            });

            // DELETE
            $(document).on('click', '.delete-group', function() {
                let id = $(this).data('id');
                Swal.fire({
                    title: "Supprimer ?",
                    text: "Ce groupe sera définitivement supprimé",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Oui, supprimer",
                    cancelButtonText: "Annuler"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "/pro/groupes/" + id,
                            type: "DELETE",
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(res) {
                                $(`#groupe-${id}`).remove();
                                Swal.fire(res.type, res.message, res.type) .then(() => {
                                    window.location.reload();
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
