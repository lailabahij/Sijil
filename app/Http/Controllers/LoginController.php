<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        //return view('auth.login');  // Assure-toi que la vue 'auth.login' existe
    }

    // Méthode pour gérer la soumission du formulaire de connexion
    public function login(Request $request)
    {
        // Logique de connexion ici
    }
}
