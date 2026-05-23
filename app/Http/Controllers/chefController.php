<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use Illuminate\Http\Request;

class chefController extends Controller
{
    public function index()
{
    if(session('role') != 'chef'){
        return redirect('/login');
    }

    $demandes = Demande::where('statut', 'envoye_chef')->get();

    $signed = Demande::where('statut', 'signe')->get();
    
    return view('chef.dashboard', [
        'demandes' => $demandes,
        'signed' => $signed
    ]);
}
}