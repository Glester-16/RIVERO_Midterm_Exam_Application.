<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Upgraded array featuring image URLs
        $animeProducts = [
            [
                'name' => 'Uchiha Sasuke Chidori Figure',
                'category' => 'Figure',
                'price' => '₱2,500',
                // Using placeholder images for demo purposes
                'image' => 'images/Sasuke.jpg'
            ],
            [
                'name' => 'Thousand Sunny Ship Model',
                'category' => 'Model',
                'price' => '₱1,800',
                'image' => 'https://placehold.co/400x300/e65100/FFFFFF?text=Thousand+Sunny'
            ],
            [
                'name' => 'Roronoa Zoro Metal Katana',
                'category' => 'Prop',
                'price' => '₱4,200',
                'image' => 'https://placehold.co/400x300/1b5e20/FFFFFF?text=Zoro+Katana'
            ],
            [
                'name' => 'Akatsuki Cloud Neon Sign',
                'category' => 'Decor',
                'price' => '₱1,200',
                'image' => 'https://placehold.co/400x300/b71c1c/FFFFFF?text=Akatsuki+Neon'
            ],
            [
                'name' => 'Straw Hat Crew Wanted Posters',
                'category' => 'Poster',
                'price' => '₱450',
                'image' => 'https://placehold.co/400x300/5d4037/FFFFFF?text=Wanted+Posters'
            ],
            [
                'name' => 'Ghost of Tsushima Jin Sakai Figma',
                'category' => 'Figure',
                'price' => '₱3,100',
                'image' => 'https://placehold.co/400x300/263238/FFFFFF?text=Jin+Sakai+Figma'
            ],
            [
                'name' => 'Gomu Gomu no Mi Devil Fruit Lamp',
                'category' => 'Decor',
                'price' => '₱1,500',
                'image' => 'https://placehold.co/400x300/6a1b9a/FFFFFF?text=Devil+Fruit+Lamp'
            ],
            [
                'name' => 'Hidden Leaf Village Headband',
                'category' => 'Apparel',
                'price' => '₱350',
                'image' => 'https://placehold.co/400x300/212121/FFFFFF?text=Konoha+Headband'
            ],
        ];

        return view('products', ['products' => $animeProducts]);
    }
}