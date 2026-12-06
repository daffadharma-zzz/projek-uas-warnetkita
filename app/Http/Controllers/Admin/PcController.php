<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Pc;

class PcController extends Controller
{
    public function index()
    {
        $pcs = Pc::orderBy('pc_number', 'asc')->get();

        return view('admin.pcs.index', compact('pcs'));
    }

public function create()
{
    return view('admin.pcs.create');
}

public function store(\Illuminate\Http\Request $request)
{
    $validated = $request->validate([
        'pc_number' => 'required|string|max:50|unique:pcs,pc_number',
        'name' => 'required|string|max:255',
        'status' => 'required|in:available,maintenance,inactive',
        'description' => 'nullable|string',
    ]);

    

    Pc::create($validated);

    return redirect()
        ->route('admin.pcs.index')
        ->with('success', 'PC berhasil ditambahkan.');
}


public function edit($id)
{
    $pc = Pc::findOrFail($id);

    return view('admin.pcs.edit', compact('pc'));
}

public function update(Request $request, $id)
{
    $pc = Pc::findOrFail($id);

    $validated = $request->validate([
        'pc_number' => 'required|string|max:50|unique:pcs,pc_number,' . $pc->id,
        'name' => 'required|string|max:255',
        'status' => 'required|in:available,in_use,maintenance,inactive',
        'description' => 'nullable|string',
    ]);

    $pc->update($validated);

    return redirect()
        ->route('admin.pcs.index')
        ->with('success', 'Data PC berhasil diperbarui.');
}
    public function destroy($id)
{
    $pc = Pc::findOrFail($id);

    if ($pc->sessions()->exists()) {
        return redirect()->route('admin.pcs.index')
            ->with('error', 'PC tidak bisa dihapus karena memiliki riwayat sesi. Ubah statusnya menjadi inactive.');
    }

    $pc->delete();

    return redirect()->route('admin.pcs.index')
        ->with('success', 'PC berhasil dihapus.');
}
}
