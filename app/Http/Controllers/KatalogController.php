<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Memanggil Model Product (Dapur kita)

class KatalogController extends Controller
{
    public function index()
    {
        // Menyuruh pelayan mengambil SEMUA data dari tabel products
        $produk = Product::all(); 

        // Mengirim data tersebut ke halaman (view) bernama 'katalog'
        return view('katalog', compact('produk'));
    }
}