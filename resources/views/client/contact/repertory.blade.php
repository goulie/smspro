@extends('client.layout')

@section('title', 'Contacts')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Liste des contacts</h3>
                </div>
                <div class="col-auto">
                    <a href="#" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Ajouter un contact
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card mb-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped Datatable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Nom et Prénom</th>
                                        <th>Téléphone</th>
                                        <th>Groupe</th>
                                        {{-- <th class="text-end">Actions</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($contacts as $contact)
                                        <tr id="contact-{{ $contact->id }}">
                                            <td>{{ $contact->fullname }}</td>
                                            <td>{{ $contact->phone_number }}</td>
                                            <td>{{ $contact->groupe->name ?? '-' }}</td>
                                            {{-- <td class="text-end">
                                                <div class="dropdown dropdown-action">
                                                    <a href="#" class="action-icon dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <a class="dropdown-item edit-contact" href="#">
                                                            <i class="far fa-edit me-2"></i>Modifier
                                                        </a>
                                                        <a class="dropdown-item delete-contact" href="javascript:void(0);"
                                                            data-id="1">
                                                            <i class="far fa-trash-alt me-2"></i>Supprimer
                                                        </a>
                                                    </div>
                                                </div>
                                            </td> --}}
                                        </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Aucun autre contact trouvé</td>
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

    {{-- Script AJAX pour supprimer un contact --}}
    @section('scripts')
        <script>
            $(document).on('click', '.delete-contact', function() {
                let contactId = $(this).data('id');
                Swal.fire({
                    title: 'Êtes-vous sûr ?',
                    text: "Le contact sera supprimé définitivement !",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Oui, supprimer !',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#contact-' + contactId).remove();
                        Swal.fire('Supprimé !', 'Le contact a été supprimé.', 'success');
                    }
                })
            });
        </script>
    @endsection

@endsection
