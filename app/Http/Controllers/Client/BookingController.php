<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TourBundle;
use App\Models\Transaction;
use Auth;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function callDatabase()
    {
        $bundles = TourBundle::with('destinations')->get();
        $bookings = Booking::with('bundle.destinations')
            ->where('user_id', Auth::id())
            ->get();
        return [$bundles, $bookings];
    }


    public function index(Request $request)
    {
        $search = $request->query('search');
        $bundles = TourBundle::with('destinations')->get();
        $bookings = Booking::with('bundle.destinations')
            ->where('user_id', Auth::id())
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('bundle', function ($b) use ($search) {
                            $b->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->get();

        return view("client.booking", compact('bookings', 'bundles'));
    }

    public function packagesIndex(Request $request)
    {
        $search = $request->query('search');
        $bundles = TourBundle::with('destinations')
            ->has('destinations', '>', 1)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('destinations', function ($d) use ($search) {
                            $d->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->get();

        return view("pages.packages.index", compact('bundles'));
    }

    public function toursIndex(Request $request)
    {
        $search = $request->query('search');
        $tours = TourBundle::with([
            'destinations.tourBundles' => function ($query) {
                $query->has('destinations', '>', 1)->with('destinations');
            }
        ])
        ->has('destinations', '=', 1)
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('destinations', function ($d) use ($search) {
                        $d->where('name', 'like', "%{$search}%")
                            ->orWhere('address', 'like', "%{$search}%");
                    });
            });
        })
        ->get();

        return view("pages.tours.index", compact('tours'));
    }

    public function store(Request $request)
    {
        $bundle = TourBundle::with('destinations')->findOrFail($request->bundle_id);
        $maxSlots = $bundle->slot !== null ? max(1, (int) $bundle->slot) : 99;

        $validated = $request->validate([
            'bundle_id' => ['required', 'integer', 'exists:tour_bundles,id'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'date' => ['required', 'date'],
            'slots_count' => ['required', 'integer', 'min:1', 'max:' . $maxSlots],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'string', 'max:50'],
            'payment_action' => ['nullable', 'string', 'in:pay_now,pay_later'],
        ]);

        $slots = (int) $validated['slots_count'];

        if ($bundle->slot !== null && $bundle->slot < $slots) {
            return back()->withErrors(['slots_count' => "Not enough slots available. Only {$bundle->slot} slot(s) left."])->withInput();
        }

        $discountAmount = $bundle->calculateDiscount($slots);
        $finalNominal = ($bundle->price * $slots) - $discountAmount;
        $outcome = max($bundle->calculateOutcome($slots), ($bundle->price * $slots) * 0.5);
        $isPayNow = ($request->input('payment_action', 'pay_now') === 'pay_now');
        $transactionId = 'TR-' . strtoupper(Str::random(10));

        DB::transaction(function () use ($validated, $bundle, $slots, $discountAmount, $finalNominal, $outcome, $isPayNow, $transactionId) {
            if ($isPayNow) {
                Transaction::create([
                    'id' => $transactionId,
                    'user_id' => Auth::id(),
                    'payment' => $validated['payment_method'],
                    'nominal' => $finalNominal,
                    'transaction_date' => now(),
                    'status' => 'success',
                ]);

                if ($bundle->slot !== null) {
                    $bundle->decrement('slot', $slots);
                }
            }

            Booking::create([
                'user_id' => Auth::id(),
                'bundle_id' => $bundle->id,
                'name' => $validated['name'],
                'phone' => $validated['phone'] ?? null,
                'date' => $validated['date'],
                'slots_count' => $slots,
                'discount_amount' => $discountAmount,
                'outcome' => $outcome,
                'notes' => $validated['notes'] ?? null,
                'status' => $isPayNow ? 'pending' : 'payment',
                'transaction_id' => $isPayNow ? $transactionId : null,
            ]);
        });

        $message = $isPayNow
            ? 'Booking and payment submitted successfully! Your reservation is awaiting admin confirmation.'
            : 'Booking reserved! Please complete your payment from your booking dashboard.';

        return redirect()->route('client.booking')->with('message', $message);
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'payment_method' => 'required|string',
        ]);

        $bundle = $booking->bundle;
        $slots = $booking->slots_count ?: 1;

        if ($bundle && $bundle->slot !== null && $bundle->slot < $slots) {
            return back()->with('error', 'Sorry, slots are no longer available for this package.');
        }

        $price = $booking->effective_price;
        $transactionId = 'TR-' . strtoupper(Str::random(10));

        DB::transaction(function () use ($booking, $bundle, $slots, $price, $transactionId, $request) {
            Transaction::create([
                'id' => $transactionId,
                'user_id' => Auth::id(),
                'payment' => $request->payment_method,
                'nominal' => $price,
                'transaction_date' => now(),
                'status' => 'success',
            ]);

            if ($bundle && $bundle->slot !== null) {
                $bundle->decrement('slot', $slots);
            }

            $updateData = [
                'status' => 'pending',
                'transaction_id' => $transactionId,
            ];

            if ((!$booking->outcome || $booking->outcome < (($bundle->price * $slots) * 0.5)) && $bundle) {
                $updateData['outcome'] = max($bundle->calculateOutcome($slots), ($bundle->price * $slots) * 0.5);
            }

            $booking->update($updateData);
        });

        return redirect()->route('client.booking')->with('message', 'Payment confirmed successfully! Awaiting admin verification.');
    }

    public function destroy(Booking $booking, $id)
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);
        $booking->delete();

        return back()->with('message', 'Booking deleted successfully');
    }
}
