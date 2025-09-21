@extends('client.layout')

@section('title', 'Nouveau SMS')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <h3 class="page-title">Envoyer un nouveau SMS</h3>
        </div>

        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-body">
                        <form id="sendSmsForm">

                            {{-- Choix du type de destinataire --}}
                            <div class="mb-3">
                                <label for="recipientType" class="form-label">Envoyer à</label>
                                <select class="form-select" id="recipientType">
                                    <option value="">-- Sélectionner --</option>
                                    <option value="contact">Contact spécifiques</option>
                                    <option value="group">Groupe de contacts</option>
                                    <option value="all">Tous les contacts</option>
                                </select>
                            </div>

                            {{-- Contacts --}}
                            <div class="mb-3" id="contactSelectDiv">
                                <label for="contacts" class="form-label">Contacts</label>
                                <select class="form-select select2" id="contacts" multiple>
                                    @forelse ($contacts as $contact)
                                        <option value="{{ $contact->id }}">{{ $contact->fullname }} -
                                            {{ $contact->phone_number }}</option>
                                    @empty
                                        <option disabled>Aucun contact disponible</option>
                                    @endforelse

                                </select>
                            </div>

                            {{-- Groupes --}}
                            <div class="mb-3" id="groupSelectDiv">
                                <label for="groups" class="form-label">Groupes</label>
                                <select class="form-select select2" id="groups" multiple>
                                    @forelse ($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>

                                    @empty
                                        <option disabled>Aucun groupe disponible</option>
                                    @endforelse

                                </select>
                            </div>

                            {{-- Objet du SMS --}}
                            <div class="mb-3">
                                <label for="smsSubject" class="form-label">Objet</label>
                                <input type="text" class="form-control" id="smsSubject"
                                    placeholder="Ex: Absence de l’élève">
                            </div>

                            {{-- Message --}}
                            <div class="mb-3">
                                <label for="smsMessage" class="form-label">Message <span class="text-muted">(utilisez {fullname} pour insérer le nom du contact)</span></label>
                                <textarea class="form-control" id="smsMessage" rows="5"
                                    placeholder="Ex: Bonjour, votre enfant a été absent le 12 septembre." maxlength="120"
                                    oninput="updateCharCount(this)"></textarea>
                                <div class="text-sm text-gray-600 mt-1">
                                    <span id="charCount">0</span>/150 caractères
                                </div>
                            </div>

                            {{-- Statut --}}
                            <div class="mb-3">
                                <label for="smsStatus" class="form-label">Statut</label>
                                <select class="form-select" id="smsStatus">
                                    <option value="send">Envoyer maintenant</option>
                                    <option value="pending">Envoyer plus tard</option>
                                </select>
                            </div>

                            {{-- Date et heure d'envoi --}}
                            <div class="mb-3" id="sendAtDiv">
                                <label for="sendAt" class="form-label">Programmer l'envoi</label>
                                <input type="datetime-local" class="form-control" id="sendAt">
                                <small class="form-text text-muted">Sélectionnez la date et l'heure d'envoi si vous
                                    choisissez "Envoyer plus tard".</small>
                            </div>

                            <button type="submit" class="btn btn-primary">Envoyer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#loader').hide();
            // Initialiser Select2
            $('.select2').select2({
                placeholder: "Sélectionner",
                allowClear: true
            });

            // Masquer les champs au départ
            $('#contactSelectDiv, #groupSelectDiv, #sendAtDiv').hide();

            // Gestion du type de destinataire
            $('#recipientType').on('change', function() {
                let type = $(this).val();

                if (type === 'contact') {
                    $('#contactSelectDiv').slideDown();
                    $('#groupSelectDiv').slideUp();
                    $('#groups').val(null).trigger('change'); // Reset Select2
                } else if (type === 'group') {
                    $('#groupSelectDiv').slideDown();
                    $('#contactSelectDiv').slideUp();
                    $('#contacts').val(null).trigger('change'); // Reset Select2
                } else {
                    $('#contactSelectDiv, #groupSelectDiv').slideUp();
                    $('#contacts, #groups').val(null).trigger('change');
                }
            });

            // Gestion du statut SMS
            $('#smsStatus').on('change', function() {
                let status = $(this).val();

                if (status === 'pending') {
                    $('#sendAtDiv').slideDown();
                } else {
                    $('#sendAtDiv').slideUp();
                    $('#sendAt').val('');
                }
            });

            // Envoi du formulaire via AJAX simulé
            $('#sendSmsForm').on('submit', function(e) {
                e.preventDefault();
                $('#loader').show();
                let recipientType = $('#recipientType').val();
                let recipients = [];

                // Déterminer les recipients selon le type
                if (recipientType === 'contact') {
                    recipients = $('#contacts').val();
                } else if (recipientType === 'group') {
                    recipients = $('#groups').val();
                } else if (recipientType === 'all') {
                    // Récupérer tous les IDs de contacts
                    recipients = {!! $contacts->pluck('id')->toJson() !!};
                }

                let subject = $('#smsSubject').val();
                let message = $('#smsMessage').val();
                let status = $('#smsStatus').val();
                let sendAt = $('#sendAt').val();

                // Validation
                if (!recipientType) {
                    $('#loader').hide();
                    Swal.fire('Erreur', 'Veuillez sélectionner un type de destinataire.', 'error');
                    return;
                }

                if (recipientType !== 'all' && (!recipients || recipients.length === 0)) {
                    $('#loader').hide();
                    Swal.fire('Erreur', 'Veuillez sélectionner au moins un destinataire.', 'error');
                    return;
                }

                if (subject.trim() === '' || message.trim() === '') {
                    $('#loader').hide();
                    Swal.fire('Erreur', 'Veuillez remplir le sujet et le message.', 'error');
                    return;
                }

                $.ajax({
                    url: "{{ route('sms.store') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        recipientType: recipientType,
                        recipients: recipients,
                        subject: subject,
                        message: message,
                        status: status,
                        sendAt: sendAt
                    },
                    success: function(response) {
                        $('#loader').hide();
                        Swal.fire(
                            'Succès !',
                            response.message ?? 'Le SMS a bien été traité.',
                            'success'
                        );

                        $('#sendSmsForm')[0].reset();
                        $('#contacts, #groups').val(null).trigger('change');
                        $('#contactSelectDiv, #groupSelectDiv, #sendAtDiv').hide();
                    },
                    error: function(xhr) {
                        $('#loader').hide();
                        Swal.fire(
                            'Erreur',
                            xhr.responseJSON?.message ??
                            'Une erreur est survenue lors de l\'envoi du SMS.',
                            'error'
                        );
                    }
                });
            });

        });

        function setMinDateTime() {
            const now = new Date();

            // Formater en YYYY-MM-DDTHH:MM pour datetime-local
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');

            const minDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;
            document.getElementById("sendAt").setAttribute("min", minDateTime);
        }

        // Appliquer au chargement
        setMinDateTime();

        // Fonction pour le compteur de caractères
        function updateCharCount(textarea) {
            const charCount = textarea.value.length;
            const counter = document.getElementById('charCount');

            if (counter) {
                counter.textContent = charCount;
                counter.className = 'text-sm ' + (
                    charCount > 115 ? 'text-red-500' :
                    charCount > 110 ? 'text-orange-500' : 'text-gray-600'
                );
            }
        }

        // Initialiser le compteur
        document.addEventListener('DOMContentLoaded', function() {
            const textarea = document.getElementById('smsMessage');
            if (textarea) {
                updateCharCount(textarea);
            }
            setMinDateTime();
        });
    </script>

@endsection
