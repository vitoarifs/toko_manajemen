<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreSettingController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function index()
    {
        $profile = StoreSetting::first();
        return view('admin.shop-identity.index', compact('profile'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'store_name'  => 'required|string|max:255',
            'logo'        => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'address'     => 'nullable|string',
            'phone'       => 'nullable|string|max:30',
            'email'       => 'nullable|email',
            'footer_note' => 'nullable|string',
        ]);

        // Ambil data setting pertama (hanya satu baris)
        $setting = StoreSetting::first();

        // Upload logo jika ada
        if ($request->hasFile('logo')) {

            // hapus logo lama
            if ($setting && $setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }

            $validated['logo'] =
                $request->file('logo')->store('store/logo', 'public');
        }

        if (!$setting) {
            StoreSetting::create($validated);
        } else {
            $setting->update($validated);
        }

        return redirect()
            ->route('settings.index')
            ->with('success', 'Identitas toko berhasil disimpan');
    }
}
