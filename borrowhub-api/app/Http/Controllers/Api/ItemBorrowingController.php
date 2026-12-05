<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\ItemBorrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemBorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = ItemBorrowing::with(['user', 'item.category', 'approver']);

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json([
            'success' => true,
            'data'    => $query->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id'              => 'required|exists:items,id',
            'quantity'             => 'required|integer|min:1',
            'borrow_date'          => 'required|date',
            'expected_return_date' => 'required|date|after_or_equal:borrow_date',
            'notes'                => 'nullable|string',
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if ($item->condition !== 'good') {
            return response()->json([
                'success' => false,
                'message' => 'Barang sedang dalam kondisi rusak atau perawatan sehingga tidak dapat dipinjam.',
            ], 422);
        }

        if ($item->available_quantity < $validated['quantity']) {
            return response()->json([
                'success' => false,
                'message' => "Stok tidak mencukupi. Tersedia hanya {$item->available_quantity} unit.",
            ], 422);
        }

        $borrowing = ItemBorrowing::create([
            'user_id'              => $request->user()->id,
            'item_id'              => $validated['item_id'],
            'quantity'             => $validated['quantity'],
            'borrow_date'          => $validated['borrow_date'],
            'expected_return_date' => $validated['expected_return_date'],
            'notes'                => $validated['notes'] ?? null,
            'status'               => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan peminjaman barang berhasil dikirim dan menunggu persetujuan Admin.',
            'data'    => $borrowing->load(['user', 'item']),
        ], 201);
    }

    public function show(Request $request, ItemBorrowing $itemBorrowing)
    {
        if ($request->user()->role !== 'admin' && $itemBorrowing->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data'    => $itemBorrowing->load(['user', 'item.category', 'approver']),
        ]);
    }

    public function approve(Request $request, ItemBorrowing $itemBorrowing)
    {
        if ($itemBorrowing->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pengajuan berstatus pending yang dapat disetujui.',
            ], 422);
        }

        return DB::transaction(function () use ($request, $itemBorrowing) {
            $item = Item::lockForUpdate()->findOrFail($itemBorrowing->item_id);

            if ($item->available_quantity < $itemBorrowing->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tersedia saat ini tidak mencukupi untuk menyetujui pengajuan ini.',
                ], 422);
            }

            $item->decrement('available_quantity', $itemBorrowing->quantity);

            $itemBorrowing->update([
                'status'      => 'approved',
                'approved_by' => $request->user()->id,
                'notes'       => $request->input('notes', $itemBorrowing->notes),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Peminjaman barang disetujui dan stok tersedia telah dikurangi.',
                'data'    => $itemBorrowing->load(['user', 'item', 'approver']),
            ]);
        });
    }

    public function reject(Request $request, ItemBorrowing $itemBorrowing)
    {
        if ($itemBorrowing->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pengajuan berstatus pending yang dapat ditolak.',
            ], 422);
        }

        $itemBorrowing->update([
            'status'      => 'rejected',
            'approved_by' => $request->user()->id,
            'notes'       => $request->input('notes', $itemBorrowing->notes),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan peminjaman barang ditolak.',
            'data'    => $itemBorrowing->load(['user', 'item', 'approver']),
        ]);
    }

    public function returnItem(Request $request, ItemBorrowing $itemBorrowing)
    {
        if (!in_array($itemBorrowing->status, ['approved', 'borrowed', 'overdue'])) {
            return response()->json([
                'success' => false,
                'message' => 'Status peminjaman ini tidak valid untuk proses pengembalian.',
            ], 422);
        }

        return DB::transaction(function () use ($request, $itemBorrowing) {
            $item = Item::lockForUpdate()->findOrFail($itemBorrowing->item_id);
            $item->increment('available_quantity', $itemBorrowing->quantity);

            $itemBorrowing->update([
                'status'             => 'returned',
                'actual_return_date' => now(),
                'notes'              => $request->input('notes', $itemBorrowing->notes),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengembalian barang terverifikasi dan stok tersedia telah dipulihkan.',
                'data'    => $itemBorrowing->load(['user', 'item', 'approver']),
            ]);
        });
    }
}
