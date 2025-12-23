<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index()
    {
        $data = Lowongan::latest()->get();
        return view('admin.lowongan.index', compact('data'));
    }

    public function create()
    {
        return view('admin.lowongan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'posisi' => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'lokasi_kerja' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gaji' => 'nullable|integer|min:0',
        ]);

        Lowongan::create($validated);

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function edit(Lowongan $lowongan)
    {
        return view('admin.lowongan.edit', compact('lowongan'));
    }

    public function update(Request $request, Lowongan $lowongan)
    {
        $validated = $request->validate([
            'posisi' => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'lokasi_kerja' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gaji' => 'nullable|integer|min:0',
        ]);

        $lowongan->update($validated);

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Lowongan $lowongan)
    {
        $lowongan->delete();
        return back()->with('success', 'Lowongan berhasil dihapus.');
    }

   
    public function ajaxDestroy(Lowongan $lowongan)
    {
        $lowongan->delete();
        return response()->json(['message' => 'Lowongan berhasil dihapus (AJAX).']);
    }

   
    public function show(Lowongan $lowongan)
    {
        return view('admin.lowongan.show', compact('lowongan'));
    }
}
