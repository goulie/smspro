@extends('client.layout')

@section('title', 'Mes achats SMS')

@section('content')
    <div class="content container-fluid">
        <h2 class="mb-4 text-center fw-bold">Mes achats de SMS</h2>
        <p class="text-center text-muted mb-5">Retrouvez tous vos achats et le statut de chaque transaction</p>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">

                                    <tr>
                                        <th>#</th>
                                        <th>Pack SMS</th>
                                        <th>Date d'achat</th>
                                        <th>Nombre de SMS</th>
                                        <th>Prix payé</th>
                                        <th>Statut</th>
                                        <th class="text-end">Actions</th>
                                    </tr>


                                </thead>
                                <tbody>
                                    {{-- 'sms_pack_id',
                                        'quantity',
                                        'purchased_at',
                                        'user_id' 'name',
        'sms_quantity',
        'price' --}}
                                    @forelse ($purchases as $purchase)
                                        <tr>
                                            <td>{{ $purchase->id }}</td>
                                            <td>{{ $purchase->smsPack->name }}</td>
                                            <td>{{ $purchase->purchased_at }}</td>
                                            <td>{{ $purchase->smsPack->sms_quantity }}</td>
                                            <td>{{ $purchase->smsPack->price }}</td>
                                            <td><span class="badge {{ $purchase->purchased_at ? 'bg-success' : 'bg-warning' }} ">{{ $purchase->purchased_at ? 'Payé' : 'En attente' }}</span></td>
                                            <td class="text-end">
                                                <a href="#" class="btn btn-sm btn-outline-info">Voir</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Aucun SMS acheté</td>
                                        </tr>
                                    @endforelse
                                    {{--  <tr>
                                        <td>2</td>
                                        <td>Pack 250 SMS</td>
                                        <td>05 Sep 2025</td>
                                        <td>250</td>
                                        <td>10 000 F</td>
                                        <td><span class="badge bg-warning">En attente</span></td>
                                        <td class="text-end">
                                            <a href="#" class="btn btn-sm btn-outline-info">Voir</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Pack 500 SMS</td>
                                        <td>10 Sep 2025</td>
                                        <td>500</td>
                                        <td>18 000 F</td>
                                        <td><span class="badge bg-success">Payé</span></td>
                                        <td class="text-end">
                                            <a href="#" class="btn btn-sm btn-outline-info">Voir</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>Pack 1000 SMS</td>
                                        <td>12 Sep 2025</td>
                                        <td>1000</td>
                                        <td>35 000 F</td>
                                        <td><span class="badge bg-danger">Échoué</span></td>
                                        <td class="text-end">
                                            <a href="#" class="btn btn-sm btn-outline-info">Voir</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>Pack 250 SMS</td>
                                        <td>15 Sep 2025</td>
                                        <td>250</td>
                                        <td>10 000 F</td>
                                        <td><span class="badge bg-success">Payé</span></td>
                                        <td class="text-end">
                                            <a href="#" class="btn btn-sm btn-outline-info">Voir</a>
                                        </td>
                                    </tr> --}}
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4 d-flex justify-content-end">
                            <nav>
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item disabled"><a class="page-link" href="#">Précédent</a></li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">Suivant</a></li>
                                </ul>
                            </nav>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
