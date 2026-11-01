<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\TourBundle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageSeeder extends Seeder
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

        $destinationsData = [
            [
                'name' => 'Air Terjun Madakaripura',
                'description' => 'Air terjun megah di lereng pegunungan dengan keindahan alam asri dan tirai air abadi.',
                'address' => 'Probolinggo, Jawa Timur',
            ],
            [
                'name' => 'Hutan Lindung Bromo',
                'description' => 'Kawasan hutan pinus alami dan vegetasi pegunungan tropis berkabut.',
                'address' => 'Taman Nasional Bromo Tengger Semeru',
            ],
            [
                'name' => 'Pantai Kelingking',
                'description' => 'Tebing ikonik berbentuk T-Rex dengan pasir putih bersih dan gradasi laut biru toska.',
                'address' => 'Nusa Penida, Bali',
            ],
            [
                'name' => 'Resor Pantai Sanur',
                'description' => 'Resor pesisir pantai tenang yang ideal untuk bersantai dan menikmati panorama fajar.',
                'address' => 'Sanur, Denpasar, Bali',
            ],
            [
                'name' => 'Pulau Komodo',
                'description' => 'Taman nasional habitat asli kadal purba komodo dengan lanskap savana eksotis.',
                'address' => 'Manggarai Barat, NTT',
            ],
            [
                'name' => 'Pulau Padar',
                'description' => 'Bukit pandang terkenal dengan pemandangan 3 teluk berwarna berbeda yang spektakuler.',
                'address' => 'Taman Nasional Komodo, NTT',
            ],
            [
                'name' => 'Pink Beach',
                'description' => 'Pantai berpasir merah muda yang unik dengan terumbu karang dangkal nan memukau.',
                'address' => 'Pulau Komodo, NTT',
            ],
            [
                'name' => 'Gunung Bromo',
                'description' => 'Kawah vulkanik aktif dengan lautan pasir berbisik dan pemandangan sunrise ikonik.',
                'address' => 'Jawa Timur',
            ],
            [
                'name' => 'Bukit Teletubbies Bromo',
                'description' => 'Hamparan bukit savana hijau bergelombang di sisi selatan kaldera Bromo.',
                'address' => 'Tengger, Jawa Timur',
            ],
            [
                'name' => 'Kepulauan Wayag',
                'description' => 'Ikon Raja Ampat dengan gugusan bukit karst di tengah laut zamrud toska jernih.',
                'address' => 'Raja Ampat, Papua Barat Daya',
            ],
            [
                'name' => 'Laguna Bintang',
                'description' => 'Laguna tersembunyi berbentuk bintang yang mempesona bila dilihat dari puncak bukit.',
                'address' => 'Raja Ampat, Papua Barat Daya',
            ],
            [
                'name' => 'Gili Trawangan',
                'description' => 'Pulau bebas kendaraan bermotor dengan terumbu karang eksotis dan suasana santai.',
                'address' => 'Lombok Utara, NTB',
            ],
        ];

        $destinationModels = [];
        foreach ($destinationsData as $data) {
            $destinationModels[$data['name']] = Destination::updateOrCreate(
                ['name' => $data['name']],
                [
                    'description' => $data['description'],
                    'address' => $data['address'],
                ]
            );
        }

        $packagesData = [
            [
                'name' => 'Paket Berkelana',
                'description' => 'Jelajahi keindahan alam hutan dan air terjun tropis bersama pemandu profesional dan fasilitas pendukung lengkap.',
                'price' => 1500000,
                'cost_per_slot' => 900000,
                'slot' => 25,
                'discount_min_slots' => 3,
                'discount_rate' => 10.0,
                'rating' => 4.8,
                'destinations' => ['Air Terjun Madakaripura', 'Hutan Lindung Bromo'],
            ],
            [
                'name' => 'Paket Santai',
                'description' => 'Liburan santai keluarga di resor tepi pantai terbaik dengan fasilitas premium dan pemandangan sunset eksklusif.',
                'price' => 2200000,
                'cost_per_slot' => 1300000,
                'slot' => 20,
                'discount_min_slots' => null,
                'discount_rate' => null,
                'rating' => 4.9,
                'destinations' => ['Pantai Kelingking', 'Resor Pantai Sanur'],
            ],
            [
                'name' => 'Island Hopping',
                'description' => 'Petualangan kapal phinisi melintasi gugusan pulau karang, habitat komodo, dan laguna tersembunyi berpasir pink.',
                'price' => 3500000,
                'cost_per_slot' => 2100000,
                'slot' => 30,
                'discount_min_slots' => 4,
                'discount_rate' => 15.0,
                'rating' => 5.0,
                'destinations' => ['Pulau Komodo', 'Pulau Padar', 'Pink Beach'],
            ],
            [
                'name' => 'Sunset Trek',
                'description' => 'Pendakian bukit panorama senja dan sunrise vulkanik dramatis dengan jeep 4WD dan pemandu lokal berpengalaman.',
                'price' => 1250000,
                'cost_per_slot' => 750000,
                'slot' => 35,
                'discount_min_slots' => null,
                'discount_rate' => null,
                'rating' => 4.9,
                'destinations' => ['Gunung Bromo', 'Bukit Teletubbies Bromo'],
            ],
            [
                'name' => 'Snorkeling Safari',
                'description' => 'Menyelami spot terumbu karang terindah di dunia, habitat penyu laut, dan biota laut eksotis terlindungi di Raja Ampat.',
                'price' => 4800000,
                'cost_per_slot' => 2800000,
                'slot' => 20,
                'discount_min_slots' => 3,
                'discount_rate' => 12.0,
                'rating' => 5.0,
                'destinations' => ['Kepulauan Wayag', 'Laguna Bintang'],
            ],
            [
                'name' => 'Coastal Escape',
                'description' => 'Menikmati pesona tebing laut eksotis, deburan ombak samudra, dan sunset eksklusif di pulau bebas polusi.',
                'price' => 1800000,
                'cost_per_slot' => 1050000,
                'slot' => 15,
                'discount_min_slots' => null,
                'discount_rate' => null,
                'rating' => 4.7,
                'destinations' => ['Gili Trawangan', 'Pantai Kelingking'],
            ],
        ];

        foreach ($packagesData as $pkg) {
            $bundle = TourBundle::updateOrCreate(
                ['name' => $pkg['name']],
                [
                    'admin_id' => $admin->id,
                    'description' => $pkg['description'],
                    'price' => $pkg['price'],
                    'cost_per_slot' => $pkg['cost_per_slot'],
                    'slot' => $pkg['slot'],
                    'discount_min_slots' => $pkg['discount_min_slots'],
                    'discount_rate' => $pkg['discount_rate'],
                    'rating' => $pkg['rating'],
                ]
            );

            $destIds = [];
            foreach ($pkg['destinations'] as $destName) {
                if (isset($destinationModels[$destName])) {
                    $destIds[] = $destinationModels[$destName]->id;
                }
            }

            $bundle->destinations()->sync($destIds);
        }
    }
}

