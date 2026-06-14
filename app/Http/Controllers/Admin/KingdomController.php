<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kingdom;
use Illuminate\Http\Request;

class KingdomController extends Controller
{
    public function index()
    {
        $kingdoms = Kingdom::withCount('gameAccounts')
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.kingdoms.index', compact('kingdoms'));
    }

    public function create()
    {
        return view('admin.kingdoms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:kingdoms,name',
            'color_hex'   => 'required|string|size:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'description' => 'nullable|string|max:500',
        ]);

        Kingdom::create($request->only('name', 'color_hex', 'description'));

        return redirect()->route('admin.kingdoms.index')
            ->with('success', 'Kingdom "' . $request->name . '" berhasil ditambahkan.');
    }

    public function edit(Kingdom $kingdom)
    {
        return view('admin.kingdoms.edit', compact('kingdom'));
    }

    public function update(Request $request, Kingdom $kingdom)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:kingdoms,name,' . $kingdom->id,
            'color_hex'   => 'required|string|size:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'description' => 'nullable|string|max:500',
        ]);

        $kingdom->update($request->only('name', 'color_hex', 'description'));

        return redirect()->route('admin.kingdoms.index')
            ->with('success', 'Kingdom "' . $kingdom->name . '" berhasil diperbarui.');
    }

    public function destroy(Kingdom $kingdom)
    {
        $name = $kingdom->name;
        $kingdom->delete();

        return redirect()->route('admin.kingdoms.index')
            ->with('success', 'Kingdom "' . $name . '" berhasil dihapus.');
    }
}
