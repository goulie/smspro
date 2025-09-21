@extends('client.layout')

@section('title', 'Catalogue SMS')

@section('content')
<div class="content container-fluid">
    <h2 class="mb-4 text-center fw-bold">Catalogue de SMS</h2>
    <p class="text-center text-muted mb-5">Choisissez un pack SMS et payez facilement pour créditer votre compte</p>

    <div class="row g-4">

        <!-- Pack 100 SMS -->
        <div class="col-md-3">
            <div class="card shadow-lg border-0 rounded-4 text-center h-100" style="transition: transform 0.3s;">
                <div class="card-body">
                    <div class="icon mb-3" style="font-size: 2.5rem; color: #4e73df;">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <h3 class="fw-bold">100</h3>
                    <p class="text-muted">SMS</p>
                    <h5 class="fw-bold text-success">5 000 F</h5>
                    <button class="btn btn-primary btn-sm mt-3" onclick="paySMS(100, 5000)">Acheter</button>
                </div>
            </div>
        </div>

        <!-- Pack 250 SMS -->
        <div class="col-md-3">
            <div class="card shadow-lg border-0 rounded-4 text-center h-100" style="transition: transform 0.3s;">
                <div class="card-body">
                    <div class="icon mb-3" style="font-size: 2.5rem; color: #1cc88a;">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <h3 class="fw-bold">250</h3>
                    <p class="text-muted">SMS</p>
                    <h5 class="fw-bold text-success">10 000 F</h5>
                    <button class="btn btn-primary btn-sm mt-3" onclick="paySMS(250, 10000)">Acheter</button>
                </div>
            </div>
        </div>

        <!-- Pack 500 SMS -->
        <div class="col-md-3">
            <div class="card shadow-lg border-0 rounded-4 text-center h-100" style="transition: transform 0.3s;">
                <div class="card-body">
                    <div class="icon mb-3" style="font-size: 2.5rem; color: #f6c23e;">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <h3 class="fw-bold">500</h3>
                    <p class="text-muted">SMS</p>
                    <h5 class="fw-bold text-success">18 000 F</h5>
                    <button class="btn btn-primary btn-sm mt-3" onclick="paySMS(500, 18000)">Acheter</button>
                </div>
            </div>
        </div>

        <!-- Pack 1000 SMS -->
        <div class="col-md-3">
            <div class="card shadow-lg border-0 rounded-4 text-center h-100" style="transition: transform 0.3s;">
                <div class="card-body">
                    <div class="icon mb-3" style="font-size: 2.5rem; color: #e74a3b;">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <h3 class="fw-bold">1000</h3>
                    <p class="text-muted">SMS</p>
                    <h5 class="fw-bold text-success">35 000 F</h5>
                    <button class="btn btn-primary btn-sm mt-3" onclick="paySMS(1000, 35000)">Acheter</button>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function paySMS(quantity, price) {
    Swal.fire({
        title: 'Confirmer le paiement',
        html: `Vous allez payer <strong>${price} F</strong> pour <strong>${quantity} SMS</strong>.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Oui, payer',
        cancelButtonText: 'Annuler',
        customClass: {
            confirmButton: 'btn btn-success mx-2',
            cancelButton: 'btn btn-danger mx-2'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            // Requête AJAX fictive pour le paiement
            $.ajax({
                url: '/sms/payment',
                type: 'POST',
                data: { quantity, price, _token: '{{ csrf_token() }}' },
                success: function() {
                    Swal.fire('Payé !', 'Votre pack SMS a été crédité.', 'success');
                },
                error: function() {
                    Swal.fire('Erreur', 'Le paiement a échoué.', 'error');
                }
            });
        }
    });
}
</script>

<style>
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}
</style>
@endsection
