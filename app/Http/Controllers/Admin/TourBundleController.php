<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\TourBundle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TourBundleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $bundles = TourBundle::with('destinations')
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

        $destinations = Destination::all();

        return view('admin.bundle.dashboard', compact('bundles', 'destinations'));
    }

    public function store(Request $request)
    {
        if ($request->has('destination_ids')) {
            $request->merge([
                'destination_ids' => array_values(array_filter($request->input('destination_ids')))
            ]);
        }

        $price = (float) $request->input('price', 0);
        $minCost = $price * 0.5;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'cost_per_slot' => [
                'nullable',
                'numeric',
                function ($attribute, $value, $fail) use ($minCost) {
                    if ($value !== null && (float) $value < $minCost) {
                        $fail("The outcome / cost per slot cannot be below 50% of the bundle price (Minimum: Rp " . number_format($minCost, 0, ',', '.') . ").");
                    }
                },
            ],
            'slot' => 'nullable|integer|min:1',
            'discount_min_slots' => 'nullable|integer|min:2',
            'discount_rate' => 'nullable|numeric|min:0|max:100',
            'transportation_id' => 'nullable|exists:transportations,id',
            'destination_ids' => 'required|array|min:1',
            'destination_ids.*' => 'exists:destinations,id',
        ]);

        $costPerSlot = !empty($validated['cost_per_slot']) ? (float) $validated['cost_per_slot'] : ($validated['price'] * 0.5);

        DB::transaction(function () use ($validated, $costPerSlot) {
            $bundle = TourBundle::create([
                'admin_id' => auth()->id(),
                'transportation_id' => $validated['transportation_id'] ?? null,
                'name' => $validated['name'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'cost_per_slot' => $costPerSlot,
                'slot' => $validated['slot'] ?? null,
                'discount_min_slots' => $validated['discount_min_slots'] ?? null,
                'discount_rate' => $validated['discount_rate'] ?? null,
            ]);

            $bundle->destinations()->attach(array_unique($validated['destination_ids']));
        });

        return back()->with('message', 'Tour bundle created successfully');
    }

    public function update(Request $request, $id)
    {
        $bundle = TourBundle::findOrFail($id);

        if ($request->has('destination_ids')) {
            $request->merge([
                'destination_ids' => array_values(array_filter($request->input('destination_ids')))
            ]);
        }

        $price = (float) $request->input('price', $bundle->price);
        $minCost = $price * 0.5;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'cost_per_slot' => [
                'nullable',
                'numeric',
                function ($attribute, $value, $fail) use ($minCost) {
                    if ($value !== null && (float) $value < $minCost) {
                        $fail("The outcome / cost per slot cannot be below 50% of the bundle price (Minimum: Rp " . number_format($minCost, 0, ',', '.') . ").");
                    }
                },
            ],
            'slot' => 'nullable|integer|min:1',
            'discount_min_slots' => 'nullable|integer|min:2',
            'discount_rate' => 'nullable|numeric|min:0|max:100',
            'transportation_id' => 'nullable|exists:transportations,id',
            'destination_ids' => 'required|array|min:1',
            'destination_ids.*' => 'exists:destinations,id',
        ]);

        $costPerSlot = !empty($validated['cost_per_slot']) ? (float) $validated['cost_per_slot'] : ($validated['price'] * 0.5);

        DB::transaction(function () use ($bundle, $validated, $costPerSlot) {
            $bundle->update([
                'transportation_id' => $validated['transportation_id'] ?? null,
                'name' => $validated['name'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'cost_per_slot' => $costPerSlot,
                'slot' => $validated['slot'] ?? null,
                'discount_min_slots' => $validated['discount_min_slots'] ?? null,
                'discount_rate' => $validated['discount_rate'] ?? null,
            ]);

            $bundle->destinations()->sync(array_unique($validated['destination_ids']));
        });

        return back()->with('message', 'Tour bundle updated successfully');
    }

    public function destroy($id)
    {
        $bundle = TourBundle::findOrFail($id);

        DB::transaction(function () use ($bundle) {
            $bundle->destinations()->detach();
            $bundle->delete();
        });

        return back()->with('message', 'Tour bundle deleted successfully');
    }
}