<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\TourBundle;
use App\Models\User;
use Illuminate\Database\Seeder;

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
                'destination_name' => 'Gunung Bromo',
                'price' => 450000,
                'cost_per_slot' => 250000,
                'slot' => 30,
                'discount_min_slots' => 4,
                'discount_rate' => 10.0,
                'rating' => 4.9,
            ],
            [
                'destination_name' => 'Pantai Kelingking',
                'price' => 650000,
                'cost_per_slot' => 380000,
                'slot' => 25,
                'discount_min_slots' => 3,
                'discount_rate' => 12.0,
                'rating' => 5.0,
            ],
            [
                'destination_name' => 'Pulau Komodo',
                'price' => 1250000,
                'cost_per_slot' => 750000,
                'slot' => 20,
                'discount_min_slots' => 4,
                'discount_rate' => 15.0,
                'rating' => 4.9,
            ],
            [
                'destination_name' => 'Air Terjun Madakaripura',
                'price' => 350000,
                'cost_per_slot' => 180000,
                'slot' => 35,
                'discount_min_slots' => 5,
                'discount_rate' => 10.0,
                'rating' => 4.8,
            ],
            [
                'destination_name' => 'Pulau Padar',
                'price' => 950000,
                'cost_per_slot' => 550000,
                'slot' => 20,
                'discount_min_slots' => 3,
                'discount_rate' => 10.0,
                'rating' => 5.0,
            ],
            [
                'destination_name' => 'Pink Beach',
                'price' => 750000,
                'cost_per_slot' => 420000,
                'slot' => 25,
                'discount_min_slots' => null,
                'discount_rate' => null,
                'rating' => 4.9,
            ],
            [
                'destination_name' => 'Gili Trawangan',
                'price' => 550000,
                'cost_per_slot' => 300000,
                'slot' => 30,
                'discount_min_slots' => 4,
                'discount_rate' => 10.0,
                'rating' => 4.8,
            ],
            [
                'destination_name' => 'Resor Pantai Sanur',
                'price' => 400000,
                'cost_per_slot' => 220000,
                'slot' => 30,
                'discount_min_slots' => null,
                'discount_rate' => null,
                'rating' => 4.7,
            ],
            [
                'destination_name' => 'Kepulauan Wayag',
                'price' => 2400000,
                'cost_per_slot' => 1400000,
                'slot' => 15,
                'discount_min_slots' => 3,
                'discount_rate' => 10.0,
                'rating' => 5.0,
            ],
            [
                'destination_name' => 'Laguna Bintang',
                'price' => 1800000,
                'cost_per_slot' => 1000000,
                'slot' => 15,
                'discount_min_slots' => null,
                'discount_rate' => null,
                'rating' => 4.9,
            ],
            [
                'destination_name' => 'Bukit Teletubbies Bromo',
                'price' => 350000,
                'cost_per_slot' => 190000,
                'slot' => 35,
                'discount_min_slots' => 5,
                'discount_rate' => 12.0,
                'rating' => 4.8,
            ],
            [
                'destination_name' => 'Hutan Lindung Bromo',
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
                ['name' => $dest->name],
                [
                    'admin_id' => $admin->id,
                    'description' => $dest->description,
                    'price' => $item['price'],
                    'cost_per_slot' => $item['cost_per_slot'],
                    'slot' => $item['slot'],
                    'discount_min_slots' => $item['discount_min_slots'],
                    'discount_rate' => $item['discount_rate'],
                    'rating' => $item['rating'],
                ]
            );

            $bundle->destinations()->sync([$dest->id]);
        }
    }
}
