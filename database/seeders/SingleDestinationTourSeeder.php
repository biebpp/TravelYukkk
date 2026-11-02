<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\TourBundle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SingleDestinationTourSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();

        if (!$admin) {
            $admin = User::create([
                'name' => 'admin',
                'email' => 'admin@admin.com',
                'password' => bcrypt('admin'),
                'role' => 'admin',
            ]);
        }

        $singleTours = [
            [
                'tour_name' => 'Bromo Sunrise Caldera Tour',
                'destination_name' => 'Gunung Bromo',
                'description' => 'Saksikan magisnya pemandangan matahari terbit di atas kaldera Gunung Bromo, lautan pasir berbisik, dan kawah aktif dengan jeep 4WD eksklusif.',
                'price' => 450000,
                'cost_per_slot' => 250000,
                'slot' => 30,
                'discount_min_slots' => 4,
                'discount_rate' => 10.0,
                'rating' => 4.9,
            ],
            [
                'tour_name' => 'Pantai Kelingking T-Rex Cliff Trip',
                'destination_name' => 'Pantai Kelingking',
                'description' => 'Eksplorasi tebing paling ikonik di Nusa Penida yang menyerupai T-Rex, lengkap dengan pantai berpasir putih dan laut toska memukau.',
                'price' => 650000,
                'cost_per_slot' => 380000,
                'slot' => 25,
                'discount_min_slots' => 3,
                'discount_rate' => 12.0,
                'rating' => 5.0,
            ],
            [
                'tour_name' => 'Komodo Island National Park Trek',
                'destination_name' => 'Pulau Komodo',
                'description' => 'Berjalan menyusuri padang savana bersama ranger ahli untuk menyaksikan kadal purba terbesar di dunia langsung di alam liar.',
                'price' => 1250000,
                'cost_per_slot' => 750000,
                'slot' => 20,
                'discount_min_slots' => 4,
                'discount_rate' => 15.0,
                'rating' => 4.9,
            ],
            [
                'tour_name' => 'Madakaripura Eternal Waterfall Hike',
                'destination_name' => 'Air Terjun Madakaripura',
                'description' => 'Petualangan trekking menyusuri ngarai sempit yang sejuk menuju air terjun abadi tertinggi di Pulau Jawa dengan tirai air menakjubkan.',
                'price' => 350000,
                'cost_per_slot' => 180000,
                'slot' => 35,
                'discount_min_slots' => 5,
                'discount_rate' => 10.0,
                'rating' => 4.8,
            ],
            [
                'tour_name' => 'Pulau Padar 3-Bay Panorama Trek',
                'destination_name' => 'Pulau Padar',
                'description' => 'Pendakian bukit spektakuler untuk menikmati salah satu lanskap alam tercantik di dunia dengan tiga teluk berwarna kontras.',
                'price' => 950000,
                'cost_per_slot' => 550000,
                'slot' => 20,
                'discount_min_slots' => 3,
                'discount_rate' => 10.0,
                'rating' => 5.0,
            ],
            [
                'tour_name' => 'Pink Beach Snorkeling & Leisure',
                'destination_name' => 'Pink Beach',
                'description' => 'Bersantai di pantai berpasir merah muda yang langka di dunia, berenang dan snorkeling di terumbu karang dangkal berwarna-warni.',
                'price' => 750000,
                'cost_per_slot' => 420000,
                'slot' => 25,
                'discount_min_slots' => null,
                'discount_rate' => null,
                'rating' => 4.9,
            ],
            [
                'tour_name' => 'Gili Trawangan Turtle Snorkel Tour',
                'destination_name' => 'Gili Trawangan',
                'description' => 'Liburan tropis di pulau bebas polusi kendaraan, bersepeda keliling pantai, dan berenang bersama penyu laut liar di air jernih.',
                'price' => 550000,
                'cost_per_slot' => 300000,
                'slot' => 30,
                'discount_min_slots' => 4,
                'discount_rate' => 10.0,
                'rating' => 4.8,
            ],
            [
                'tour_name' => 'Resor Pantai Sanur Sunrise Bliss',
                'destination_name' => 'Resor Pantai Sanur',
                'description' => 'Pengalaman relaksasi pesisir pantai tenang di Bali, bersepeda di bibir pantai saat fajar dan menikmati sarapan tropis tepi laut.',
                'price' => 400000,
                'cost_per_slot' => 220000,
                'slot' => 30,
                'discount_min_slots' => null,
                'discount_rate' => null,
                'rating' => 4.7,
            ],
            [
                'tour_name' => 'Kepulauan Wayag Karst Peak Climb',
                'destination_name' => 'Kepulauan Wayag',
                'description' => 'Eksplorasi puncak ikonik Raja Ampat dengan gugusan bukit karst zamrud di tengah samudra toska nan jernih tiada duanya.',
                'price' => 2400000,
                'cost_per_slot' => 1400000,
                'slot' => 15,
                'discount_min_slots' => 3,
                'discount_rate' => 10.0,
                'rating' => 5.0,
            ],
            [
                'tour_name' => 'Laguna Bintang Hidden Paradise Tour',
                'destination_name' => 'Laguna Bintang',
                'description' => 'Menemukan laguna alami berbentuk bintang yang tersembunyi di tengah formasi karang terjal Raja Ampat.',
                'price' => 1800000,
                'cost_per_slot' => 1000000,
                'slot' => 15,
                'discount_min_slots' => null,
                'discount_rate' => null,
                'rating' => 4.9,
            ],
            [
                'tour_name' => 'Bukit Teletubbies Bromo Savanna Ride',
                'destination_name' => 'Bukit Teletubbies Bromo',
                'description' => 'Jelajah bukit hijau savana bergelombang di sisi selatan kaldera Bromo dengan spot foto terbuka berlatar belakang pegunungan.',
                'price' => 350000,
                'cost_per_slot' => 190000,
                'slot' => 35,
                'discount_min_slots' => 5,
                'discount_rate' => 12.0,
                'rating' => 4.8,
            ],
            [
                'tour_name' => 'Hutan Lindung Bromo Nature Walk',
                'destination_name' => 'Hutan Lindung Bromo',
                'description' => 'Jalan santai edukasi alam dan fotografi melintasi rimbunnya pohon pinus dan vegetasi pegunungan tropis berhawa sejuk berkabut.',
                'price' => 250000,
                'cost_per_slot' => 130000,
                'slot' => 40,
                'discount_min_slots' => null,
                'discount_rate' => null,
                'rating' => 4.7,
            ],
        ];

        foreach ($singleTours as $item) {
            $dest = Destination::where('name', $item['destination_name'])->first();
            if (!$dest) {
                continue;
            }

            $bundle = TourBundle::updateOrCreate(
                ['name' => $item['tour_name']],
                [
                    'admin_id' => $admin->id,
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'cost_per_slot' => $item['cost_per_slot'],
                    'slot' => $item['slot'],
                    'discount_min_slots' => $item['discount_min_slots'],
                    'discount_rate' => $item['discount_rate'],
                    'rating' => $item['rating'],
                ]
            );

            // Sync exactly this 1 destination
            $bundle->destinations()->sync([$dest->id]);
        }
    }
}

