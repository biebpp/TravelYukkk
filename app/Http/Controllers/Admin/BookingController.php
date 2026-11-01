<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TourBundle;
use DB;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $bundles = TourBundle::with('destinations')->get();
        $bookings = Booking::with(['bundle', 'user'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('status', 'like', "%{$search}%")
                      ->orWhereHas('bundle', function ($b) use ($search) {
                          $b->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('user', function ($u) use ($search) {
                          $u->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->get();
        
        return view("admin.booking.dashboard", compact('bookings', 'bundles'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:accepted,declined',
        ]);

        $booking->update([
            'status' => $request->status,
        ]);

        return back()->with('message', "Booking status updated to {$request->status}.");
    }
}
