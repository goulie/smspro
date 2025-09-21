@extends('auth.layout')
@section('page-title', 'Vérification OTP')

@section('content')

    <div class="website-logo-inside">
        <a href="{{ url('/') }}">
            <div class="logo">
                {{-- <img class="logo-size" src="{{ asset('assets/images/logo-light.svg') }}" alt=""> --}}
            </div>
        </a>
    </div>

    <div class="page-links">
        <a class="active">Vérification OTP</a>
    </div>

    <form id="otpForm">
        @csrf

        <!-- Email -->
        <input type="email" class="form-control mt-2" name="email" placeholder="Votre adresse email" required>
        <!-- Code OTP -->
        <input type="text" class="form-control mt-2" name="otp_code" placeholder="Code OTP reçu" required>

        <div class="form-button mt-3">
            <button type="submit" class="ibtn w-100">Valider</button>
        </div>
    </form>

@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#otpForm').on('submit', function(e) {
                e.preventDefault();
                document.getElementById("loader").classList.remove("d-none");

                $.ajax({
                    url: "{{ route('verify.otp') }}", // à définir dans tes routes
                    method: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        document.getElementById("loader").classList.add("d-none");

                        Swal.fire({
                            icon: 'success',
                            title: 'Vérification réussie !',
                            text: response.message,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href =
                            "{{ route('dashboard') }}"; // redirige vers tableau de bord
                        });
                    },
                    error: function(xhr) {
                        document.getElementById("loader").classList.add("d-none");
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
