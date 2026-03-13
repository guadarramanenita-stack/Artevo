<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;


class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'MOCHILAS', 'imagen' => 'images/models/portada.jpg'],
            ['nombre' => 'TERMOS', 'imagen' => 'images/termos/PORTADA.jpg'],
            ['nombre' => 'BOLSAS', 'imagen' => 'images/bolsas/Bolsas_2.jpg'],
            ['nombre' => 'BOLIGRAFOS', 'imagen' => 'images/boligrafos/boligrafos_5.jpg'],
            ['nombre' => 'LIBRETAS Y CARPETAS', 'imagen' => 'images/libretas y carpetas/libretas_3.jpg'],
            ['nombre' => 'HERRAMIENTAS', 'imagen' => 'images/herramientas/herramientas_4.jpg'],
            ['nombre' => 'HIELERAS Y LONCHERAS', 'imagen' => 'images/hieleras y loncheras/Hieleras_2.jpg'],
            ['nombre' => 'GORRAS Y SOMBREROS', 'imagen' => 'images/gorras y sombreros/gorras-y-sombreros_1.jpg'],
            ['nombre' => 'USB', 'imagen' => 'images/usb/usb_3.jpg'],
            ['nombre' => 'CILINDROS DE PLASTICO', 'imagen' => 'images/cilindricos/cilindros_3.jpg'],
            ['nombre' => 'MALETAS', 'imagen' => 'images/maletas/maletas_2.jpg'],
            ['nombre' => 'BOCINAS', 'imagen' => 'images/bocinas/audio_1.jpg'],
            ['nombre' => 'PRENDAS', 'imagen' => 'images/prendas/latinmafia.jpg'],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}