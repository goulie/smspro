@extends('dashboard.layout')

@section('page-title', 'Nouvelle Commande')

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .step {
            display: none;
        }

        .step.active {
            display: block;
        }

        .action-buttons {
            margin: 20px 0;
        }

        .btn-primary {
            background-color: #3498db;
            color: #fff;
            font-size: 16px;
            border-radius: 4px;
            padding: 12px 24px;
            margin: 5px;
        }

        .btn-primary:hover {
            background-color: #2980b9;
            color: #fff;
            transition: all 0.3s ease;
        }

        table.table th {
            background-color: #3498db;
            color: white;
            text-align: center;
        }

        table.table td {
            text-align: center;
            vertical-align: middle;
        }

        .form-floating {
            margin-bottom: 15px;
        }

        .total-display {
            font-weight: bold;
            font-size: 1.2em;
        }

        .payment-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .color-preview {
            width: 30px;
            height: 30px;
            display: inline-block;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-right: 5px;
        }

        .select2-container {
            width: 100% !important;
        }

        .color-input-group {
            display: flex;
            align-items: center;
        }

        .color-input {
            flex: 1;
            margin-right: 5px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="card mb-0">
            <div class="card-body">
                <div class="page-header">
                    <div class="content-page-header">
                        <h5>Nouvelle Commande</h5>
                    </div>
                </div>

                <form id="multiStepForm">
                    @csrf

                    <!-- Étape 1 - Sélection du client -->
                    <div class="step step-1 active">
                        <h3>Étape 1 - Sélection du client</h3>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <select class="form-select select2-client" id="client_id" name="client_id" required>
                                        <option value="">-- Sélectionner un client --</option>
                                        @foreach (App\Models\Client::all() as $client)
                                            <option value="{{ $client->id }}">{{ $client->fullname }} -
                                                {{ $client->phone }}</option>
                                        @endforeach
                                    </select>
                                    <label for="client_id">Client</label>
                                </div>
                            </div>
                        </div>

                        <div class="action-buttons text-end mt-4">
                            <button type="button" class="btn btn-primary next">Suivant</button>
                        </div>
                    </div>

                    <!-- Étape 2 - Articles et prestations -->
                    <div class="step step-2">
                        <h3>Étape 2 - Articles et prestations</h3>

                        <table class="table table-bordered" id="ligneCommandes">
                            <thead>
                                <tr>
                                    <th>Article</th>
                                    <th>Couleur</th>
                                    <th>Prestation</th>
                                    <th>Quantité</th>
                                    <th>Prix Unitaire</th>
                                    <th>Total Ligne</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="ligne">
                                    <td>
                                        <select name="articles[0][article_id]"
                                            class="form-control select2-article article-select" required>
                                            <option value="">-- Sélectionner --</option>
                                            @foreach (App\Models\Article::Articles() as $article)
                                                <option value="{{ $article->id }}">{{ $article->nom }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <div class="color-input-group">
                                            <input type="text" name="articles[0][couleur]"
                                                class="form-control color-input"
                                                placeholder="Couleur">
                                        </div>
                                    </td>
                                    <td>
                                        <select name="articles[0][prestation_id]"
                                            class="form-control select2-prestation prestation-select" required>
                                            <option value="">-- Sélectionner --</option>
                                            @foreach (App\Models\Prestation::MyPrestations() as $prestation)
                                                <option value="{{ $prestation->id }}">{{ $prestation->description }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="articles[0][quantite]" class="form-control quantite"
                                            min="1" value="1">
                                    </td>
                                    <td>
                                        <input type="number" name="articles[0][prix]" class="form-control prix" readonly>
                                    </td>
                                    <td class="total-ligne">0 FCFA</td>
                                    <td>
                                        <button type="button" class="btn btn-danger removeLigne">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <button type="button" class="btn btn-primary" id="addLigne">
                            <i class="bi bi-plus-circle"></i> Ajouter une ligne
                        </button>

                        <div class="text-end mt-3">
                            <h4>Total Général : <span id="totalGeneral" class="total-display">0</span> FCFA</h4>
                        </div>

                        <div class="action-buttons mt-4">
                            <button type="button" class="btn btn-secondary prev">Retour</button>
                            <button type="button" class="btn btn-primary next">Suivant</button>
                        </div>
                    </div>

                    <!-- Étape 3 - Livraison et Paiement -->
                    <div class="step step-3">
                        <h3>Étape 3 - Livraison et Paiement</h3>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="adresse_livraison"
                                        name="livraison[adresse_livraison]" required>
                                    <label for="adresse_livraison">Adresse de livraison</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="datetime-local" class="form-control" id="date_livraison_souhaitee"
                                        name="livraison[date_livraison_souhaitee]" required>
                                    <label for="date_livraison_souhaitee">Date souhaitée</label>
                                </div>
                            </div>
                        </div>

                        <div class="payment-section mt-4">
                            <h4>Informations de paiement</h4>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <select class="form-select select2-paiement" id="mode_paiement" name="mode_paiement"
                                            required>
                                            <option value="">-- Mode de paiement --</option>
                                            <option value="espece">Espèces</option>
                                            <option value="carte">Carte bancaire</option>
                                            <option value="cheque">Chèque</option>
                                            <option value="virement">Virement</option>
                                            <option value="mobile">Mobile money</option>
                                        </select>
                                        <label for="mode_paiement">Mode de paiement</label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" id="accompte" name="accompte"
                                            value="0" min="0" step="0.01">
                                        <label for="accompte">Accompte (FCFA)</label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" id="reduction" name="reduction"
                                            value="0" min="0" step="0.01">
                                        <label for="reduction">Réduction (FCFA)</label>
                                    </div>
                                </div>

                                <div class="col-md-12 mt-3">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="commentaires" name="commentaires" style="height: 100px"></textarea>
                                        <label for="commentaires">Commentaires</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" class="form-control" id="frais_livraison"
                                        name="livraison[frais_livraison]" value="0" min="0" step="0.01"
                                        required>
                                    <label for="frais_livraison">Frais de livraison (FCFA)</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select select2-statut" id="statut_livraison"
                                        name="livraison[statut]" required>
                                        <option value="en_attente">En attente</option>
                                        <option value="en_preparation">En préparation</option>
                                        <option value="en_cours">En cours</option>
                                        <option value="livree">Livrée</option>
                                    </select>
                                    <label for="statut_livraison">Statut</label>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-3">
                            <h5>Total brut : <span id="totalBrut" class="total-display">0</span> FCFA</h5>
                            <h5>Réduction : <span id="displayReduction" class="total-display">0</span> FCFA</h5>
                            <h5>Frais de livraison : <span id="displayFraisLivraison" class="total-display">0</span> FCFA
                            </h5>
                            <h5>Total net : <span id="totalNet" class="total-display">0</span> FCFA</h5>
                            <h5>Accompte : <span id="displayAccompte" class="total-display">0</span> FCFA</h5>
                            <h5>Reste à payer : <span id="resteAPayer" class="total-display">0</span> FCFA</h5>
                        </div>

                        <div class="action-buttons mt-4">
                            <button type="button" class="btn btn-secondary prev">Retour</button>
                            <button type="submit" class="btn btn-success">Valider la commande</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialisation de Select2
            $('.select2-client').select2({
                placeholder: "Rechercher un client",
                allowClear: true
            });

            $('.select2-paiement').select2({
                placeholder: "Sélectionner un mode de paiement",
                minimumResultsForSearch: Infinity
            });

            $('.select2-statut').select2({
                placeholder: "Sélectionner un statut",
                minimumResultsForSearch: Infinity
            });

            let currentStep = 1;
            const steps = $(".step");
            let ligneIndex = 1;

            // Fonction pour initialiser Select2 sur une nouvelle ligne
            function initSelect2ForNewRow(row) {
                row.find('.select2-article').select2({
                    placeholder: "Rechercher un article"
                });

                row.find('.select2-prestation').select2({
                    placeholder: "Rechercher une prestation"
                });

                // Mise à jour de l'aperçu de couleur quand la valeur change
                row.find('.color-input').on('input', function() {
                    const color = $(this).val();
                    $(this).next('.color-preview').css('background-color', color);
                });
            }

            // Initialisation Select2 pour la première ligne
            initSelect2ForNewRow($('#ligneCommandes tbody tr:first'));

            // Gestion des étapes
            function showStep(stepNumber) {
                steps.removeClass("active");
                $(`.step-${stepNumber}`).addClass("active");
                currentStep = stepNumber;

                if (stepNumber === 3) {
                    calculerTotauxFinaux();
                }
            }

            $(".next").click(function() {
                if (currentStep === 1) {
                    if (!$('#client_id').val()) {
                        alert('Veuillez sélectionner un client');
                        return;
                    }
                } else if (currentStep === 2) {
                    let isValid = true;
                    $('.article-select').each(function() {
                        if (!$(this).val()) isValid = false;
                    });

                    if (!isValid) {
                        alert('Veuillez remplir tous les articles et prestations');
                        return;
                    }
                }

                if (currentStep < steps.length) {
                    showStep(currentStep + 1);
                }
            });

            $(".prev").click(function() {
                if (currentStep > 1) {
                    showStep(currentStep - 1);
                }
            });

            // Calcul des totaux
            function calculerTotalBrut() {
                let total = 0;
                $('#ligneCommandes tbody tr').each(function() {
                    const quantite = parseFloat($(this).find('.quantite').val()) || 0;
                    const prix = parseFloat($(this).find('.prix').val()) || 0;
                    const totalLigne = quantite * prix;
                    $(this).find('.total-ligne').text(totalLigne.toFixed(2) + ' FCFA');
                    total += totalLigne;
                });
                $('#totalGeneral').text(total.toFixed(2));
                $('#totalBrut').text(total.toFixed(2));
                return total;
            }

            function calculerTotauxFinaux() {
                const totalBrut = calculerTotalBrut();
                const reduction = parseFloat($('#reduction').val()) || 0;
                const fraisLivraison = parseFloat($('#frais_livraison').val()) || 0;
                const accompte = parseFloat($('#accompte').val()) || 0;

                const totalNet = totalBrut - reduction + fraisLivraison;
                const resteAPayer = totalNet - accompte;

                $('#displayReduction').text(reduction.toFixed(2));
                $('#displayFraisLivraison').text(fraisLivraison.toFixed(2));
                $('#totalNet').text(totalNet.toFixed(2));
                $('#displayAccompte').text(accompte.toFixed(2));
                $('#resteAPayer').text(resteAPayer.toFixed(2));
            }

            // Récupérer le prix en fonction de l'article et de la prestation
            function getTarif(articleId, prestationId, element) {
                if (articleId && prestationId) {
                    $.ajax({
                        url: "/get_tarifs?article_id=" + articleId + "&prestation_id=" + prestationId,
                        type: 'GET',
                        success: function(response) {
                            if (response.success) {
                                $(element).closest('tr').find('.prix').val(response.tarif
                                .prix_unitaire);
                                calculerTotalBrut();
                            } else {
                                alert('Aucun tarif trouvé pour cette combinaison');
                                $(element).closest('tr').find('.prix').val(0);
                                calculerTotalBrut();
                            }
                        },
                        error: function(xhr, status, error) {
                            alert('Erreur lors de la récupération du tarif: ' + error);
                        }
                    });
                }
            }

            // Événements
            $(document).on('input', '.quantite', calculerTotalBrut);
            $(document).on('input', '#frais_livraison, #reduction, #accompte', calculerTotauxFinaux);

            $(document).on('change', '.article-select, .prestation-select', function() {
                const row = $(this).closest('tr');
                const articleId = row.find('.article-select').val();
                const prestationId = row.find('.prestation-select').val();
                getTarif(articleId, prestationId, this);
            });

            // Ajout d'une nouvelle ligne
            $('#addLigne').on('click', function() {
                const newRow = `
            <tr class="ligne">
                <td>
                    <select name="articles[${ligneIndex}][article_id]" class="form-control select2-article article-select" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach (App\Models\Article::Articles() as $article)
                            <option value="{{ $article->id }}">{{ $article->nom }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <div class="color-input-group">
                        <input type="text" name="articles[${ligneIndex}][couleur]" class="form-control color-input" placeholder="Couleur">
                    </div>
                </td>
                <td>
                    <select name="articles[${ligneIndex}][prestation_id]" class="form-control select2-prestation prestation-select" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach (App\Models\Prestation::MyPrestations() as $prestation)
                            <option value="{{ $prestation->id }}">{{ $prestation->description }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" name="articles[${ligneIndex}][quantite]" class="form-control quantite" min="1" value="1">
                </td>
                <td>
                    <input type="number" name="articles[${ligneIndex}][prix]" class="form-control prix" readonly>
                </td>
                <td class="total-ligne">0 FCFA</td>
                <td>
                    <button type="button" class="btn btn-danger removeLigne">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
                $('#ligneCommandes tbody').append(newRow);
                initSelect2ForNewRow($('#ligneCommandes tbody tr:last'));
                ligneIndex++;
            });

            // Suppression d'une ligne
            $(document).on('click', '.removeLigne', function() {
                if ($('#ligneCommandes tbody tr').length > 1) {
                    $(this).closest('tr').remove();
                    calculerTotalBrut();
                } else {
                    alert('Vous devez avoir au moins une ligne de commande');
                }
            });

            // Soumission du formulaire
            $('#multiStepForm').on('submit', function(e) {
                e.preventDefault();

                const formData = {
                    client_id: $('#client_id').val(),
                    articles: [],
                    livraison: {
                        adresse_livraison: $('#adresse_livraison').val(),
                        date_livraison_souhaitee: $('#date_livraison_souhaitee').val(),
                        frais_livraison: parseFloat($('#frais_livraison').val()) || 0,
                        statut: $('#statut_livraison').val()
                    },
                    accompte: parseFloat($('#accompte').val()) || 0,
                    reduction: parseFloat($('#reduction').val()) || 0,
                    commentaires: $('#commentaires').val(),
                    mode_paiement: $('#mode_paiement').val()
                };

                $('#ligneCommandes tbody tr').each(function(index) {
                    formData.articles.push({
                        article_id: $(this).find('.article-select').val(),
                        prestation_id: $(this).find('.prestation-select').val(),
                        quantite: $(this).find('.quantite').val(),
                        prix: $(this).find('.prix').val(),
                        couleur: $(this).find('.color-input').val()
                    });
                });

                const totalBrut = calculerTotalBrut();
                formData.total = totalBrut - formData.reduction + formData.livraison.frais_livraison;
                formData.reste_a_payer = formData.total - formData.accompte;

                $.ajax({
                    url: "{{ route('commandes.store') }}",
                    type: 'POST',
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('Commande enregistrée avec succès !');
                            window.location.href = "{{ route('facturations') }}";
                        } else {
                            alert('Erreur: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Une erreur est survenue';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage += ': ' + xhr.responseJSON.message;
                        }
                        alert(errorMessage);
                    }
                });
            });

            // Initialisation
            showStep(1);
            calculerTotalBrut();
        });
    </script>
@endsection
