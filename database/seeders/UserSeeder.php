<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    public function run(): void
    {

        $json = File::get(base_path('database/seeders/users.json'));
        $users = json_decode($json, true);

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
                'role' => $u['role'],
                'password' => Hash::make($u['password']),
                'bureau_id' => $u['bureau_id'] ?? null,
            ]);
        }
    }
}
?>