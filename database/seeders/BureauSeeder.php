<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bureau;

class BureauSeeder extends Seeder
{
    public function run(): void
    {
        Bureau::create([ 'name' => 'progress']);
        Bureau::create([ 'name' => 'scolarite']);
        Bureau::create([ 'name' => 'A15']);
        Bureau::create(['name' => 'vice-chef']);
        Bureau::create([ 'name' => '2vice-chef']);
        Bureau::create([ 'name' => 'secrétariat']);
    }
}