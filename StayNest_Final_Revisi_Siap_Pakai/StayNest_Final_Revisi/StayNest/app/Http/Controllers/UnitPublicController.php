<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::with(['properti', 'photos', 'facilities'])
            ->where('status', 'tersedia');

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->input('price_min'));
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->input('price_max'));
        }

        if ($request->filled('city')) {
            $city = $request->input('city');
            $query->whereHas('properti', function ($q) use ($city) {
                $q->where('city', 'like', "%{$city}%");
            });
        }

        if ($request->filled('facilities')) {
            $facilityIds = (array) $request->input('facilities');
            foreach ($facilityIds as $facilityId) {
                $query->whereHas('facilities', function ($q) use ($facilityId) {
                    $q->where('facilities.id', $facilityId);
                });
            }
        }

        $units = $query->orderBy('price')->paginate(12)->withQueryString();
        $facilities = Facility::orderBy('name')->get();

        return view('unit.index', compact('units', 'facilities'));
    }

    public function show(Unit $unit)
    {
        $unit->load(['properti.photos', 'photos', 'facilities', 'owner']);

        return view('unit.show', compact('unit'));
    }
}
