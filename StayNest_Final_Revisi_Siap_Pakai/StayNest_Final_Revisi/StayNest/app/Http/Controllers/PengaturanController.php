<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePengaturanRequest;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    protected array $keys = [
        'nama_aplikasi', 'whatsapp_kontak', 'alamat_kontak', 'biaya_admin_default',
        'deposit_default', 'nama_bank', 'nomor_rekening', 'nama_pemilik_rekening', 'qris_image',
    ];

    public function edit()
    {
        $settings = collect($this->keys)->mapWithKeys(fn ($key) => [$key => Setting::get($key)]);
        return view('dashboard-pemilik.pengaturan.edit', compact('settings'));
    }

    public function update(UpdatePengaturanRequest $request)
    {
        foreach (array_diff($this->keys, ['qris_image']) as $key) {
            Setting::set($key, $request->input($key));
        }

        if ($request->hasFile('qris_image')) {
            $old = Setting::get('qris_image');
            $path = $request->file('qris_image')->store('pengaturan', 'public');
            Setting::set('qris_image', $path);
            if ($old) Storage::disk('public')->delete($old);
        }

        return redirect()->route('dashboard-pemilik.pengaturan.edit')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
