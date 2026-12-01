<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropertiRequest;
use App\Http\Requests\UpdatePropertiRequest;
use App\Models\Properti;
use Illuminate\Support\Facades\Storage;

class PropertiController extends Controller
{
    public function index()
    {
        $properti = Properti::where('owner_id', auth()->id())
            ->withCount('units')
            ->latest()
            ->get();

        return view('dashboard-pemilik.properti.index', compact('properti'));
    }

    public function create()
    {
        $this->authorize('create', Properti::class);

        return view('dashboard-pemilik.properti.create');
    }

    public function store(StorePropertiRequest $request)
    {
        $properti = Properti::create([
            'owner_id' => auth()->id(),
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'address' => $request->input('address'),
            'city' => $request->input('city'),
            'lat' => $request->input('lat'),
            'lng' => $request->input('lng'),
        ]);

        $this->storePhotos($properti, $request);

        return redirect()
            ->route('dashboard-pemilik.properti.index')
            ->with('success', 'Properti berhasil ditambahkan.');
    }

    public function edit(Properti $properti)
    {
        $this->authorize('update', $properti);

        return view('dashboard-pemilik.properti.edit', compact('properti'));
    }

    public function update(UpdatePropertiRequest $request, Properti $properti)
    {
        $properti->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'address' => $request->input('address'),
            'city' => $request->input('city'),
            'lat' => $request->input('lat'),
            'lng' => $request->input('lng'),
        ]);

        $this->storePhotos($properti, $request);

        return redirect()
            ->route('dashboard-pemilik.properti.index')
            ->with('success', 'Properti berhasil diperbarui.');
    }

    public function destroy(Properti $properti)
    {
        $this->authorize('delete', $properti);

        foreach ($properti->photos as $photo) {
            Storage::disk('public')->delete($photo->photo_url);
        }

        $properti->delete();

        return redirect()
            ->route('dashboard-pemilik.properti.index')
            ->with('success', 'Properti berhasil dihapus.');
    }

    protected function storePhotos(Properti $properti, $request): void
    {
        if (! $request->hasFile('photos')) {
            return;
        }

        foreach ($request->file('photos') as $photo) {
            $path = $photo->store('properti', 'public');
            $properti->photos()->create(['photo_url' => $path]);
        }
    }
}
