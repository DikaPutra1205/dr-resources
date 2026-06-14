<?php

namespace App\Http\Controllers;

use App\Models\GameAccount;
use Illuminate\Http\Request;

class ResourceStockController extends Controller
{
    /**
     * Update stock for a single resource via PATCH request (Excel-like inline edit).
     */
    public function updateInline(Request $request, GameAccount $gameAccount, string $resource)
    {
        // Authorization check
        if (!auth()->user()->isAdmin() && $gameAccount->user_id !== auth()->id()) {
            return response()->json(['error' => 'Akses ditolak.'], 403);
        }

        // Validate resource type
        if (!in_array($resource, ['food', 'wood', 'stone', 'gold'])) {
            return response()->json(['error' => 'Resource tidak valid.'], 400);
        }

        // Validate value
        $validated = $request->validate([
            'value' => 'required|integer|min:0',
        ], [
            'value.required' => 'Nilai stok harus diisi.',
            'value.integer'  => 'Nilai stok harus berupa angka bulat.',
            'value.min'      => 'Nilai stok minimal 0.',
        ]);

        $stock = $gameAccount->resourceStock()->firstOrCreate(
            ['game_account_id' => $gameAccount->id],
            ['food' => 0, 'wood' => 0, 'stone' => 0, 'gold' => 0]
        );

        $stock->{$resource} = $validated['value'];
        $stock->save();

        return response()->json([
            'success' => true,
            'message' => 'Stok ' . ucfirst($resource) . ' berhasil diperbarui.',
            'value' => $stock->{$resource}
        ]);
    }
}
