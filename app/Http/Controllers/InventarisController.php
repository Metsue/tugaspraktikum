<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $inventaris = Inventaris::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama_perangkat', 'like', "%{$search}%")
                        ->orWhere('jenis', 'like', "%{$search}%")
                        ->orWhere('merek', 'like', "%{$search}%")
                        ->orWhere('kondisi', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('inventaris.index', compact('inventaris', 'search'));
    }

    public function create()
    {
        return view('inventaris.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perangkat' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:255'],
            'merek' => ['required', 'string', 'max:255'],
            'tahun_pengadaan' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
            'kondisi' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        Inventaris::create($validated);

        return redirect()->route('inventaris.index')->with('success', 'Data perangkat berhasil ditambahkan.');
    }

    public function show(Inventaris $inventari)
    {
        return view('inventaris.show', compact('inventari'));
    }

    public function edit(Inventaris $inventari)
    {
        return view('inventaris.edit', compact('inventari'));
    }

    public function update(Request $request, Inventaris $inventari)
    {
        $validated = $request->validate([
            'nama_perangkat' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:255'],
            'merek' => ['required', 'string', 'max:255'],
            'tahun_pengadaan' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
            'kondisi' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $inventari->update($validated);

        return redirect()->route('inventaris.index')->with('success', 'Data perangkat berhasil diperbarui.');
    }

    public function destroy(Inventaris $inventari)
    {
        $inventari->delete();

        return redirect()->route('inventaris.index')->with('success', 'Data perangkat berhasil dihapus.');
    }
}
