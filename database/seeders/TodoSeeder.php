<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Todo;
class TodoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Todo::create([
            'task' => 'Apprendre Laravel',
            'priority' => 'Haute',
            'statut' => 'En cours',
            'delai' => '2026-02-10',
        ]);
    }
}
