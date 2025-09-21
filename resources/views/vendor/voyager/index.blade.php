@extends('voyager::master')

@section('content')
    <div class="page-content">

        <div class="container">
            <div class="row">
                <div class="col-md-4 col-xs-12 col-sm-3 placeholder text-center cardbox">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <i class="bi bi-chat-left-dots-fill"></i>
                            <h3>1 450</h3>
                            <span class="text-muted">SMS Restants</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-xs-12 col-sm-3 placeholder text-center cardbox">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <i class="bi bi-send"></i>
                            <h3>3 842</h3>
                            <span class="text-muted">SMS Envoyés</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-xs-12 col-sm-3 placeholder text-center cardbox">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <i class="bi bi-people-fill"></i>
                            <h3>856</h3>
                            <span class="text-muted">Contacts</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-10 col-xs-12 col-sm-9">
                    <h1>
                        <i class="voyager-mail">📨</i>
                        <span class="hidden-xs hidden-sm">SMS Envoyés</span>
                    </h1>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-9">
                    <button type="button" class="btn btn-primary">Envoyer un SMS</button>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 col-xs-12 col-sm-12">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Destinataire</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th colspan="5">Affichage de 10 éléments sur 342</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <tr>
                                <td>Parents CE2</td>
                                <td>Rappel: réunion demain à 17h dans la salle de classe</td>
                                <td>12/10/2023 16:30</td>
                                <td><span class="status-badge status-sent">Envoyé</span></td>
                                <td>
                                    <div class="table-actions">
                                        <button class="table-btn table-btn-view">Voir</button>
                                        <button class="table-btn table-btn-view">Répéter</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Jean Dupont</td>
                                <td>Votre code de connexion: 4587. Ne le communiquez à personne.</td>
                                <td>11/10/2023 09:15</td>
                                <td><span class="status-badge status-sent">Envoyé</span></td>
                                <td>
                                    <div class="table-actions">
                                        <button class="table-btn table-btn-view">Voir</button>
                                        <button class="table-btn table-btn-view">Répéter</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Équipe Commerciale</td>
                                <td>Point hebdomadaire reporté à vendredi 10h. Désolé pour le contretemps.</td>
                                <td>10/10/2023 14:20</td>
                                <td><span class="status-badge status-failed">Échoué</span></td>
                                <td>
                                    <div class="table-actions">
                                        <button class="table-btn table-btn-view">Voir</button>
                                        <button class="table-btn table-btn-view">Répéter</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Tous les contacts</td>
                                <td>Notification importante: nouvel horaire à partir de lundi. Merci de consulter...</td>
                                <td>09/10/2023 11:05</td>
                                <td><span class="status-badge status-pending">En attente</span></td>
                                <td>
                                    <div class="table-actions">
                                        <button class="table-btn table-btn-view">Voir</button>
                                        <button class="table-btn table-btn-view">Annuler</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-md-10 col-xs-12 col-sm-9">
                    <h1>
                        <i class="voyager-mail">📦</i>
                        <span class="hidden-xs hidden-sm">SMS Achetés</span>
                    </h1>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-9">
                    <button type="button" class="btn btn-primary">Ajouter</button>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 col-xs-12 col-sm-12">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Pack</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th colspan="5">Affichage de 4 éléments sur 12</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <tr>
                                <td>#CMD-4587</td>
                                <td>Pack 500 SMS</td>
                                <td>05/10/2023</td>
                                <td>49,99 €</td>
                                <td><span class="status-badge status-sent">Complété</span></td>
                            </tr>
                            <tr>
                                <td>#CMD-4521</td>
                                <td>Pack 1000 SMS</td>
                                <td>15/09/2023</td>
                                <td>89,99 €</td>
                                <td><span class="status-badge status-sent">Complété</span></td>
                            </tr>
                            <tr>
                                <td>#CMD-4496</td>
                                <td>Pack 200 SMS</td>
                                <td>02/09/2023</td>
                                <td>24,99 €</td>
                                <td><span class="status-badge status-sent">Complété</span></td>
                            </tr>
                            <tr>
                                <td>#CMD-4482</td>
                                <td>Pack 500 SMS</td>
                                <td>20/08/2023</td>
                                <td>49,99 €</td>
                                <td><span class="status-badge status-sent">Complété</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>

    <div class="container">
        <!-- En-tête de page -->
        <div class="page-header">
            <h1 class="page-title"><i class="bi bi-journal-richtext"></i> Répertoire des Contacts</h1>
            <button type="button" class="btn btn-outline"><i class="bi bi-plus-circle"></i> Nouveau Groupe</button>
        </div>

        <div class="row">
            <div class="col-md-6 col-xs-12 col-sm-12">
                <!-- Formulaire d'ajout de contact -->
                <div class="form-card">
                    <h2 class="form-title"><i class="bi bi-person-plus"></i> Ajouter un Contact</h2>
                    <form id="addContactForm">
                        <div class="input-group">
                            <input type="text" id="fullname" placeholder=" " required>
                            <label for="fullname">Nom Complet</label>
                            <div class="input-underline"></div>
                        </div>
                        
                        <div class="input-group">
                            <input type="tel" id="phone" placeholder=" " required>
                            <label for="phone">Numéro de Téléphone</label>
                            <div class="input-underline"></div>
                        </div>
                        
                        <div class="input-group">
                            <input type="email" id="email" placeholder=" ">
                            <label for="email">Adresse Email (optionnel)</label>
                            <div class="input-underline"></div>
                        </div>
                        
                        <div class="input-group">
                            <select id="group" required>
                                <option value="" selected disabled></option>
                                <option value="parents">Parents</option>
                                <option value="teachers">Enseignants</option>
                                <option value="students">Élèves</option>
                                <option value="administration">Administration</option>
                                <option value="other">Autre</option>
                            </select>
                            <label for="group">Groupe</label>
                            <div class="input-underline"></div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Ajouter le Contact</button>
                    </form>
                </div>
            </div>
            
            <div class="col-md-6 col-xs-12 col-sm-12">
                <!-- Statistiques -->
                <div class="form-card">
                    <h2 class="form-title"><i class="bi bi-graph-up"></i> Statistiques</h2>
                    <div style="display: flex; justify-content: space-around; text-align: center; margin-top: 20px;">
                        <div>
                            <h3 style="font-size: 2rem; color: var(--primary-color);">856</h3>
                            <p style="color: var(--secondary-color);">Contacts totaux</p>
                        </div>
                        <div>
                            <h3 style="font-size: 2rem; color: var(--success-color);">12</h3>
                            <p style="color: var(--secondary-color);">Groupes</p>
                        </div>
                    </div>
                    <div style="margin-top: 30px;">
                        <h4 style="margin-bottom: 15px; color: var(--secondary-color);">Répartition par groupe</h4>
                        <div style="background: #f1f1f1; height: 20px; border-radius: 10px; overflow: hidden;">
                            <div style="width: 45%; height: 100%; background: var(--primary-color);"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-top: 10px;">
                            <span>Parents: 45%</span>
                            <span>Enseignants: 25%</span>
                            <span>Autres: 30%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des contacts -->
        <div class="table-card">
            <div class="table-header">
                <h2 class="table-title"><i class="bi bi-list-ul"></i> Liste des Contacts</h2>
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" placeholder="Rechercher un contact...">
                </div>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom Complet</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Groupe</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Martin Dupont</td>
                        <td>+33 6 12 34 56 78</td>
                        <td>martin.dupont@exemple.fr</td>
                        <td><span class="group-badge group-parents">Parents</span></td>
                        <td>
                            <div class="table-actions">
                                <button class="table-btn table-btn-edit"><i class="bi bi-pencil"></i></button>
                                <button class="table-btn table-btn-delete"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>Sophie Leroy</td>
                        <td>+33 6 98 76 54 32</td>
                        <td>sophie.leroy@exemple.fr</td>
                        <td><span class="group-badge group-teachers">Enseignants</span></td>
                        <td>
                            <div class="table-actions">
                                <button class="table-btn table-btn-edit"><i class="bi bi-pencil"></i></button>
                                <button class="table-btn table-btn-delete"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>Pierre Moreau</td>
                        <td>+33 6 55 44 33 22</td>
                        <td>pierre.moreau@exemple.fr</td>
                        <td><span class="group-badge group-admins">Administration</span></td>
                        <td>
                            <div class="table-actions">
                                <button class="table-btn table-btn-edit"><i class="bi bi-pencil"></i></button>
                                <button class="table-btn table-btn-delete"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>Julie Bernard</td>
                        <td>+33 6 11 22 33 44</td>
                        <td>julie.bernard@exemple.fr</td>
                        <td><span class="group-badge group-parents">Parents</span></td>
                        <td>
                            <div class="table-actions">
                                <button class="table-btn table-btn-edit"><i class="bi bi-pencil"></i></button>
                                <button class="table-btn table-btn-delete"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>Thomas Petit</td>
                        <td>+33 6 77 88 99 00</td>
                        <td>thomas.petit@exemple.fr</td>
                        <td><span class="group-badge">Autre</span></td>
                        <td>
                            <div class="table-actions">
                                <button class="table-btn table-btn-edit"><i class="bi bi-pencil"></i></button>
                                <button class="table-btn table-btn-delete"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <div class="pagination">
                <div class="pagination-item active">1</div>
                <div class="pagination-item">2</div>
                <div class="pagination-item">3</div>
                <div class="pagination-item">4</div>
                <div class="pagination-item">5</div>
            </div>
        </div>
    </div>
@stop
