@extends('client.layout')

@section('title', 'Contacts')

@section('content')
    <div class="content container-fluid">
        <div class="row">
            <!-- Formulaire -->
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Ajouter un nouveau contact</h5>
                    </div>
                    <div class="card-body">
                        <form id="addContactForm">
                            @csrf
                            <div class="mb-3">
                                <label for="contactName" class="form-label">Nom complet</label>
                                <input name="fullname" type="text" class="form-control" id="contactName"
                                    placeholder="Ex: Jean Dupont" required>
                            </div>
                            <div class="mb-3">
                                <label for="contactPhone" class="form-label">Numéro de téléphone</label>
                                <input type="tel" class="form-control" id="contactPhone" placeholder="Ex: 0701234567"
                                    name="phone" pattern="0[0-9]{9}"
                                    title="Numéro doit commencer par 0 et avoir 10 chiffres" maxlength="10"
                                    oninput="this.value = this.value.replace(/\D/g, '')" required>
                                <div class="form-text">10 chiffres, commençant par 0 (ex: 0701234567)</div>
                            </div>
                            <div class="mb-3">
                                <label for="contactGroup" class="form-label">Groupe</label>
                                <select class="form-select" id="contactGroup" name="groupe_id">
                                    <option selected disabled>Choisissez un groupe</option>
                                    @forelse ($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @empty
                                        <option disabled>Aucun groupe disponible</option>
                                    @endforelse
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Ajouter le contact</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Liste des contacts -->
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Liste des contacts</h5>
                        <a href="{{ route('contacts.all') }}" class="btn btn-sm btn-outline-primary">Voir tous</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover Datatable">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Téléphone</th>
                                        <th>Groupe</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($contacts as $contact)
                                        <tr>
                                            <td>{{ $contact->fullname }}</td>
                                            <td>{{ $contact->phone_number }}</td>
                                            <td>{{ $contact->groupe->name ?? '-' }}</td>
                                            <td class="text-end">
                                                {{-- <button class="btn btn-sm btn-outline-info">Voir</button> --}}
                                                <button class="btn btn-sm btn-outline-warning"
                                                    onclick="editContact({{ $contact->id }}, '{{ $contact->fullname }}', '{{ $contact->phone_number }}', '{{ $contact->groupe_id }}')">Modifier</button>
                                                <button class="btn btn-sm btn-outline-danger"
                                                    onclick="deleteContact({{ $contact->id }})">Supprimer</button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Aucun contact trouvé</td>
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

    <!-- Modal Modification Contact -->
    <div class="modal fade" id="editContactModal" tabindex="-1" aria-labelledby="editContactModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="updateContactForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="contactId" name="id">

                    <div class="modal-header">
                        <h5 class="modal-title" id="editContactModalLabel">Modifier un contact</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editContactName" class="form-label">Nom complet</label>
                            <input type="text" class="form-control" id="editContactName" name="fullname" required>
                        </div>
                        <div class="mb-3">
                            <label for="editContactPhone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="editContactPhone" placeholder="Ex: 0701234567"
                                name="phone" pattern="0[0-9]{9}" title="Numéro doit commencer par 0 et avoir 10 chiffres"
                                maxlength="10" oninput="this.value = this.value.replace(/\D/g, '')" required>
                            <div class="form-text">10 chiffres, commençant par 0 (ex: 0701234567)</div>
                            {{-- <input type="text" class="form-control" id="editContactPhone" name="phone" required> --}}
                        </div>
                        <div class="mb-3">
                            <label for="editContactGroup" class="form-label">Groupe</label>
                            <select class="form-select" id="editContactGroup" name="groupe_id">
                                <option disabled>Choisissez un groupe</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#loader').hide();
            $('#contactPhone').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');

                if (value.length > 10) {
                    value = value.substring(0, 10);
                }

                $(this).val(value);

                const isValid = value.length === 10 && value.startsWith('0');

                if (value.length > 0) {
                    $(this).removeClass('is-valid is-invalid')
                        .addClass(isValid ? 'is-valid' : 'is-invalid');
                } else {
                    $(this).removeClass('is-valid is-invalid');
                }
            });

            $('#addContactForm').on('submit', function(e) {
                e.preventDefault();
                $('#loader').show();
                const phoneValue = $('#contactPhone').val().replace(/\D/g, '');

                if (phoneValue.length !== 10 || !phoneValue.startsWith('0')) {
                    e.preventDefault();
                    $('#contactPhone').addClass('is-invalid').focus();
                }



                let newPhone = $('#contactPhone').val().trim();
                let exists = false;
                $('#loader').hide();
                // Vérifie si le téléphone existe déjà dans le tableau affiché
                $('table tbody tr').each(function() {
                    let phone = $(this).find('td:nth-child(2)').text().trim();
                    if (phone === newPhone) {
                        exists = true;
                    }
                });

                if (exists) {
                    $('#loader').hide();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Doublon détecté',
                        text: 'Ce numéro est déjà dans vos contacts.'
                    });
                    return; // bloque l’envoi
                }

                // sinon on continue avec l’AJAX


                $.ajax({
                    url: "{{ route('contacts.store') }}", // ✅ correction
                    method: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        document.getElementById("loader").classList.add("d-none");
                        if (response.success) {
                            $('#loader').hide();
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload(); // ✅ recharge la liste
                            });
                        }
                    },
                    error: function(xhr) {
                        document.getElementById("loader").classList.add("d-none");
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            let errorMessages = '';
                            $.each(errors, function(key, value) {
                                errorMessages += '- ' + value[0] + '<br>';
                            });
                            $('#loader').hide();
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur de validation',
                                html: errorMessages
                            });
                        } else {
                            $('#loader').hide();
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur serveur',
                                text: 'Une erreur est survenue, veuillez réessayer.'
                            });
                        }
                    }
                });
            });
        });

        function deleteContact(id) {
            
            Swal.fire({
                title: "Êtes-vous sûr ?",
                text: "Ce contact sera supprimé définitivement.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Oui, supprimer",
                cancelButtonText: "Annuler"
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#loader').show();
                    $.ajax({
                        url: "/pro/contacts/destroy/" + id,
                        method: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            $('#loader').hide();
                            Swal.fire("Supprimé !", response.message, "success")
                                .then(() => location.reload());
                        },
                        error: function() {
                            $('#loader').hide();
                            Swal.fire("Erreur", "Impossible de supprimer le contact.", "error");
                        }
                    });
                }
            });
        }

        function editContact(id, fullname, phone, groupe_id) {
            $('#contactId').val(id);
            $('#editContactName').val(fullname);
            $('#editContactPhone').val(phone);
            $('#editContactGroup').val(groupe_id);
            $('#editContactModal').modal('show');
        }

        $('#updateContactForm').on('submit', function(e) {
            e.preventDefault();
            $('#loader').show();
            let contactId = $('#contactId').val();

            $.ajax({
                url: "/pro/contacts/update/" + contactId,
                method: "PUT", // car on utilise _method=PUT
                data: $(this).serialize(),
                success: function(response) {
                    console.log(response.message);
                    $('#loader').hide();
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: response.message,
                    }).then(() => {
                        $('#editContactModal').modal('hide');
                        location.reload();
                    });
                },
                error: function(xhr) {
                    $('#loader').hide();
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    $.each(errors, function(key, value) {
                        errorMessages += '- ' + value[0] + '<br>';
                    });
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        html: errorMessages
                    });
                }
            });
        });
    </script>
@endsection
