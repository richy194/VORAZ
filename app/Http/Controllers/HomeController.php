<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        return view('services');
    }

    /**
     * Muestra el catálogo de hamburguesas
     */
    public function catalogo()
    {
        $hamburguesas = [
            [
                'id' => 1,
                'nombre' => 'Clásica Vegana',
                'descripcion' => 'Nuestra hamburguesa signature con carne de lentejas, lechuga, tomate y salsa especial',
                'precio' => 8.99,
                'ingredientes' => ['Carne de lentejas', 'Lechuga', 'Tomate', 'Cebolla', 'Salsa especial'],
                'imagen' => '1.jpg', // Solo el nombre del archivo
                'destacada' => true
            ],
            [
                'id' => 2,
                'nombre' => 'Doble Voraz',
                'descripcion' => 'Doble carne de lentejas con queso vegano, bacon de soja y cebolla caramelizada',
                'precio' => 12.99,
                'ingredientes' => ['Doble carne de lentejas', 'Queso vegano', 'Bacon de soja', 'Cebolla caramelizada'],
                'imagen' => '2.jpg', // Solo el nombre del archivo
                'destacada' => true
            ],
            [
                'id' => 3,
                'nombre' => 'Picante Mexicana',
                'descripcion' => 'Carne de frijoles negros con guacamole, jalapeños y salsa picante casera',
                'precio' => 10.99,
                'ingredientes' => ['Carne de frijoles negros', 'Guacamole', 'Jalapeños', 'Salsa picante'],
                'imagen' => '3.jpg',
                'destacada' => false
            ],
            [
                'id' => 4,
                'nombre' => 'Mediterránea',
                'descripcion' => 'Hamburguesa de garbanzos con pesto, rúcula y tomates secos',
                'precio' => 9.99,
                'ingredientes' => ['Carne de garbanzos', 'Pesto vegano', 'Rúcula', 'Tomates secos'],
                'imagen' => '4.jpg',
                'destacada' => false
            ],
            [
                'id' => 5,
                'nombre' => 'BBQ Crispy',
                'descripcion' => 'Carne de soja texturizada con salsa BBQ, aros de cebolla y coleslaw',
                'precio' => 11.99,
                'ingredientes' => ['Carne de soja', 'Salsa BBQ', 'Aros de cebolla', 'Coleslaw'],
                'imagen' => '5.jpg',
                'destacada' => true
            ],
            [
                'id' => 6,
                'nombre' => 'Trufa Deluxe',
                'descripcion' => 'Carne de champiñones con salsa de trufa, cebolla crispy y rúcula',
                'precio' => 13.99,
                'ingredientes' => ['Carne de champiñones', 'Salsa de trufa', 'Cebolla crispy', 'Rúcula'],
                'imagen' => '6.jpg',
                'destacada' => false
            ]
        ];
    
        return view('catalogo', compact('hamburguesas'));
    }
}