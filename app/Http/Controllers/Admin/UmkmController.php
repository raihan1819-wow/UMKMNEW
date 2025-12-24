<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    /**
     * Display a listing of UMKM.
     */
    public function index(Request $request)
    {
        $query = Umkm::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_usaha', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%");
            });
        }

        $umkms = $query->latest()->paginate(10);
        
        return view('admin.umkm.index', compact('umkms'));
    }

    /**
     * Show the form for creating a new UMKM.
     */
    public function create()
    {
        return view('admin.umkm.create');
    }

    /**
     * Store a newly created UMKM.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email_usaha' => 'nullable|email',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'umkm_owner',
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
            'email' => $validated['email_usaha'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'logo' => $logoPath,
        ]);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'UMKM berhasil ditambahkan.');
    }

    /**
     * Display the specified UMKM.
     */
    public function show(Umkm $umkm)
    {
        $umkm->load(['user', 'products.categories', 'products.photos']);
        return view('admin.umkm.show', compact('umkm'));
    }

    /**
     * Show the form for editing the specified UMKM.
     */
    public function edit(Umkm $umkm)
    {
        $umkm->load('user');
        return view('admin.umkm.edit', compact('umkm'));
    }

    /**
     * Update the specified UMKM.
     */
    public function update(Request $request, Umkm $umkm)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $umkm->user_id,
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email_usaha' => 'nullable|email',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        $umkm->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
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
            'email' => $validated['email_usaha'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'logo' => $validated['logo'] ?? $umkm->logo,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'UMKM berhasil diperbarui.');
    }

    /**
     * Remove the specified UMKM.
     */
    public function destroy(Umkm $umkm)
    {
        if ($umkm->logo) {
            Storage::disk('public')->delete($umkm->logo);
        }
        
        $umkm->user->delete();

        return redirect()->route('admin.umkm.index')
            ->with('success', 'UMKM berhasil dihapus.');
    }
}
