<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        Producto::create([
            'nombre' => 'Laptop',
            'descripcion' => 'Laptop Gamer',
            'precio' => 15000,
            'stock' => 10
        ]);

        Producto::create([
            'nombre' => 'Mouse',
            'descripcion' => 'Mouse RGB',
            'precio' => 500,
            'stock' => 25
        ]);
    }
}
