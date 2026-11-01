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
        $bundlePrice = $booking->bundle ? (float) $booking->bundle->price : 0.0;
        $slots = $booking->slots_count ?: 1;
        $minOutcome = ($bundlePrice * $slots) * 0.5;

        $request->validate([
            'status' => 'required|in:accepted,declined,payment,pending',
            'custom_price' => 'nullable|numeric|min:0',
            'outcome' => [
                'nullable',
                'numeric',
                function ($attribute, $value, $fail) use ($minOutcome) {
                    if ($value !== null && (float) $value < $minOutcome) {
                        $fail("The outcome cannot be below 50% of the bundle price (Minimum required: Rp " . number_format($minOutcome, 0, ',', '.') . ").");
                    }
                },
            ],
        ]);

        $updateData = [
            'status' => $request->status,
        ];

        if ($request->filled('custom_price')) {
            $customPrice = (float) $request->custom_price;
            $updateData['custom_price'] = $customPrice;
            if ($booking->transaction) {
                $booking->transaction->update(['nominal' => $customPrice]);
            }
        }

        if ($request->filled('outcome')) {
            $updateData['outcome'] = (float) $request->outcome;
        }

        $booking->update($updateData);

        $msg = "Booking status updated to {$request->status}.";
        if ($request->filled('custom_price')) {
            $msg .= " Deal price: Rp " . number_format((float) $request->custom_price, 0, ',', '.') . ".";
        }
        if ($request->filled('outcome')) {
            $msg .= " Operational cost / outcome: Rp " . number_format((float) $request->outcome, 0, ',', '.') . ".";
        }

        return back()->with('message', $msg);
    }
}
