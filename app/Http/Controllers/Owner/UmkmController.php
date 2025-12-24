<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    /**
     * Show the form for creating UMKM.
     */
    public function create()
    {
        $user = auth()->user();
        
        if ($user->umkm) {
            return redirect()->route('owner.umkm.edit');
        }

        return view('owner.umkm.create');
    }

    /**
     * Store a newly created UMKM.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->umkm) {
            return redirect()->route('owner.umkm.edit')
                ->with('error', 'Anda sudah memiliki UMKM.');
        }

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email' => 'nullable|email',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('umkm/logos', 'public');
        }

        Umkm::create([
            'user_id' => $user->id,
            'nama_usaha' => $validated['nama_usaha'],
            'alamat' => $validated['alamat'],
            'telepon' => $validated['telepon'],
            'email' => $validated['email'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'logo' => $logoPath,
        ]);

        return redirect()->route('owner.dashboard')
            ->with('success', 'UMKM berhasil dibuat.');
    }

    /**
     * Show the form for editing UMKM.
     */
    public function edit()
    {
        $umkm = auth()->user()->umkm;

        if (!$umkm) {
            return redirect()->route('owner.umkm.create');
        }

        return view('owner.umkm.edit', compact('umkm'));
    }

    /**
     * Update the UMKM.
     */
    public function update(Request $request)
    {
        $umkm = auth()->user()->umkm;

        if (!$umkm) {
            return redirect()->route('owner.umkm.create');
        }

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email' => 'nullable|email',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($umkm->logo) {
                Storage::disk('public')->delete($umkm->logo);
            }
            $validated['logo'] = $request->file('logo')->store('umkm/logos', 'public');
        }

        $umkm->update([
            'nama_usaha' => $validated['nama_usaha'],
            'alamat' => $validated['alamat'],
            'telepon' => $validated['telepon'],
            'email' => $validated['email'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'logo' => $validated['logo'] ?? $umkm->logo,
        ]);

        return redirect()->route('owner.dashboard')
            ->with('success', 'UMKM berhasil diperbarui.');
    }
}
