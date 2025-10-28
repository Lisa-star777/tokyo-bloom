<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Данные для главной страницы
        $categories = [
            [
                'id' => 1,
                'name' => 'Букеты',
                'image' => '/images/categories/bouquets.jpg',
                'slug' => 'bouquets'
            ],
            [
                'id' => 2, 
                'name' => 'Подарки',
                'image' => '/images/categories/gifts.jpg',
                'slug' => 'gifts'
            ],
            [
                'id' => 3,
                'name' => 'Цветы в коробках',
                'image' => '/images/categories/boxed-flowers.jpg',
                'slug' => 'boxed-flowers'
            ]  // ← Исправлено: была } вместо ]
        ];

        $popularProducts = [
            [
                'id' => 1,
                'name' => 'Сакура мечты',
                'price' => 4500,
                'image' => '/images/products/sakura.jpg',
                'category' => 'Букеты'
            ],
            [
                'id' => 2,
                'name' => 'Лотос гармонии', 
                'price' => 5200,
                'image' => '/images/products/lotos.jpg',
                'category' => 'Букеты'
            ],
            [
                'id' => 3,
                'name' => 'Хризантема вечности',
                'price' => 3800,
                'image' => '/images/products/chrysanthemum.jpg',
                'category' => 'Цветы в коробках'
            ],
            [
                'id' => 4,
                'name' => 'Бонсай мудрости',
                'price' => 8900,
                'image' => '/images/products/bonsai.jpg',
                'category' => 'Подарки'
            ]
        ];

        return view('home.index', compact('categories', 'popularProducts'));
    }
}