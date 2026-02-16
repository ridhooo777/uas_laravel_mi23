<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

class PublicController extends Controller
{
    public function catalog()
    {
        $products = Product::all();
        return view('public.catalog', compact('products'));
    }

    public function about()
    {
        return view('public.about');
    }
}
