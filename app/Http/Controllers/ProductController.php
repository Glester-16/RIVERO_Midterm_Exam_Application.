<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Your Anime Theme Products Array
        $animeProducts = ['Naruto Shippuden Figure', 'One Piece Manga Vol. 100', 'Death Note Notebook', 'Attack on Titan Jacket'];

        return view('products', ['products' => $animeProducts]);
    }
}