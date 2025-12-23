<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LamaranApiController extends Controller
{
    private function user()
    {

        $user = auth()->user();

        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        return $user;
    }

    private function isAdmin(): bool
    {
        return $this->user()->role === 'admin';
    }

    private function deny(string $message = 'Akses ditolak.', int $code = 403)
    {
        return response()->json(['message' => $message], $code);
    }

    private function onlyOwnerUnlessAdmin(Lamaran $lamaran): ?\Illuminate\Http\JsonResponse
    {
        if (!$this->isAdmin() && $lamaran->user_id !== auth()->id()) {
            return $this->deny('Akses ditolak.', 403);
        }

        return null;
    }

    public function index()
    {
        $userId = auth()->id();

        $data = $this->isAdmin()
            ? Lamaran::with(['user', 'lowongan'])->latest()->get()
            : Lamaran::with('lowongan')->where('user_id', $userId)->latest()->get();

        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        // Pelamar yang create
        if ($this->isAdmin()) {
            return $this->deny('Admin tidak membuat lamaran via API.', 403);
        }

        $validated = $request->validate([
            'lowongan_id' => 'required|exists:lowongans,id',
            'deskripsi_lamaran' => 'required|string',
            'cv_file' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $path = $request->file('cv_file')->store('cv', 'public');

        $lamaran = Lamaran::create([
            'user_id' => auth()->id(),
            'lowongan_id' => (int) $validated['lowongan_id'],
            'deskripsi_lamaran' => $validated['deskripsi_lamaran'],
            'cv_file' => $path,
        ])->load('lowongan');

        return response()->json([
            'message' => 'Lamaran berhasil dibuat.',
            'data' => $lamaran,
            'cv_url' => asset('storage/' . $lamaran->cv_file),
        ], 201);
    }

    public function show(Lamaran $lamaran)
    {
        if ($resp = $this->onlyOwnerUnlessAdmin($lamaran)) {
            return $resp;
        }

        $lamaran->load(['user', 'lowongan']);

        return response()->json([
            'data' => $lamaran,
            'cv_url' => $lamaran->cv_file ? asset('storage/' . $lamaran->cv_file) : null,
        ]);
    }

    public function update(Request $request, Lamaran $lamaran)
    {
        if ($resp = $this->onlyOwnerUnlessAdmin($lamaran)) {
            return $resp;
        }


        if ($this->isAdmin()) {
            return $this->deny('Admin tidak mengedit lamaran.', 403);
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

            if ($lamaran->cv_file && Storage::disk('public')->exists($lamaran->cv_file)) {
                Storage::disk('public')->delete($lamaran->cv_file);
            }

            $update['cv_file'] = $request->file('cv_file')->store('cv', 'public');
        }

        $lamaran->update($update);
        $lamaran->refresh()->load(['lowongan']);

        return response()->json([
            'message' => 'Lamaran berhasil diperbarui.',
            'data' => $lamaran,
            'cv_url' => $lamaran->cv_file ? asset('storage/' . $lamaran->cv_file) : null,
        ]);
    }

    public function destroy(Lamaran $lamaran)
    {

        if (!$this->isAdmin()) {
            return $this->deny('Hanya admin yang dapat menghapus.', 403);
        }


        if ($lamaran->cv_file && Storage::disk('public')->exists($lamaran->cv_file)) {
            Storage::disk('public')->delete($lamaran->cv_file);
        }

        $lamaran->delete();

        return response()->json(['message' => 'Lamaran berhasil dihapus.']);
    }
}
