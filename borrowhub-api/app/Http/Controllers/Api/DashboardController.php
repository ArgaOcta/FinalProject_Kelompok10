<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\FacilityBooking;
use App\Models\Item;
use App\Models\ItemBorrowing;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user =$request->user();

        if ($user->role === 'admin') {
            return response()->json([
                'success' => true,
                'data'    => [
                    'total_items'              => Item::count(),
                    'total_available_items'    => Item::sum('available_quantity'),
                    'total_facilities'         => Facility::count(),
                    'available_facilities'     => Facility::where('status', 'available')->count(),
                    'pending_item_borrowings'  => ItemBorrowing::where('status', 'pending')->count(),
                    'active_item_borrowings'   => ItemBorrowing::whereIn('status', ['approved', 'borrowed'])->count(),
                    'pending_facility_bookings'=> FacilityBooking::where('status', 'pending')->count(),
                    'active_facility_bookings' => FacilityBooking::where('status', 'approved')->count(),
                    'total_peminjam'           => User::where('role', 'peminjam')->count(),
                ],
            ]);
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'my_pending_borrowings'  => ItemBorrowing::where('user_id', $user->id)->where('status', 'pending')->count(),
                'my_active_borrowings'   => ItemBorrowing::where('user_id', $user->id)->whereIn('status', ['approved', 'borrowed'])->count(),
                'my_pending_bookings'    => FacilityBooking::where('user_id', $user->id)->where('status', 'pending')->count(),
                'my_approved_bookings'   => FacilityBooking::where('user_id', $user->id)->where('status', 'approved')->count(),
            ],
        ]);
    }
}
