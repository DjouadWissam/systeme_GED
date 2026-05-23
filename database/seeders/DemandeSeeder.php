<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Document;
use App\Models\Demande;

class DemandeSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $documents = Document::all();

        foreach ($users as $user) {
            foreach ($documents as $doc) {

                Demande::create([
                    'user_id' => $user->id,
                    'document_id' => $doc->id,

                  
                    'bureau_id' => $doc->bureau_id,

                    'statut' => 'en_attente',
                    'created_pdf' => null,
                ]);

            }
        }
    }
}