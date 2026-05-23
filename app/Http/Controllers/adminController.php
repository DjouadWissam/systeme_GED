<?php
namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Document;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class adminController extends Controller{

public function index()
{
    if(session('role') != 'admin'){
        return redirect('/login');
    }

    
    $demandes = Demande::whereHas('document', function($q){
        $q->where('bureau_id', session('bureau_id'));
    })->get();

    
    $documents = Document::where('bureau_id', session('bureau_id'))->get();

    return view('admin.dashboard', compact('demandes','documents'));
}
public function generatePdf($id)
{
    $demande = Demande::findOrFail($id);

    $pdf = Pdf::loadView('pdf.certificat', compact('demande'));

    $nom = 'document_'.$demande->id.'.pdf';
    $filePath = 'pdfs/'.$nom;

    $pdf->save(public_path($filePath));

    $demande->statut = 'envoye_chef';
    $demande->pdf_path = $filePath;
    $demande->save();

    return back()->with('success','PDF envoyé au chef');
}
}
?>