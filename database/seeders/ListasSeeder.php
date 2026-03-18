<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ListasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Import Supervisors to Users table
        $supervisoresPath = storage_path('app/imports/supervisores.json');
        if (File::exists($supervisoresPath)) {
            $supervisores = json_decode(File::get($supervisoresPath), true);
            foreach ($supervisores as $sup) {
                \App\Models\User::updateOrCreate(
                    ['email' => strtolower(str_replace(' ', '.', $sup['name'])) . '@empresa.com'],
                    [
                        'name' => $sup['name'],
                        'alias' => $sup['alias'],
                        'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                        'is_supervisor' => true
                    ]
                );
            }
        }

        // Import Listas
        $listasPath = storage_path('app/imports/listas.json');
        if (File::exists($listasPath)) {
            $listas = json_decode(File::get($listasPath), true);
            foreach ($listas as $data) {
                \Illuminate\Support\Facades\DB::table('listas')->insert($data);
            }
        }
    }
}
