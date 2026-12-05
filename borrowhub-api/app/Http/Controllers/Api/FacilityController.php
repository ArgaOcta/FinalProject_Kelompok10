<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $query = Facility::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('room_code', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        return response()->json([
            'success' => true,
            'data'    => $query->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_code'   => 'required|string|max:50|unique:facilities,room_code',
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'capacity'    => 'required|integer|min:1',
            'location'    => 'required|string|max:255',
            'status'      => 'required|in:available,maintenance,closed',
        ]);

        $facility = Facility::create($validated)->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Data fasilitas ruangan berhasil ditambahkan.',
            'data'    => $facility,
        ], 201);
    }

    public function show(Facility $facility)
    {
        return response()->json([
            'success' => true,
            'data'    => $facility->load('category'),
        ]);
    }

    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'room_code'   => 'required|string|max:50|unique:facilities,room_code,' . $facility->id,
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'capacity'    => 'required|integer|min:1',
            'location'    => 'required|string|max:255',
            'status'      => 'required|in:available,maintenance,closed',
        ]);

        $facility->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data fasilitas ruangan berhasil diperbarui.',
            'data'    => $facility->load('category'),
        ]);
    }

    public function destroy(Facility $facility)
    {
        if ($facility->bookings()->whereIn('status', ['pending', 'approved'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Fasilitas tidak dapat dihapus karena masih memiliki jadwal booking aktif.',
            ], 422);
        }

        $facility->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data fasilitas ruangan berhasil dihapus.',
        ]);
    }
}
