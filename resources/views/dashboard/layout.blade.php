<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('page-title', 'Dashboard')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
        integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('/tdb/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/tdb/assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/tdb/assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/tdb/assets/plugins/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('/tdb/assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.0/css/dataTables.dataTables.css" />
    <style>
        /* Style des champs de recherche et de sélection */
        .dataTables_wrapper .dataTables_filter {
            float: right;
            text-align: right;
            padding: 10px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 20px;
            padding: 8px 15px;
            border: 1px solid #ddd;
        }

        .dataTables_wrapper .dataTables_length select {
            border-radius: 20px;
            padding: 5px 10px;
            border: 1px solid #ddd;
        }

        /* Pagination justifiée */
        .dataTables_wrapper .dataTables_paginate {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            padding-top: 15px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            margin: 0 2px;
            padding: 5px 10px;
            border: 1px solid #ddd;
        }
    </style>

    @yield('css')
</head>

<body>
    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <div class="header header-one">

            <a href="/"
                class="d-inline-flex d-sm-inline-flex align-items-center d-md-inline-flex d-lg-none align-items-center device-logo">
                <img src="assets/img/logo.png" class="img-fluid logo2" alt="Logo">
            </a>
            <div class="main-logo d-inline float-start d-lg-flex align-items-center d-none d-sm-none d-md-none">
                <div class="logo-white">
                    <a href="/">
                        <img src="assets/img/logo-full-white.png" class="img-fluid logo-blue" alt="Logo">
                    </a>
                    <a href="/">
                        <img src="assets/img/logo-small-white.png" class="img-fluid logo-small" alt="Logo">
                    </a>
                </div>
                <div class="logo-color">
                    <a href="/">
                        <img src="assets/img/logo.png" class="img-fluid logo-blue" alt="Logo">
                    </a>
                    <a href="/">
                        <img src="assets/img/logo-small.png" class="img-fluid logo-small" alt="Logo">
                    </a>
                </div>
            </div>

            <!-- Sidebar Toggle -->
            <a href="javascript:void(0);" id="toggle_btn">
                <span class="toggle-bars">
                    <i class="bi bi-list"></i>
                </span>
            </a>
            <!-- /Sidebar Toggle -->



            <!-- Mobile Menu Toggle -->
            <a class="mobile_btn" id="mobile_btn">
                <i class="bi bi-list"></i>
            </a>
            <!-- /Mobile Menu Toggle -->

            <!-- Header Menu -->
            <ul class="nav nav-tabs user-menu">


                <li class="nav-item  has-arrow dropdown-heads ">
                    <a href="javascript:void(0);" class="toggle-switch">
                        <i class="bi bi-moon"></i>
                    </a>
                </li>
                <li class="nav-item dropdown  flag-nav dropdown-heads">
                    <a class="nav-link" data-bs-toggle="dropdown" href="#" role="button">
                        <i class="bi bi-bell"></i> <span class="badge rounded-pill"></span>
                    </a>

                </li>
                <li class="nav-item  has-arrow dropdown-heads ">
                    <a href="javascript:void(0);" class="win-maximize">
                        <i class="bi bi-fullscreen"></i>
                    </a>
                </li>
                <!-- User Menu -->
                <li class="nav-item dropdown">
                    <a href="javascript:void(0)" class="user-link  nav-link" data-bs-toggle="dropdown">
                        <span class="user-img">
                            <img src="{{ Voyager::image(Auth::user()->avatar) }}" alt="avatar-img"
                                class="profilesidebar">
                            <span class="animate-circle"></span>
                        </span>
                        <span class="user-content">
                            <span class="user-details">{{ auth()->user()->role->name }}</span>
                            <span class="user-name">{{ auth()->user()->name }}</span>
                        </span>
                    </a>
                    <div class="dropdown-menu menu-drop-user">
                        <div class="profilemenu">
                            <div class="subscription-menu">
                                <ul>
                                    <li>
                                        <a class="dropdown-item" href="profile.html">Mon Profile</a>
                                    </li>

                                </ul>
                            </div>
                            <div class="subscription-logout">
                                <ul>
                                    <li class="pb-0">
                                        <a class="dropdown-item" href="login.html">Se deconnecter</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>
                <!-- /User Menu -->

            </ul>

            <!-- /Header Menu -->

        </div>
        <!-- /Header -->

        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    @include('dashboard.menu')
                </div>

            </div>
        </div>
        <!-- /Sidebar -->
        <div class="page-wrapper">
            @yield('content')
        </div>

    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('/tdb/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('/tdb/assets/js/script.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.Datatable').DataTable({
                language: {
                    "sProcessing": "Traitement en cours...",
                    "sSearch": "Rechercher&nbsp;:",
                    "sLengthMenu": "Afficher _MENU_ &eacute;l&eacute;ments",
                    "sInfo": "Affichage de l'&eacute;l&eacute;ment _START_ &agrave; _END_ sur _TOTAL_ &eacute;l&eacute;ments",
                    "sInfoEmpty": "Affichage de l'&eacute;l&eacute;ment 0 &agrave; 0 sur 0 &eacute;l&eacute;ments",
                    "sInfoFiltered": "(filtr&eacute; de _MAX_ &eacute;l&eacute;ments au total)",
                    "sInfoPostFix": "",
                    "sLoadingRecords": "Chargement en cours...",
                    "sZeroRecords": "Aucun &eacute;l&eacute;ment &agrave; afficher",
                    "sEmptyTable": "Aucune donn&eacute;e disponible dans le tableau",
                    "oPaginate": {
                        "sFirst": "Premier",
                        "sPrevious": "Pr&eacute;c&eacute;dent",
                        "sNext": "Suivant",
                        "sLast": "Dernier"
                    },
                    "oAria": {
                        "sSortAscending": ": activer pour trier la colonne par ordre croissant",
                        "sSortDescending": ": activer pour trier la colonne par ordre d&eacute;croissant"
                    },
                    "select": {
                        "rows": {
                            _: "%d lignes s&eacute;lectionn&eacute;es",
                            0: "Aucune ligne s&eacute;lectionn&eacute;e",
                            1: "1 ligne s&eacute;lectionn&eacute;e"
                        }
                    }
                },
                "order": [
                    [0, "desc"]
                ]
            });
        });
    </script>
    @yield('js')
</body>

</html>
