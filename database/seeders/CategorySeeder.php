<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    // Crea las categorías iniciales (si no existen ya)
    public function run(): void
    {
        $categorias = ['Medio ambiente', 'Animales', 'Educación', 'Salud', 'Derechos humanos'];

        foreach ($categorias as $nombre) {
            Category::firstOrCreate(['name' => $nombre]);
        }
    }
}
