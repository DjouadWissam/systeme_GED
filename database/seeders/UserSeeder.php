<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [

    
    [
        "id" => 37654,
        "nom" => "bouafia",
        "prenom" => "wissal",
        "date_naissance"=>"2005/10/28",
        "lieu_naissance"=> "Azzaba", 
        "domaine"=> "Mathématiques et Informatique",
        "filiere"=>"Informatique",
        "specialite"=>"Ingénierie des systémes d'information et du logiciel",
        "annee"=>"licence 3",
         "annee_universitaire"=>"2025/2026",
        "role" => "etudiant",
        "password" => "134fdghgj68",
        "bureau_id" => null
    
    ],

    [
        "id" => 356778,
        "nom" => "benoudina",
        "prenom" => "lazhar",
         "date_naissance"=>NULL,
        "lieu_naissance"=> "NULL", 
        "domaine"=>  "Mathématiques et Informatique",
        "filiere"=>"Informatique",
        "specialite"=>null,
         "annee"=>null,
          "annee_universitaire"=>"2025/2026",
        "role" => "enseignant",
        "password" => "lkjdhg4567",
        "bureau_id" => null
    ],

   
    [
        "id" => 876548,
        "nom" => "boulehouache",
        "prenom" => "sofiane",
         "date_naissance"=> null ,
        "lieu_naissance"=>null , 
        "domaine"=>"Mathématiques et Informatique",
        "filiere"=>"Informatique",
        "specialite"=>null,
         "annee"=>null,
          "annee_universitaire"=>"2025/2026",
        "role" => "chef",
        "password" => "ha476fjkhk",
        "bureau_id" => 4
    ],

    
    [
        "id" => 98763,
        "nom" => "dfghjk",
        "prenom" => "fghjkl",
         "date_naissance"=> null,
        "lieu_naissance"=> null, 
        "domaine"=> "Mathématiques et Informatique",
        "filiere"=>"Informatique",
        "specialite"=>null,
         "annee"=>null,
          "annee_universitaire"=>"2025/2026",
        "role" => "admin",
        "password" => "fjgyfuj",
        "bureau_id" => 1
    ],
    [
        "id" => 456783,
        "nom" => "dfgfhjkl",
        "prenom" => "dgfhjk",
         "date_naissance"=> null,
        "lieu_naissance"=>  null, 
        "domaine"=>   "Mathématiques et Informatique" ,
        "filiere"=>"Informatique",
        "specialite"=>null,
         "annee"=>null,
          "annee_universitaire"=>"2025/2026",
        "role" => "admin",
        "password" => "643ghuilkjf",
        "bureau_id" => 3
    ],
    [
        "id" => 234514,
        "nom" => "admin",
        "prenom" => "admin",
         "date_naissance"=>null,
        "lieu_naissance"=> null , 
        "domaine"=>  "Mathématiques et Informatique",
        "filiere"=>"Informatique",
        "specialite"=>null,
         "annee"=>null,
          "annee_universitaire"=>"2025/2026",
        "role" => "admin",
        "password" => "admin",
        "bureau_id" => 2
    ],
    [
        "id" => 89076543,
        "nom" => "admin",
        "prenom" => "dgfhgjhj",
         "date_naissance"=>null,
        "lieu_naissance"=> null, 
        "domaine"=> "Mathématiques et Informatique",
        "filiere"=>"Informatique",
        "specialite"=>null,
         "annee"=>null,
          "annee_universitaire"=>"2025/2026",
        "role" => "admin",
        "password" => "ytre3iuyt",
        "bureau_id" => 2
    ],
    [
        "id" => 23593,
        "nom" => "uytrew",
        "prenom" => "cvbnm",
         "date_naissance"=>  null,
        "lieu_naissance"=>  null , 
        "domaine"=> "Mathématiques et Informatique",
        "filiere"=>"Informatique",
        "specialite"=>null,
         "annee"=>null,
          "annee_universitaire"=>"2025/2026",
        "role" => "admin",
        "password" => "kljtt557",
        "bureau_id" => 1
    ],
    [
        "id" => 12345,
        "nom" => "administrateur",
        "prenom" => "administratuer",
         "date_naissance"=> null,
        "lieu_naissance"=>null, 
        "domaine"=>"Mathématiques et Informatique",
        "filiere"=>"Informatique",
        "specialite"=>null,
         "annee"=>null,
          "annee_universitaire"=>"2025/2026",
        "role" => "admin",
        "password" => "123",
        "bureau_id" => 6
    ],

    
    [
        "id" => 653478,
        "nom" => "grimed",
        "prenom" => "ikram",
         "date_naissance"=>"2003/12/11"    ,
        "lieu_naissance"=> "El Kala", 
        "domaine"=> "Mathématiques et Informatique",
        "filiere"=>"Informatique",
        "specialite"=>"Ingénierie des systémes d'information et du logiciel",
         "annee"=>"licence 3",
          "annee_universitaire"=>"2025/2026",
        "role" => "etudiant",
        "password" => "12poiuyt",
        "bureau_id" => null
    ],
    [
        "id" => 60321,
        "nom" => "djouad",
        "prenom" => "wissam",
         "date_naissance"=>"2006/02/19",
        "lieu_naissance"=>"Azzaba", 
        "domaine"=>"Mathématiques et Informatique",
        "filiere"=>"Informatique",
        "specialite"=>"Ingénierie des systémes d'information et du logiciel",
         "annee"=>"licence 3",
          "annee_universitaire"=>"2025/2026",
        "role" => "etudiant",
        "password" => "oieysfhdk",
        "bureau_id" => null
    ],

    
    [
        "id" => 822056,
        "nom" => "poytre",
        "prenom" => "lkjhgfds",
         "date_naissance"=> null,
        "lieu_naissance"=>null, 
        "domaine"=>"Mathématiques et Informatique",
        "filiere"=>"Informatique",
        "specialite"=>"Ingénierie des systémes d'information et du logiciel",
         "annee"=>null,
          "annee_universitaire"=>"2025/2026",
        "role" => "enseignant",
        "password" => "zxcvcx",
        "bureau_id" => null
    ],

    [
        "id" => 3466810,
        "nom" => "Benali",
        "prenom" => "Ahmed",
         "date_naissance"=>"2005/01/21",
        "lieu_naissance"=> "Skikda", 
        "domaine"=> "Mathématiques et Informatique",
        "filiere"=>"Informatique",
        "specialite"=>"Ingénierie des systémes d'information et du logiciel",
         "annee"=>"licence 3",
         "annee_universitaire"=>"2025/2026",
        "role" => "etudiant",
        "password" => "ng3jkhrd6",
        "bureau_id" => null
    ]

];

      
foreach ($users as $u) {
    User::create([
        'id' => $u['id'],
        'nom' => $u['nom'],
        'prenom' => $u['prenom'],

        'date_naissance' => $u['date_naissance'] ?? null,
        'lieu_naissance' => $u['lieu_naissance'] ?? null,

        'domaine' => $u['domaine'] ?? null,
        'filiere' => $u['filiere'] ?? null,
        'specialite' => $u['specialite'] ?? null,
        'annee' => $u['annee'] ?? null,
        'annee_universitaire' => $u['annee_universitaire'] ?? null,

        'role' => $u['role'],
        'password' => Hash::make($u['password']),
        'bureau_id' => $u['bureau_id'] ?? null,

    ]);
}
    }
}
?>