<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Category;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('category')->paginate(10);
        return view('admin.barang.index', compact('barangs'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.barang.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|unique:barangs',
            'nama_barang' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'new_category' => 'nullable|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'deskripsi' => 'nullable',
        ]);
        $categoryId = $request->category_id;

        if ($request->filled('new_category')) {
            $category = Category::firstOrCreate(
                ['name' => $request->new_category] 
            );
            $categoryId = $category->id;
        }

        if (!$categoryId) {
            return back()->withErrors(['category_id' => 'Harap pilih kategori atau buat kategori baru.'])->withInput();
        }

        Barang::create([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'category_id' => $categoryId,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'stok_minimum' => $request->stok_minimum,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $categories = Category::all();
        return view('admin.barang.edit', compact('barang', 'categories'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required',
            'category_id' => 'required|exists:categories,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'deskripsi' => 'nullable',
        ]);

        $barang->update($validated);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $barangs = Barang::where('nama_barang', 'like', '%' . $query . '%')
            ->orWhere('kode_barang', 'like', '%' . $query . '%')
            ->get();

        return response()->json($barangs);
    }
}