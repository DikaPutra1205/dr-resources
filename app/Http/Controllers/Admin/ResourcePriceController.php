<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kingdom;
use App\Models\ResourcePrice;
use Illuminate\Http\Request;

class ResourcePriceController extends Controller
{
    public function index(Request $request)
    {
        $kingdoms  = Kingdom::orderBy('name', 'asc')->get();
        $resources = ['food', 'wood', 'stone', 'gold'];

        // Which kingdom is being viewed/edited? null = global
        $selectedKingdomId = $request->filled('kingdom_id')
            ? (int) $request->kingdom_id
            : null;

        $selectedKingdom = $selectedKingdomId
            ? $kingdoms->find($selectedKingdomId)
            : null;

        // Load the prices for the selected scope
        $prices = [];
        foreach ($resources as $res) {
            // Direct lookup (don't fall back — show only what's explicitly set for this scope)
            $row = ResourcePrice::where('resource', $res)
                ->when(
                    $selectedKingdomId,
                    fn($q) => $q->where('kingdom_id', $selectedKingdomId),
                    fn($q) => $q->whereNull('kingdom_id')
                )
                ->first();
            $prices[$res] = $row ? (float) $row->price_per_million : 0.00;
        }

        return view('admin.prices.index', compact('prices', 'kingdoms', 'selectedKingdomId', 'selectedKingdom'));
    }

    public function update(Request $request)
    {
        $rules = [
            'food'       => 'required|numeric|min:0',
            'wood'       => 'required|numeric|min:0',
            'stone'      => 'required|numeric|min:0',
            'gold'       => 'required|numeric|min:0',
            'kingdom_id' => 'nullable|exists:kingdoms,id',
        ];

        $messages = [
            'food.required'       => 'Harga Food wajib diisi.',
            'food.numeric'        => 'Harga Food harus berupa angka.',
            'food.min'            => 'Harga Food tidak boleh kurang dari 0.',
            'wood.required'       => 'Harga Wood wajib diisi.',
            'wood.numeric'        => 'Harga Wood harus berupa angka.',
            'wood.min'            => 'Harga Wood tidak boleh kurang dari 0.',
            'stone.required'      => 'Harga Stone wajib diisi.',
            'stone.numeric'       => 'Harga Stone harus berupa angka.',
            'stone.min'           => 'Harga Stone tidak boleh kurang dari 0.',
            'gold.required'       => 'Harga Gold wajib diisi.',
            'gold.numeric'        => 'Harga Gold harus berupa angka.',
            'gold.min'            => 'Harga Gold tidak boleh kurang dari 0.',
            'kingdom_id.exists'   => 'Kingdom tidak valid.',
        ];

        $validated = $request->validate($rules, $messages);

        $kingdomId = !empty($validated['kingdom_id']) ? (int) $validated['kingdom_id'] : null;

        foreach (['food', 'wood', 'stone', 'gold'] as $resource) {
            ResourcePrice::updateOrCreate(
                [
                    'resource'   => $resource,
                    'kingdom_id' => $kingdomId,
                ],
                ['price_per_million' => $validated[$resource]]
            );
        }

        $label = $kingdomId
            ? Kingdom::find($kingdomId)?->name ?? "Kingdom #{$kingdomId}"
            : 'Global (semua kingdom)';

        return redirect()
            ->route('admin.prices.index', $kingdomId ? ['kingdom_id' => $kingdomId] : [])
            ->with('success', "Harga resource untuk \"{$label}\" berhasil diperbarui.");
    }
}
