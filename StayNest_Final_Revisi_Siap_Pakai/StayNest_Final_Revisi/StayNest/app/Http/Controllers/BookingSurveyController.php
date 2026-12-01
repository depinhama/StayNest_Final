<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingSurveyRequest;
use App\Models\BookingSurvey;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BookingSurveyController extends Controller
{
    protected array $allowedStatuses = ['diajukan', 'dikonfirmasi', 'ditolak', 'selesai', 'dibatalkan'];

    public function create(Unit $unit)
    {
        $this->authorize('create', BookingSurvey::class);
        abort_unless($unit->status === 'tersedia', 409, 'Unit sedang tidak tersedia.');

        return view('booking-survey.create', compact('unit'));
    }

    public function store(StoreBookingSurveyRequest $request, Unit $unit)
    {
        // datetime-local mengirim format ISO dengan huruf T; ubah ke format datetime MySQL.
        DB::transaction(function () use ($request, $unit) {
            $unit = Unit::query()->lockForUpdate()->findOrFail($unit->id);
            abort_unless($unit->status === 'tersedia', 409, 'Unit sedang tidak tersedia.');

            BookingSurvey::create([
                'unit_id' => $unit->id,
                'owner_id' => $unit->owner_id,
                'penyewa_id' => auth()->id(),
                'scheduled_at' => Carbon::parse($request->validated('scheduled_at'))->format('Y-m-d H:i:s'),
                'status' => 'diajukan',
            ]);
        });

        return redirect()
            ->route('booking-survey.index')
            ->with('success', 'Booking survey berhasil diajukan.');
    }

    public function index()
    {
        $bookingSurvey = BookingSurvey::with('unit.properti', 'unit.photos')
            ->where('penyewa_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('booking-survey.index', compact('bookingSurvey'));
    }

    public function ownerIndex()
    {
        $bookingSurvey = BookingSurvey::with('unit.properti', 'penyewa')
            ->where('owner_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('dashboard-pemilik.booking-survey.index', compact('bookingSurvey'));
    }

    public function show(BookingSurvey $bookingSurvey)
    {
        $this->authorize('view', $bookingSurvey);

        $bookingSurvey->load('unit.properti', 'penyewa');

        if (auth()->id() === $bookingSurvey->penyewa_id) {
            return view('booking-survey.show', compact('bookingSurvey'));
        }

        return view('dashboard-pemilik.booking-survey.show', compact('bookingSurvey'));
    }

    public function updateStatus(Request $request, BookingSurvey $bookingSurvey)
    {
        $this->authorize('updateStatus', $bookingSurvey);

        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', $this->allowedStatuses)],
        ]);

        $bookingSurvey->update(['status' => $validated['status']]);

        return redirect()
            ->route('dashboard-pemilik.booking-survey.index')
            ->with('success', 'Status booking survey berhasil diperbarui.');
    }

    public function cancel(BookingSurvey $bookingSurvey)
    {
        $this->authorize('cancel', $bookingSurvey);

        $bookingSurvey->update(['status' => 'dibatalkan']);

        return redirect()
            ->route('booking-survey.index')
            ->with('success', 'Booking survey berhasil dibatalkan.');
    }
}
