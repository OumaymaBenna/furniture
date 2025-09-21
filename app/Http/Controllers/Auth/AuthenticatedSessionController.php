<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthenticatedSessionController extends Controller
{
    public function destroy(Request $request)
    {
        Auth::logout();  // Déconnecter l'utilisateur
        $request->session()->invalidate();  // Invalider la session
        $request->session()->regenerateToken();  // Régénérer le token CSRF
    
        return redirect('/');  // Rediriger vers la page d'accueil après la déconnexion
    }
    
}
