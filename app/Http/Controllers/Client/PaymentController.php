<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TourBundle;
use Auth;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(TourBundle $bundle)
    {
        $bundle->load([
            'destinations.tourBundles' => function ($query) use ($bundle) {
                $query->where('tour_bundles.id', '!=', $bundle->id)->has('destinations', '>', 1)->with('destinations');
            }
        ]);
        return view("pages.packages.booking", compact('bundle'));
    }

    public function payment(TourBundle $bundle, Booking $booking)
    {
        return view("pages.packages.payment", compact('bundle', 'booking'));
    }
}
