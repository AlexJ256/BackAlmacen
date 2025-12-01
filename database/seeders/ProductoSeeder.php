<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = [
            [
                "nombre"=> "Coca-Cola 500ml",
                "precio"=> 1000,
                "proveedor"=> "Coca-Cola inc.",
                "stock"=>30,
                "tipo"=> "Bebida",
                "imagen"=> "https=>//www.coca-cola.com/content/dam/onexp/cl/es/brands/coca-cola/General-Card-Coca-Cola-Original.jpg/width1960.jpg"
            ],

            [
                "nombre"=> "Sprite 500ml",
                "precio"=> 1000,
                "proveedor"=> "Coca-Cola inc.",
                "stock"=>60,
                "tipo"=> "Bebida",
                "imagen"=> "https=>//www.coca-cola.com/content/dam/onexp/bo/es/brands/sprite/new/sprite-bo.jpg/width1960.jpg"
            ],

            [
                "nombre"=> "Sprite Sin Azúcar 500ml",
                "precio"=> 1000,
                "proveedor"=> "Coca-Cola inc.",
                "stock"=>50,
                "tipo"=> "Bebida",
                "imagen"=> "https=>//www.coca-cola.com/content/dam/onexp/bo/es/brands/sprite/new/sprite-sin-azucares-bo.jpg/width1960.jpg"
            ],

            [
                "nombre"=> "Sprite Sin Azúcar 2L",
                "precio"=> 2500,
                "proveedor"=> "Coca-Cola inc.",
                "stock"=>80,
                "tipo"=> "Bebida",
                "imagen"=> "https=>//www.coca-cola.com/content/dam/onexp/bo/es/brands/sprite/new/sprite_sin_azucar_2l.jpg/width1960.jpg"
            ],
            [
                "nombre"=> "Pepsi 500ml",
                "precio"=> 900,
                "proveedor"=> "PepsiCo",
                "stock"=>20,
                "tipo"=> "Bebida",
                "imagen"=> "https://upload.wikimedia.org/wikipedia/commons/thumb/6/68/Pepsi_2023.svg/900px-Pepsi_2023.svg.png?20240325134818"
            ],
        ];

        DB::table('productos')->insert($productos);
    }
}
