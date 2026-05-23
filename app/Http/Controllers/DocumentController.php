<?php
namespace App\Http\Controllers;
use App\Models\Demande;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller{
public function store(Request $request)
{
    $request->validate([
        'titre' => 'required',
        'type' => 'required',
        'pdf' => 'required|file|mimes:pdf'
    ]);

    $file = $request->file('pdf');

    $filename = time().'_'.$file->getClientOriginalName();

    $file->move(public_path('documents'), $filename);

    Document::create([
        'titre' => $request->titre,
        'type' => $request->type,
        'pdf_path' => 'documents/'.$filename,
        'bureau_id' => session('bureau_id')
    ]);

    return back()->with('success', 'Document ajouté');
}
}
?>