<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\TourBundle;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookingSeeder extends Seeder
{

    public function run(): void
    {
        $client1 = User::where('email', 'bimblue2010@gmail.com')->first()
            ?? User::where('role', 'client')->first();

        $client2 = User::where('email', 'inibima@gmail.com')->first()
            ?? User::where('role', 'client')->where('id', '!=', $client1?->id)->first()
            ?? $client1;

        if (!$client1) {
            $client1 = User::create([
                'name' => 'Bima Traveler',
                'email' => 'client@travelyuk.com',
                'password' => bcrypt('password'),
                'role' => 'client',
            ]);
            $client2 = $client1;
        }

        $berkelana = TourBundle::where('name', 'Paket Berkelana')->first();
        $island = TourBundle::where('name', 'Island Hopping')->first();
        $sunset = TourBundle::where('name', 'Sunset Trek')->first();
        $safari = TourBundle::where('name', 'Snorkeling Safari')->first();
        $santai = TourBundle::where('name', 'Paket Santai')->first();

        $dummyBookings = [
            [
                'user' => $client1,
                'bundle' => $berkelana,
                'name' => $client1->name,
                'phone' => '081234567891',
                'date' => now()->addDays(3)->format('Y-m-d'),
                'slots' => 3, 
                'outcome' => 2700000, 
                'status' => 'accepted',
                'payment_method' => 'BCA Virtual Account',
                'notes' => 'Tolong sediakan air mineral dan jas hujan ringan.',
                'custom_price' => null,
            ],
            [
                'user' => $client2,
                'bundle' => $island,
                'name' => $client2->name,
                'phone' => '081398765432',
                'date' => now()->addDays(7)->format('Y-m-d'),
                'slots' => 4, 
                'outcome' => 7800000, 
                'status' => 'accepted',
                'payment_method' => 'Mandiri Virtual Account',
                'notes' => 'Peserta ada 2 anak-anak, butuh pelampung ukuran S.',
                'custom_price' => null,
            ],
            [
                'user' => $client1,
                'bundle' => $sunset,
                'name' => $client1->name,
                'phone' => '081234567891',
                'date' => now()->addDays(5)->format('Y-m-d'),
                'slots' => 2, 
                'outcome' => 1500000, 
                'status' => 'pending',
                'payment_method' => 'QRIS',
                'notes' => 'Penjemputan di lobi hotel Bromo jam 03.30 pagi.',
                'custom_price' => null,
            ],
            [
                'user' => $client2,
                'bundle' => $safari,
                'name' => $client2->name,
                'phone' => '081398765432',
                'date' => now()->addDays(12)->format('Y-m-d'),
                'slots' => 2, 
                'outcome' => 5400000, 
                'status' => 'accepted',
                'payment_method' => 'BRI Virtual Account',
                'notes' => 'Pemesanan grup kantor dengan harga kesepakatan admin.',
                'custom_price' => 9000000, 
            ],
            [
                'user' => $client1,
                'bundle' => $santai,
                'name' => $client1->name,
                'phone' => '081234567891',
                'date' => now()->addDays(10)->format('Y-m-d'),
                'slots' => 2,
                'outcome' => 2600000,
                'status' => 'payment',
                'payment_method' => null,
                'notes' => null,
                'custom_price' => null,
            ],
        ];

        foreach ($dummyBookings as $data) {
            $bundle = $data['bundle'];
            if (!$bundle) {
                continue;
            }

            $slots = $data['slots'];
            $discount = $bundle->calculateDiscount($slots);
            $subtotal = ($bundle->price * $slots) - $discount;
            $finalNominal = $data['custom_price'] !== null ? $data['custom_price'] : $subtotal;
            $transactionId = null;

            if ($data['status'] !== 'payment') {
                $transactionId = 'TR-' . strtoupper(Str::random(10));

                Transaction::create([
                    'id' => $transactionId,
                    'user_id' => $data['user']->id,
                    'payment' => $data['payment_method'] ?? 'BCA Virtual Account',
                    'nominal' => $finalNominal,
                    'transaction_date' => now()->subHours(rand(1, 48)),
                    'status' => 'success',
                ]);
            }

            Booking::create([
                'user_id' => $data['user']->id,
                'bundle_id' => $bundle->id,
                'transaction_id' => $transactionId,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'date' => $data['date'],
                'slots_count' => $slots,
                'discount_amount' => $discount,
                'custom_price' => $data['custom_price'],
                'outcome' => $data['outcome'],
                'notes' => $data['notes'],
                'status' => $data['status'],
            ]);
        }
    }
}
