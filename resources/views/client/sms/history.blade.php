@extends('client.layout')

@section('title', 'Historique des SMS')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <h3 class="page-title">Historique des SMS</h3>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card mb-0">
                    <div class="card-header">
                        <h5 class="card-title">Liste des SMS envoyés ou programmés</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped Datatable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Objet</th>
                                        <th>Message</th>
                                        <th>Destinataire</th>
                                        <th>Contact</th>
                                        <th>Date d'envoi</th>
                                        <th>Statut</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($smsList as $sms)
                                        <tr>
                                            <td>{{ $sms->message->title }}</td>
                                            @php
                                               
                                                $body = Illuminate\Support\Str::limit($sms->body_sent, 20);
                                            @endphp
                                            <td>{{ $body }}</td>
                                            <td>{{ $sms->phone_number }}</td>
                                            <td>{{ $sms->contact->fullname ?? '-' }}</td>
                                            <td>{{ $sms->sent_at }}</td>
                                            <td><span
                                                    class="badge {{ $sms->status == 'sent' ? 'bg-success-light text-success' : 'bg-danger-light text-danger' }}">{{ $sms->status ?? '-' }}</span>
                                            </td>
                                            <td class="text-end">
                                                <a class="btn btn-primary text-white btn-view-sms" href="javascript:void(0);"
                                                            data-id="{{ $sms->id }}"
                                                            data-title="{{ $sms->message->title }}"
                                                            data-body="{{ $sms->body_sent }}"
                                                            data-phone="{{ $sms->phone_number }}"
                                                            data-contact="{{ $sms->contact->fullname ?? '-' }}"
                                                            data-date="{{ $sms->sent_at }}"
                                                            data-status="{{ $sms->status }}"><i
                                                                class="far fa-eye me-2"></i>Voir</a>

                                                {{-- <div class="dropdown dropdown-action">
                                                    <a href="#" class="action-icon dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <a class="dropdown-item btn-view-sms" href="javascript:void(0);"
                                                            data-id="{{ $sms->id }}"
                                                            data-title="{{ $sms->message->title }}"
                                                            data-body="{{ $sms->body_sent }}"
                                                            data-phone="{{ $sms->phone_number }}"
                                                            data-contact="{{ $sms->contact->fullname ?? '-' }}"
                                                            data-date="{{ $sms->sent_at }}"
                                                            data-status="{{ $sms->status }}"><i
                                                                class="far fa-eye me-2"></i>Voir</a>
                                                        {{-- <a class="dropdown-item" href="#"><i
                                                                class="far fa-trash-alt me-2"></i>Supprimer</a> --}
                                                    </div>
                                                </div> --}}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Aucun SMS trouvé</td>
                                        </tr>
                                    @endforelse

                                    {{-- <tr>
                                    <td>Absence élève</td>
                                    <td>Votre enfant a été absent aujourd'hui.</td>
                                    <td>Parents de l'élève 123</td>
                                    <td>19 Sep 2025 - 09:30</td>
                                    <td><span class="badge bg-warning-light text-warning">Programmé</span></td>
                                    <td class="text-end">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#"><i class="far fa-eye me-2"></i>Voir</a>
                                                <a class="dropdown-item" href="#"><i class="far fa-trash-alt me-2"></i>Supprimer</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Vœux de rentrée</td>
                                    <td>Bonne rentrée scolaire à tous les élèves et parents !</td>
                                    <td>Groupe Classe 6A</td>
                                    <td>01 Sep 2025 - 07:00</td>
                                    <td><span class="badge bg-success-light text-success">Envoyé</span></td>
                                    <td class="text-end">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#"><i class="far fa-eye me-2"></i>Voir</a>
                                                <a class="dropdown-item" href="#"><i class="far fa-trash-alt me-2"></i>Supprimer</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Rappel paiement</td>
                                    <td>Merci de régler le paiement de la scolarité avant le 30 Septembre.</td>
                                    <td>Parent Élève 456</td>
                                    <td>20 Sep 2025 - 10:00</td>
                                    <td><span class="badge bg-danger-light text-danger">Échoué</span></td>
                                    <td class="text-end">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#"><i class="far fa-eye me-2"></i>Voir</a>
                                                <a class="dropdown-item" href="#"><i class="far fa-trash-alt me-2"></i>Supprimer</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Annonce événement</td>
                                    <td>La kermesse aura lieu le 25 Septembre à 15h.</td>
                                    <td>Groupe Parents</td>
                                    <td>15 Sep 2025 - 12:00</td>
                                    <td><span class="badge bg-success-light text-success">Envoyé</span></td>
                                    <td class="text-end">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#"><i class="far fa-eye me-2"></i>Voir</a>
                                                <a class="dropdown-item" href="#"><i class="far fa-trash-alt me-2"></i>Supprimer</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr> --}}
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination simple -->
                        {{-- <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-end">
                                <li class="page-item disabled"><a class="page-link" href="#">Précédent</a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item"><a class="page-link" href="#">Suivant</a></li>
                            </ul>
                        </nav> --}}

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Détails SMS -->
    <div class="modal fade" id="smsDetailsModal" tabindex="-1" aria-labelledby="smsDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Détails du SMS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Objet :</strong> <span id="modalSmsTitle"></span></p>
                    <p><strong>Message :</strong></p>
                    <p id="modalSmsBody" class="border rounded p-2 bg-light"></p>
                    <p><strong>Destinataire :</strong> <span id="modalSmsPhone"></span></p>
                    <p><strong>Contact :</strong> <span id="modalSmsContact"></span></p>
                    <p><strong>Date d'envoi :</strong> <span id="modalSmsDate"></span></p>
                    <p><strong>Statut :</strong> <span id="modalSmsStatus" class="badge"></span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')

    <script>
        $(document).ready(function() {
            $('.btn-view-sms').on('click', function() {
                $('#modalSmsTitle').text($(this).data('title'));
                $('#modalSmsBody').text($(this).data('body'));
                $('#modalSmsPhone').text($(this).data('phone'));
                $('#modalSmsContact').text($(this).data('contact'));
                $('#modalSmsDate').text($(this).data('date'));

                let status = $(this).data('status');
                let badge = $('#modalSmsStatus');
                badge.text(status);

                if (status === 'sent') {
                    badge.removeClass().addClass('badge bg-success');
                } else {
                    badge.removeClass().addClass('badge bg-danger');
                }

                $('#smsDetailsModal').modal('show');
            });
        });
    </script>

@endsection
