<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUnitRequest;
use App\Http\Requests\UpdateUnitRequest;
use App\Models\Facility;
use App\Models\Properti;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class UnitController extends Controller
{
    public function index(Properti $properti)
    {
        abort_unless(auth()->id() === $properti->owner_id, 403);

        $units = $properti->units()->with('facilities')->latest()->get();

        return view('dashboard-pemilik.unit.index', compact('properti', 'units'));
    }

    public function create(Properti $properti)
    {
        abort_unless(auth()->id() === $properti->owner_id, 403);
        $this->authorize('create', Unit::class);

        $facilities = Facility::orderBy('name')->get();

        return view('dashboard-pemilik.unit.create', compact('properti', 'facilities'));
    }

    public function store(StoreUnitRequest $request, Properti $properti)
    {
        $unit = Unit::create([
            'properti_id' => $properti->id,
            'owner_id' => $properti->owner_id,
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
            'price_unit' => $request->input('price_unit'),
            'room_size' => $request->input('room_size'),
            'status' => 'tersedia',
        ]);

        $unit->facilities()->sync($request->input('facilities', []));
        $this->storePhotos($unit, $request);

        return redirect()
            ->route('dashboard-pemilik.properti.units.index', $properti)
            ->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit(Properti $properti, Unit $unit)
    {
        $this->authorize('update', $unit);

        $facilities = Facility::orderBy('name')->get();

        return view('dashboard-pemilik.unit.edit', compact('properti', 'unit', 'facilities'));
    }

    public function update(UpdateUnitRequest $request, Properti $properti, Unit $unit)
    {
        if ($request->input('status') === 'tersedia') {
            $this->ensureNoActiveRental($unit);
        }

        $unit->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
            'price_unit' => $request->input('price_unit'),
            'room_size' => $request->input('room_size'),
            'status' => $request->input('status', $unit->status),
        ]);

        $unit->facilities()->sync($request->input('facilities', []));
        $this->storePhotos($unit, $request);

        return redirect()
            ->route('dashboard-pemilik.properti.units.index', $properti)
            ->with('success', 'Unit berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Unit $unit)
    {
        $this->authorize('updateStatus', $unit);

        $validated = $request->validate([
            'status' => ['required', 'in:tersedia,tidak_tersedia'],
        ]);

        if ($validated['status'] === 'tersedia') {
            $this->ensureNoActiveRental($unit);
        }

        $unit->update(['status' => $validated['status']]);

        return back()->with('success', 'Status kamar berhasil diperbarui.');
    }

    public function destroy(Properti $properti, Unit $unit)
    {
        $this->authorize('delete', $unit);

        foreach ($unit->photos as $photo) {
            Storage::disk('public')->delete($photo->photo_url);
        }

        $unit->delete();

        return redirect()
            ->route('dashboard-pemilik.properti.units.index', $properti)
            ->with('success', 'Unit berhasil dihapus.');
    }

    protected function ensureNoActiveRental(Unit $unit): void
    {
        if ($unit->pengajuanSewa()->where('status', 'aktif')->exists()) {
            throw ValidationException::withMessages([
                'status' => 'Unit tidak dapat ditandai tersedia selama masih memiliki sewa aktif.',
            ]);
        }
    }

    protected function storePhotos(Unit $unit, $request): void
    {
        if (! $request->hasFile('photos')) {
            return;
        }

        foreach ($request->file('photos') as $photo) {
            $path = $photo->store('unit', 'public');
            $unit->photos()->create(['photo_url' => $path]);
        }
    }
}
