<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Demande;

class etudiantController extends Controller
{
    public function index()
    {
        if (session('role') != 'etudiant') {
            return redirect('/login');
        }

       $documents = Document::where('type', session('role'))->get();

        $demandes = Demande::where('user_id', session('user_id'))->get();

        return view('etudiant.dashboard', compact('documents', 'demandes'));
    }
}