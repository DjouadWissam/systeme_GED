<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Document;
use Illuminate\Http\Request;
use Mpdf\Mpdf;
use setasign\Fpdi\Fpdi;

class DemandeController extends Controller
{

    // =========================
    // STORE DEMANDE
    // =========================
   public function store(Request $request)
{
    $request->validate([
        'document_id' => 'required|exists:documents,id',
        'certificat' => 'nullable|file|mimes:pdf,jpg,jpeg,png'
    ]);

    $document = Document::find($request->document_id);

    $certificatPath = null;

    if ($request->hasFile('certificat')) {

        $file = $request->file('certificat');

        $filename = time().'_'.$file->getClientOriginalName();

        $file->move(public_path('certificats'), $filename);

        $certificatPath = 'certificats/'.$filename;
    }

    Demande::create([

        'user_id' => session('user_id'),
        'document_id' => $document->id,
        'bureau_id' => $document->bureau_id,
        'statut' => 'en_attente',

        // 🔥 هذا هو المهم
        'certificat' => $certificatPath

    ]);

    return back()->with('success', 'Demande envoyée');
}

    // =========================
    // LISTE DEMANDES
    // =========================
    public function index()
    {
        $demandes = Demande::with('user','document')
            ->where('bureau_id', session('bureau_id'))
            ->get();

        return view(
            'demandes.index',
            compact('demandes')
        );
    }

    // =========================
    // UPDATE STATUT
    // =========================
    public function update(Request $request, $id)
    {
        $demande = Demande::findOrFail($id);

        $demande->statut = $request->statut;

        $demande->save();

        return back()->with(
            'success',
            'Statut modifié'
        );
    }

    // =========================
    // GENERATE PDF
    // =========================
    public function generatePDF($id)
    {
        ob_start();
        $demande = Demande::with(
            'user',
            'document'
        )->findOrFail($id);
 
        if (!$demande->document) {

            return back()->with(
                'error',
                'Document introuvable'
            );
        }

        $type = strtolower(
            trim($demande->document->titre)
        );

        $mpdf = new Mpdf([

            'mode' => 'utf-8',

            'format' => 'A4',

            'margin_top' => 15,

            'margin_bottom' => 15,

            'margin_left' => 10,

            'margin_right' => 10,

        ]);

        // دعم العربية
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;

        // =========================
        // CHOIX TEMPLATE PDF
        // =========================
        switch ($type) {

            case 'demande de stage':

            case 'stage':

                $html = view(
                    'pdf.stage',
                    compact('demande')
                )->render();

                $fileName =
                    'stage_'.$demande->id.'.pdf';

                break;

            case 'certificat de scolarite':

                $html = view(
                    'pdf.scolarite',
                    compact('demande')
                )->render();

                $fileName =
                    'scolarite_'.$demande->id.'.pdf';

                break;

            case 'attestation de bonne conduite':

                $html = view(
                    'pdf.conduite',
                    compact('demande')
                )->render();

                $fileName =
                    'conduite_'.$demande->id.'.pdf';

                break;
            case "certificat d'absence":

                $html = view(
                  'pdf.absence',
                   compact('demande')
                )->render();

    $fileName =
        'absence_'.$demande->id.'.pdf';

    break;
            default:
            return back()->with(
                    'error',
                    'Type document inconnu'
                );
        }

        // =========================
        // CREATE PDF
        // =========================
       ob_clean();
        $mpdf->WriteHTML($html);

        $filePath = 'pdfs/'.$fileName;

        $mpdf->Output(
            public_path($filePath),
            'F'
        );

        // =========================
        // UPDATE DATABASE
        // =========================
        $demande->pdf_path = $filePath;

        $demande->statut = 'envoye_chef';
        $demande->save();
        return back()->with(
            'success',
            'PDF généré avec succès'
        );
    }

    // =========================
    // SIGN PDF
    // =========================
    public function sign($id)
    {
        $demande = Demande::findOrFail($id);

        $pdf = new Fpdi();

        $pageCount = $pdf->setSourceFile(
            public_path($demande->pdf_path)
        );

        for ($i = 1; $i <= $pageCount; $i++) {

            $tpl = $pdf->importPage($i);

            $size = $pdf->getTemplateSize($tpl);

            $pdf->AddPage(
                $size['orientation'],
                [$size['width'], $size['height']]
            );

            $pdf->useTemplate($tpl);

            // Signature + cachet
            if ($i == 1) {

                
$pdf->Image(
    public_path('images/stamp.jpg'),
    100,
    240,
    30
);

// الامضاء
$pdf->Image(
    public_path('images/signature.jpg'),
    140,
    240,
    35
);
            }
        }

        $file = 'signed_'.$id.'.pdf';

        $path = public_path('signed/'.$file);

        $pdf->Output($path, 'F');

        // UPDATE DATABASE
        $demande->signed_pdf = 'signed/'.$file;

        $demande->statut = 'signe';

        $demande->save();

        return response()->file($path);
    }

}