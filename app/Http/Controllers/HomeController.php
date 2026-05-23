<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function loginform()
    {
        return view('login');
    }

    public function authentification(Request $request)
    {
        $user = User::where('id', $request->id)->first();

        
        if (!$user) {
            return back()->with('erreur', 'Utilisateur non trouvé');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('erreur', 'Mot de passe incorrect');
        }

        
        session([
            'user_id' => $user->id,
            'role' => $user->role,
            'bureau_id'=>$user->bureau_id
        ]);

        
        switch ($user->role) {

            case 'etudiant':
                return redirect()->route('etudiant');

            case 'enseignant':
                return redirect()->route('enseignant.dashboard');

            case 'admin':
                return redirect()->route('admin.dashboard');

            case 'chef':
                return redirect()->route('chef.dashboard');

            default:
                return back()->with('erreur', 'Role invalide');
        }
    }
}