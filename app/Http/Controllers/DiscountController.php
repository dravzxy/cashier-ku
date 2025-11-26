<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Discount;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function index()
    {
        $discounts = Discount::with('category')->paginate(10);
        return view('admin.discounts.index', compact('discounts'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.discounts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_diskon' => 'required|string',
            'persentase' => 'required|numeric|min:0|max:100',
            'min_pembelian' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'is_global' => 'boolean',
        ]);

        $validated['is_global'] = $request->has('is_global');

        Discount::create($validated);

        return redirect()->route('admin.discounts.index')->with('success', 'Diskon berhasil ditambahkan.');
    }

    public function edit(Discount $discount)
    {
        $categories = Category::all();
        return view('admin.discounts.edit', compact('discount', 'categories'));
    }

    public function update(Request $request, Discount $discount)
    {
        $validated = $request->validate([
            'nama_diskon' => 'required|string',
            'persentase' => 'required|numeric|min:0|max:100',
            'min_pembelian' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'is_global' => 'boolean',
        ]);

        $validated['is_global'] = $request->has('is_global');

        $discount->update($validated);

        return redirect()->route('admin.discounts.index')->with('success', 'Diskon berhasil diperbarui.');
    }

    public function destroy(Discount $discount)
    {
        $discount->delete();
        return redirect()->route('admin.discounts.index')->with('success', 'Diskon berhasil dihapus.');
    }
}