@extends('client.layout')

@section('title', 'Tableau de bord')

@section('content')
    <div class="content container-fluid">
        <div class="page-content container-fluid">
            <div class="row fade-in">

                <!-- Total SMS envoyés -->
                <div class="col-sm-4">
                    <div class="card-mat bg-blue">
                        <div class="icon"><i class="bi bi-send-fill"></i></div>
                        <h3>{{ $count_messages_sent }}</h3>
                        <p>SMS envoyés</p>
                    </div>
                </div>

                <!-- SMS reçus -->
                <div class="col-sm-4">
                <div class="card-mat bg-green">
                    <div class="icon"><i class="bi bi-person-lines-fill"></i></div>
                    <h3>{{ $contacts }}</h3>
                    <p>Contacts enregistrés</p>
                </div>
            </div>

                <!-- SMS en attente -->
                <div class="col-sm-4">
                    <div class="card-mat bg-orange">
                        <div class="icon"><i class="bi bi-hourglass-split"></i></div>
                        <h3>{{ $count_messages_pending }}</h3>
                        <p>SMS en attente</p>
                    </div>
                </div>

                <!-- Parents contactés -->
                <div class="col-sm-4">
                    <div class="card-mat bg-purple">
                        <div class="icon"><i class="bi bi-people-fill"></i></div>
                        <h3>{{ $contacted_user }}</h3>
                        <p>Personnes contactés</p>
                    </div>
                </div>

                <!-- Crédits SMS restants -->
                <div class="col-sm-4">
                    <div class="card-mat bg-teal">
                        <div class="icon"><i class="bi bi-credit-card-2-front-fill"></i></div>
                        <h3>{{ $sms_balance }}</h3>
                        <p>Crédits SMS restants</p>
                    </div>
                </div>

                <!-- Taux de réussite -->
                {{-- <div class="col-sm-3">
                <div class="card-mat bg-red">
                    <div class="icon"><i class="bi bi-check-circle-fill"></i></div>
                    <h3>95%</h3>
                    <p>Taux de succès</p>
                </div>
            </div> --}}

                <!-- SMS échoués -->
                <div class="col-sm-4">
                <div class="card-mat bg-info">
                    <div class="icon"><i class="bi bi-bookmarks-fill"></i></div>
                    <h3>{{ $groups }}</h3>
                    <p>Groupes</p>
                </div>
            </div>

                <!-- Campagnes en cours -->
                {{--  <div class="col-sm-3">
                <div class="card-mat bg-grey">
                    <div class="icon"><i class="bi bi-calendar-event-fill"></i></div>
                    <h3>5</h3>
                    <p>Campagnes actives</p>
                </div>
            </div> --}}

            </div>

            <!-- Tableau des dernières campagnes -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card mb-0">
                        <div class="card-header">
                            <div class="row align-center">
                                <div class="col">
                                    <h5 class="card-title">Dernières campagnes SMS</h5>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="btn-right btn btn-sm btn-outline-primary">
                                        Voir tout
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover Datatable">
                                    <thead>
                                        <tr>
                                            <th>Campagne</th>
                                            <th>Date création</th>
                                            <th>Nombre de SMS</th>
                                            <th>Statut</th>
                                            <th>Date d'envoi</th>
                                            {{-- <th class="text-end">Actions</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($all_messages as $message)
                                            
                                            <tr>
                                                <td>{{ $message->title }}</td>
                                                <td>{{ $message->created_at }}</td>
                                                <td>{{ App\Models\ContactMessage::where('message_id', $message->id)->count() }}</td>
                                                <td><span
                                                        class="badge {{ $message->status == 'sent' ? 'bg-success-light text-success' : 'bg-danger-light text-danger' }}">{{ $message->status ?? 'Non défini' }}</span>
                                                </td>
                                                <td> {{ App\Models\ContactMessage::where('message_id', $message->id)->first()->sent_at ?? '-' }}</td>
                                                {{-- <td class="text-end">
                                                    <a href="#" class="btn btn-sm btn-outline-info">Voir</a>
                                                </td> --}}
                                                
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Aucune campagne SMS trouvée</td>
                                            </tr>
                                        @endforelse


                                        {{-- 
                                        <tr>
                                            <td>Absences élèves</td>
                                            <td>05 Sep 2025</td>
                                            <td>180</td>
                                            <td><span class="badge bg-warning">En attente</span></td>
                                            <td class="text-end">
                                                <a href="#" class="btn btn-sm btn-outline-info">Voir</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Résultats du trimestre</td>
                                            <td>15 Sep 2025</td>
                                            <td>320</td>
                                            <td><span class="badge bg-success">Envoyée</span></td>
                                            <td class="text-end">
                                                <a href="#" class="btn btn-sm btn-outline-info">Voir</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Rappel réunion parents</td>
                                            <td>10 Sep 2025</td>
                                            <td>120</td>
                                            <td><span class="badge bg-danger">Échouée</span></td>
                                            <td class="text-end">
                                                <a href="#" class="btn btn-sm btn-outline-info">Voir</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Campagne spéciale</td>
                                            <td>12 Sep 2025</td>
                                            <td>150</td>
                                            <td><span class="badge bg-warning">En attente</span></td>
                                            <td class="text-end">
                                                <a href="#" class="btn btn-sm btn-outline-info">Voir</a>
                                            </td>
                                        </tr> --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
