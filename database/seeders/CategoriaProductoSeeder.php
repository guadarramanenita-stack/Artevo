<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaProductoSeeder extends Seeder
{
    public function run(): void
    {
        // Inserta categorías
        $categorias = [
            'Prendas', 'Mochilas', 'Bocinas', 'Termos', 'Bolsas', 'Bolígrafos', 
            'Libretas', 'Carpetas', 'Herramientas', 'Hieleras y loncheras', 
            'Gorras y sombreros', 'USB', 'Cilindros de plástico', 'Maletas'
        ];

        foreach ($categorias as $cat) {
            DB::table('categorias')->insert([
                'nombre' => $cat,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Inserta productos de ejemplo
        DB::table('productos')->insert([
            [
                'nombre' => 'Pack 2 Conjunto de Pijama (Cars)',
                'descripcion' => 'Rayo McQueen y Sally (Dúo Match)',
                'precio' => 550.00,
                'categoria_id' => 13, // ID de prendas
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Sudadera Hoodie Rels B',
                'descripcion' => 'Rayo McQueen y Sally (Dúo Match)',
                'precio' => 690.00,
                'categoria_id' => 13, 
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Playera LATIN MAFIA',
                'descripcion' => 'Edición "Se Fue La Luz" Aesthetic Streetwear',
                'precio' => 280.00,
                'categoria_id' => 13, 
                'created_at' => now(),
                'updated_at' => now()
            ],
           
            [
                'nombre' => 'Stanley Quencher H2.0 Vaso',
                'descripcion' => 'Mantiene la bebida caliente por 12h',
                'precio' => 266.33,
                'categoria_id' => 2, // ID de Termos
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}