<?php

namespace App\Http\Controllers;

use App\Models\GameAccount;
use App\Models\Kingdom;
use App\Models\User;
use Illuminate\Http\Request;

class GameAccountController extends Controller
{
    public function index()
    {
        $accounts = GameAccount::visibleTo(auth()->user())
            ->with(['user', 'kingdom'])
            ->orderByRaw("CASE WHEN type = 'main' THEN 1 ELSE 2 END")
            ->orderBy('name', 'asc')
            ->paginate(15);

        return view('game-accounts.index', compact('accounts'));
    }

    public function create()
    {
        $users = [];
        if (auth()->user()->isAdmin()) {
            $users = User::orderBy('name', 'asc')->get();
        }
        $kingdoms = Kingdom::orderBy('name', 'asc')->get();
        return view('game-accounts.create', compact('users', 'kingdoms'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name'                => 'required|string|max:255',
            'type'                => 'required|in:main,farm',
            'kingdom_id'          => 'nullable|exists:kingdoms,id',
            'kingdom'             => 'nullable|string|max:50',
            'trading_post_level'  => 'required|integer|min:1|max:25',
            'storehouse_level'    => 'required|integer|min:1|max:25',
            'notes'               => 'nullable|string',
        ];

        $messages = [
            'name.required'               => 'Nama akun wajib diisi.',
            'name.max'                    => 'Nama akun maksimal 255 karakter.',
            'type.required'               => 'Tipe akun wajib dipilih.',
            'type.in'                     => 'Tipe akun tidak valid.',
            'kingdom_id.exists'           => 'Kingdom pilihan tidak valid.',
            'kingdom.max'                 => 'Kode/nama kingdom maksimal 50 karakter.',
            'trading_post_level.required' => 'Level Trading Post wajib diisi.',
            'trading_post_level.integer'  => 'Level Trading Post harus berupa angka.',
            'trading_post_level.min'      => 'Level Trading Post minimal 1.',
            'trading_post_level.max'      => 'Level Trading Post maksimal 25.',
            'storehouse_level.required'   => 'Level Storehouse wajib diisi.',
            'storehouse_level.integer'    => 'Level Storehouse harus berupa angka.',
            'storehouse_level.min'        => 'Level Storehouse minimal 1.',
            'storehouse_level.max'        => 'Level Storehouse maksimal 25.',
        ];

        $validated = $request->validate($rules, $messages);

        if (auth()->user()->isAdmin()) {
            $validated['user_id'] = $request->input('user_id') ?: auth()->id();
        } else {
            $validated['user_id'] = auth()->id();
        }

        $account = GameAccount::create($validated);

        // Auto-create empty stock
        $account->resourceStock()->create([
            'food'  => 0,
            'wood'  => 0,
            'stone' => 0,
            'gold'  => 0,
        ]);

        return redirect()
            ->route('game-accounts.index')
            ->with('success', 'Akun game berhasil dibuat.');
    }

    public function edit(GameAccount $gameAccount)
    {
        if (!auth()->user()->isAdmin() && $gameAccount->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengedit akun ini.');
        }

        $users = [];
        if (auth()->user()->isAdmin()) {
            $users = User::orderBy('name', 'asc')->get();
        }
        $kingdoms = Kingdom::orderBy('name', 'asc')->get();

        return view('game-accounts.edit', compact('gameAccount', 'users', 'kingdoms'));
    }

    public function update(Request $request, GameAccount $gameAccount)
    {
        if (!auth()->user()->isAdmin() && $gameAccount->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk memperbarui akun ini.');
        }

        $rules = [
            'name'                => 'required|string|max:255',
            'type'                => 'required|in:main,farm',
            'kingdom_id'          => 'nullable|exists:kingdoms,id',
            'kingdom'             => 'nullable|string|max:50',
            'trading_post_level'  => 'required|integer|min:1|max:25',
            'storehouse_level'    => 'required|integer|min:1|max:25',
            'notes'               => 'nullable|string',
        ];

        $messages = [
            'name.required'               => 'Nama akun wajib diisi.',
            'name.max'                    => 'Nama akun maksimal 255 karakter.',
            'type.required'               => 'Tipe akun wajib dipilih.',
            'type.in'                     => 'Tipe akun tidak valid.',
            'kingdom_id.exists'           => 'Kingdom pilihan tidak valid.',
            'kingdom.max'                 => 'Kode/nama kingdom maksimal 50 karakter.',
            'trading_post_level.required' => 'Level Trading Post wajib diisi.',
            'trading_post_level.integer'  => 'Level Trading Post harus berupa angka.',
            'trading_post_level.min'      => 'Level Trading Post minimal 1.',
            'trading_post_level.max'      => 'Level Trading Post maksimal 25.',
            'storehouse_level.required'   => 'Level Storehouse wajib diisi.',
            'storehouse_level.integer'    => 'Level Storehouse harus berupa angka.',
            'storehouse_level.min'        => 'Level Storehouse minimal 1.',
            'storehouse_level.max'        => 'Level Storehouse maksimal 25.',
        ];

        $validated = $request->validate($rules, $messages);

        if (auth()->user()->isAdmin()) {
            $validated['user_id'] = $request->input('user_id') ?: $gameAccount->user_id;
        }

        $gameAccount->update($validated);

        return redirect()
            ->route('game-accounts.index')
            ->with('success', 'Akun game berhasil diperbarui.');
    }

    public function destroy(GameAccount $gameAccount)
    {
        if (!auth()->user()->isAdmin() && $gameAccount->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk menghapus akun ini.');
        }

        $gameAccount->delete();

        return redirect()
            ->route('game-accounts.index')
            ->with('success', 'Akun game berhasil dihapus.');
    }
}
