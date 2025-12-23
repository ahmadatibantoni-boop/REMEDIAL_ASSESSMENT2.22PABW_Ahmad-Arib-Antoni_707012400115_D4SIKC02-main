<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LamaranController extends Controller
{
    private function isAdmin(): bool
    {
        return auth()->user()->role === 'admin';
    }

    private function onlyOwnerUnlessAdmin(Lamaran $lamaran): void
    {
        if (!$this->isAdmin() && $lamaran->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index()
    {
        $data = $this->isAdmin()
            ? Lamaran::with(['user', 'lowongan'])->latest()->get()
            : Lamaran::with('lowongan')->where('user_id', auth()->id())->latest()->get();

        return view('lamaran.index', compact('data'));
    }

    public function create()
    {
        // Ketentuan: pelamar yang membuat lamaran
        if ($this->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $lowongans = Lowongan::latest()->get();

        // Jika lowongan kosong, tampilkan form tetap bisa (tapi tombol submit di view sebaiknya disabled)
        return view('lamaran.create', compact('lowongans'));
    }

    public function store(Request $request)
    {
        if ($this->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'lowongan_id' => 'required|exists:lowongans,id',
            'deskripsi_lamaran' => 'required|string',
            'cv_file' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $path = $request->file('cv_file')->store('cv', 'public');

        Lamaran::create([
            'user_id' => auth()->id(),
            'lowongan_id' => (int) $validated['lowongan_id'],
            'deskripsi_lamaran' => $validated['deskripsi_lamaran'],
            'cv_file' => $path,
        ]);

        return redirect()->route('lamaran.index')
            ->with('success', 'Lamaran berhasil dikirim.');
    }

    public function show(Lamaran $lamaran)
    {
        $this->onlyOwnerUnlessAdmin($lamaran);
        $lamaran->load(['user', 'lowongan']);

        return view('lamaran.show', compact('lamaran'));
    }

    public function edit(Lamaran $lamaran)
    {
        $this->onlyOwnerUnlessAdmin($lamaran);

        // Ketentuan: pelamar yang mengedit lamaran miliknya
        if ($this->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $lowongans = Lowongan::latest()->get();
        return view('lamaran.edit', compact('lamaran', 'lowongans'));
    }

    public function update(Request $request, Lamaran $lamaran)
    {
        $this->onlyOwnerUnlessAdmin($lamaran);

        if ($this->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'lowongan_id' => 'required|exists:lowongans,id',
            'deskripsi_lamaran' => 'required|string',
            'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $update = [
            'lowongan_id' => (int) $validated['lowongan_id'],
            'deskripsi_lamaran' => $validated['deskripsi_lamaran'],
        ];

        if ($request->hasFile('cv_file')) {
            // Optional: hapus file lama agar storage tidak menumpuk
            if ($lamaran->cv_file && Storage::disk('public')->exists($lamaran->cv_file)) {
                Storage::disk('public')->delete($lamaran->cv_file);
            }

            $update['cv_file'] = $request->file('cv_file')->store('cv', 'public');
        }

        $lamaran->update($update);

        return redirect()->route('lamaran.index')
            ->with('success', 'Lamaran berhasil diperbarui.');
    }

    public function destroy(Lamaran $lamaran)
    {
       
        if (!$this->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        if ($lamaran->cv_file && Storage::disk('public')->exists($lamaran->cv_file)) {
            Storage::disk('public')->delete($lamaran->cv_file);
        }

        $lamaran->delete();

        return back()->with('success', 'Lamaran berhasil dihapus.');
    }
}
