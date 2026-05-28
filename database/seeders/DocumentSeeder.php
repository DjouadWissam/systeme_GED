<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Document;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
       
        Document::firstOrCreate(['bureau_id'=> '2' , 'titre' => 'Attestation de réussite','type'=>'etudiant']);
        Document::firstOrCreate(['bureau_id'=> '3',  'titre' => 'Relevé de notes','type'=>'etudiant']);
        Document::firstOrCreate(['bureau_id'=> '4','titre' => 'Attestation de travail','type'=>'enseignant']);
        Document::firstOrCreate(['bureau_id'=> '1','titre' => 'Attestation de bonne conduite','type'=>'etudiant']);
        Document::firstOrCreate(['bureau_id'=> '3','titre' => 'demande de stage','type'=>'etudiant ']);
        Document::firstOrCreate(['bureau_id'=> '6','titre' => "certificat d 'abandon d'études",'type'=>'etudiant ']);
        Document::firstOrCreate(['bureau_id'=> '6','titre' => "certificat d 'annulation d'inscription",'type'=>'etudiant ']);
        Document::firstOrCreate(['bureau_id'=> '2','titre' => 'certificat de scolarite','type'=>'etudiant ']);
        Document::firstOrCreate(['bureau_id'=> '1','titre' => "certificat d'absence",'type'=>'etudiant']);
   
    
    
    
    
    
    
    
    
    
    
          }

}