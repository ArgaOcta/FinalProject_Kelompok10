<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id',$request->category_id);
        }

        if ($request->filled('condition')) {
            $query->where('condition',$request->condition);
        }

        if ($request->filled('search')) {
            $search =$request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "\%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%");
            });
        }

        return response()->json([
            'success' => true,
            'data'    => $query->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'item_code'          => 'required|string|max:50|unique:items,item_code',
            'name'               => 'required|string|max:255',
            'category_id'        => 'required|exists:categories,id',
            'total_quantity'     => 'required|integer|min:0',
            'available_quantity' => 'nullable|integer|min:0|lte:total_quantity',
            'condition'          => 'required|in:good,damaged,maintenance',
        ]);

        $validated['available_quantity'] = $validated['available_quantity'] ?? $validated['total_quantity'];

        $item = Item::create($validated)->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil ditambahkan.',
            'data'    => $item,
        ], 201);
    }

    public function show(Item $item)
    {
        return response()->json([
            'success' => true,
            'data'    => $item->load('category'),
        ]);
    }

    public function update(Request $request, Item$item)
    {
        $validated =$request->validate([
            'item_code'          => 'required|string|max:50|unique:items,item_code,' . $item->id,
            'name'               => 'required|string|max:255',
            'category_id'        => 'required|exists:categories,id',
            'total_quantity'     => 'required|integer|min:0',
            'available_quantity' => 'required|integer|min:0|lte:total_quantity',
            'condition'          => 'required|in:good,damaged,maintenance',
        ]);

        $item->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil diperbarui.',
            'data'    => $item->load('category'),
        ]);
    }

    public function destroy(Item $item)
    {
        if ($item->borrowings()->whereIn('status', ['pending', 'approved', 'borrowed'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak dapat dihapus karena masih ada transaksi peminjaman aktif.',
            ], 422);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil dihapus.',
        ]);
    }
}
