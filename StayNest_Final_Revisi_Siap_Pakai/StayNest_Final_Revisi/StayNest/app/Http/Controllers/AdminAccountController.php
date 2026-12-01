<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdminAccountRequest;
use App\Http\Requests\UpdateAdminAccountRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Support\Facades\Hash;

class AdminAccountController extends Controller
{
    public function index()
    {
        $adminAccounts = User::where('role', 'admin')
            ->with('creator')
            ->latest()
            ->get();

        return view('dashboard-pemilik.admin-account.index', compact('adminAccounts'));
    }

    public function create()
    {
        return view('dashboard-pemilik.admin-account.create');
    }

    public function store(StoreAdminAccountRequest $request)
    {
        $admin = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => Hash::make($request->input('password')),
            'role' => 'admin',
            'created_by' => auth()->id(),
            'email_verified_at' => now(),
        ]);

        ActivityLogger::log(auth()->user(), "Membuat akun admin: {$admin->name}", $admin);

        return redirect()
            ->route('dashboard-pemilik.admin-account.index')
            ->with('success', 'Akun admin berhasil dibuat.');
    }

    public function edit(User $adminAccount)
    {
        abort_unless($adminAccount->role === 'admin', 404);

        return view('dashboard-pemilik.admin-account.edit', ['admin' => $adminAccount]);
    }

    public function update(UpdateAdminAccountRequest $request, User $adminAccount)
    {
        abort_unless($adminAccount->role === 'admin', 404);

        $adminAccount->fill([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
        ]);

        if ($request->filled('password')) {
            $adminAccount->password = Hash::make($request->input('password'));
        }

        $adminAccount->save();

        ActivityLogger::log(auth()->user(), "Memperbarui akun admin: {$adminAccount->name}", $adminAccount);

        return redirect()
            ->route('dashboard-pemilik.admin-account.index')
            ->with('success', 'Akun admin berhasil diperbarui.');
    }

    public function destroy(User $adminAccount)
    {
        abort_unless($adminAccount->role === 'admin', 404);

        $nama = $adminAccount->name;
        $adminAccount->delete();

        ActivityLogger::log(auth()->user(), "Menghapus akun admin: {$nama}");

        return redirect()
            ->route('dashboard-pemilik.admin-account.index')
            ->with('success', 'Akun admin berhasil dihapus.');
    }
}
