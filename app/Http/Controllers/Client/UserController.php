<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function createUser(Request $request)
    {
        // Validation des champs
        $validator = Validator::make($request->all(), [
            'user_name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone'    => 'required|string|max:12|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422); // code HTTP pour erreurs de validation
        }

        // Création de l'utilisateur
        $user = User::create([
            'name'            => $request->user_name,
            'email'           => $request->email,
            'phone'           => $request->phone,
            'password'        => Hash::make($request->password),
            'role_id' => 2,
            'otp' => rand(100000, 999999),
            'isActive' => false,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        // Retour JSON pour AJAX
        return response()->json([
            'message' => 'Utilisateur créé avec succès!',
            'user'    => $user
        ]);
    }


    public function otp_page()
    {
        return view('auth.validation_otp');
        
    }

    public function verifyOtp(Request $request)
    {
        // Validation des champs
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email|exists:users,email',
            'otp_code' => 'required|string|min:4|max:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Récupération de l’utilisateur
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'errors' => ['email' => ['Utilisateur introuvable.']]
            ], 404);
        }

        // Vérification du code OTP
        if ($user->otp_code !== $request->otp_code) {
            return response()->json([
                'errors' => ['otp_code' => ['Code OTP invalide.']]
            ], 422);
        }

        // Vérification de l’expiration si tu stockes une date d’expiration
        if ($user->otp_expires_at && now()->greaterThan($user->otp_expires_at)) {
            return response()->json([
                'errors' => ['otp_code' => ['Le code OTP a expiré.']]
            ], 422);
        }

        // OTP correct → activer le compte
        $user->email_verified_at = now();
        $user->otp_code = null; // on supprime le code après usage
        $user->isActive  = true;
        $user->save();

        return response()->json([
            'message' => 'Votre compte a été vérifié avec succès ! Bienvenue.'
        ]);
    }
}
