<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Kategori;


class CategoryController extends Controller
{
    public function index()
    {
        $categories = Kategori::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:50'
        ]);

        Kategori::create($request->all());

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $category = Kategori::findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus');
    }
}
