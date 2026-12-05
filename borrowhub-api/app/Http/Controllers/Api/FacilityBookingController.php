<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\FacilityBooking;
use Illuminate\Http\Request;

class FacilityBookingController extends Controller
{
    public function index(Request $request)
    {
        $query = FacilityBooking::with(['user', 'facility.category', 'approver']);

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('facility_id')) {
            $query->where('facility_id', $request->facility_id);
        }

        return response()->json([
            'success' => true,
            'data'    => $query->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'facility_id' => 'required|exists:facilities,id',
            'start_time'  => 'required|date',
            'end_time'    => 'required|date|after:start_time',
            'purpose'     => 'required|string',
        ]);

        $facility = Facility::findOrFail($validated['facility_id']);

        if ($facility->status !== 'available') {
            return response()->json([
                'success' => false,
                'message' => 'Fasilitas ruangan sedang tidak tersedia (maintenance/closed).',
            ], 422);
        }

        $hasConflict = FacilityBooking::where('facility_id', $validated['facility_id'])
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($query) use ($validated) {
                $query->where('start_time', '<', $validated['end_time'])
                      ->where('end_time', '>', $validated['start_time']);
            })
            ->exists();

        if ($hasConflict) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal bentrok! Ruangan sudah dipesan pada rentang waktu tersebut.',
            ], 422);
        }

        $booking = FacilityBooking::create([
            'user_id'     => $request->user()->id,
            'facility_id' => $validated['facility_id'],
            'start_time'  => $validated['start_time'],
            'end_time'    => $validated['end_time'],
            'purpose'     => $validated['purpose'],
            'status'      => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan booking ruangan berhasil dikirim dan menunggu persetujuan Admin.',
            'data'    => $booking->load(['user', 'facility']),
        ], 201);
    }

    public function show(Request $request, FacilityBooking $facilityBooking)
    {
        if ($request->user()->role !== 'admin' && $facilityBooking->user_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'data'    => $facilityBooking->load(['user', 'facility.category', 'approver']),
        ]);
    }

    public function approve(Request $request, FacilityBooking $facilityBooking)
    {
        if ($facilityBooking->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya booking berstatus pending yang dapat disetujui.',
            ], 422);
        }

        $conflictApproved = FacilityBooking::where('facility_id', $facilityBooking->facility_id)
            ->where('id', '!=', $facilityBooking->id)
            ->where('status', 'approved')
            ->where(function ($query) use ($facilityBooking) {
                $query->where('start_time', '<', $facilityBooking->end_time)
                      ->where('end_time', '>', $facilityBooking->start_time);
            })
            ->exists();

        if ($conflictApproved) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyetujui: sudah ada jadwal lain yang disetujui pada waktu tersebut.',
            ], 422);
        }

        $facilityBooking->update([
            'status'      => 'approved',
            'approved_by' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking fasilitas ruangan berhasil disetujui.',
            'data'    => $facilityBooking->load(['user', 'facility', 'approver']),
        ]);
    }

    public function reject(Request $request, FacilityBooking $facilityBooking)
    {
        if ($facilityBooking->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya booking berstatus pending yang dapat ditolak.',
            ], 422);
        }

        $facilityBooking->update([
            'status'      => 'rejected',
            'approved_by' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan booking fasilitas ruangan ditolak.',
            'data'    => $facilityBooking->load(['user', 'facility', 'approver']),
        ]);
    }

    public function complete(FacilityBooking $facilityBooking)
    {
        if ($facilityBooking->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya booking berstatus approved yang dapat ditandai selesai.',
            ], 422);
        }

        $facilityBooking->update(['status' => 'completed']);

        return response()->json([
            'success' => true,
            'message' => 'Status booking diperbarui menjadi selesai (completed).',
            'data'    => $facilityBooking,
        ]);
    }

    public function cancel(Request $request, FacilityBooking $facilityBooking)
    {
        if ($request->user()->role !== 'admin' && $facilityBooking->user_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if (!in_array($facilityBooking->status, ['pending', 'approved'])) {
            return response()->json([
                'success' => false,
                'message' => 'Booking ini sudah tidak dapat dibatalkan.',
            ], 422);
        }

        $facilityBooking->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Booking ruangan berhasil dibatalkan.',
            'data'    => $facilityBooking,
        ]);
    }
}
