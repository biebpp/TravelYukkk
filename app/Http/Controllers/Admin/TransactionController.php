<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $transactions = Transaction::with('user.bookings.bundle')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%")
                      ->orWhere('payment', 'like', "%{$search}%")
                      ->orWhere('status', 'like', "%{$search}%")
                      ->orWhere('nominal', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($u) use ($search) {
                          $u->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->get();

        $transactions->transform(function ($transaction) {
            if ($transaction->user && $transaction->user->bookings->isNotEmpty()) {
                $matchedBooking = $transaction->user->bookings->firstWhere('transaction_id', $transaction->id);

                if (!$matchedBooking) {
                    $matchedBooking = $transaction->user->bookings
                        ->where('user_id', $transaction->user_id)
                        ->sortBy(function ($booking) use ($transaction) {
                            return abs(strtotime($booking->created_at) - strtotime($transaction->created_at));
                        })
                        ->first();
                }

                $transaction->bundle_name = $matchedBooking?->bundle?->name ?? 'N/A';
                $transaction->outcome = (float) ($matchedBooking?->outcome ?? 0);
            } else {
                $transaction->bundle_name = 'N/A';
                $transaction->outcome = 0.0;
            }

            $transaction->profit = (float) $transaction->nominal - (float) $transaction->outcome;

            return $transaction;
        });

        $users = User::all();
        $total = (float) $transactions->sum('nominal');
        $outcome = (float) $transactions->sum('outcome');
        $profit = $total - $outcome;

        return view("admin.transaction.dashboard", compact('transactions', 'users', 'total', 'outcome', 'profit'));
    }
}
