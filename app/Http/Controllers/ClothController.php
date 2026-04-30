<?php

namespace App\Http\Controllers;

use App\Models\Cloth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ClothController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:create clothes', only: ['create', 'store']),
            new Middleware('permission:edit clothes', only: ['edit', 'update']),
            new Middleware('permission:delete clothes', only: ['destroy']),
        ];
    }
    public function index()
    {
        $clothes = Cloth::latest()->get();
        
        return view('clothes.index', compact('clothes'));
    }
    public function create()
    {
        return view('clothes.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pakaian' => 'required|string|max:255',
            'ukuran'       => 'required|string',
            'stok'         => 'required|numeric|min:0',
            'harga'        => 'required|numeric|min:0',
        ]);

        Cloth::create($validated);

        return redirect()->route('clothes.index')->with('status', 'Pakaian berhasil ditambahkan!');
    }
    public function edit(Cloth $cloth)
    {
        return view('clothes.edit', compact('cloth'));
    }
    public function update(Request $request, Cloth $cloth)
    {
        if ($request->user()->hasRole('staff')) {
            $validated = $request->validate([
                'stok' => 'required|numeric|min:0',
            ]);

            $cloth->update([
                'stok' => $request->stok
            ]);

            return redirect()->route('clothes.index')->with('status', 'Stok berhasil diperbarui oleh Staff!');
        }
        $validated = $request->validate([
            'nama_pakaian' => 'required|string|max:255',
            'ukuran'       => 'required|string',
            'stok'         => 'required|numeric|min:0',
            'harga'        => 'required|numeric|min:0',
        ]);

        $cloth->update($validated);

        return redirect()->route('clothes.index')->with('status', 'Pakaian berhasil diperbarui!');
    }
    public function destroy(Cloth $cloth)
    {
        $cloth->delete();
        
        return redirect()->route('clothes.index')->with('status', 'Pakaian berhasil dihapus!');
    }
}