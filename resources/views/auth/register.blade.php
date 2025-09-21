@extends('auth.layout')
@section('page-title', 'S’inscrire')

@section('content')

    <div class="website-logo-inside">
        <a href="{{ url('/') }}">
            <div class="logo">
                {{-- <img class="logo-size" src="{{asset('assets/images/logo-light.svg') }}" alt=""> --}}
            </div>
        </a>
    </div>
    <div class="page-links">
        <a class="active">S’inscrire</a>
    </div>

    <form id="registerForm">
        @csrf
        <!-- Organisation -->
        <input type="number" class="form-control" name="phone" placeholder="Contact Téléphonique" required>
        <!-- Utilisateur -->
        <input type="text" class="form-control mt-2" name="user_name" placeholder="Nom et prénoms" required>
        <input type="email" class="form-control mt-2" name="email" placeholder="Email" required>
        <input type="password" class="form-control mt-2" name="password" placeholder="Mot de passe" required>
        <input type="password" class="form-control mt-2" name="password_confirmation"
            placeholder="Confirmer le mot de passe" required>

        <div class="form-button mt-3">
            <button type="submit" class="ibtn w-100">S’inscrire</button>
        </div>
    </form>

@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#registerForm').on('submit', function(e) {
                e.preventDefault();
                document.getElementById("loader").classList.remove("d-none");
                $.ajax({
                    url: "/create-user",
                    method: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        document.getElementById("loader").classList.add("d-none");
                        Swal.fire({
                            icon: 'success',
                            title: 'Inscription réussie !',
                            text: 'Votre compte a été créé avec succès.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = "{{ route('login') }}";
                        });
                    },
                    error: function(xhr) {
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
        });
    </script>
@endsection
