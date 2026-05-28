<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Demande;

class enseignantController extends Controller
{
    public function index(){

        if(session('role') != 'enseignant'){
            return redirect('/login');
        }

       
       $documents = Document::where('type', session('role'))->get();
       
        $demandes = Demande::where('user_id', session('user_id'))->get();

        return view('enseignant.dashboard', compact('documents','demandes'));
    }
} 