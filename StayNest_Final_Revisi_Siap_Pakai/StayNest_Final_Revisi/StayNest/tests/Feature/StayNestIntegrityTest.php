<?php

namespace Tests\Feature;

use App\Models\BookingSurvey;
use App\Models\Pembayaran;
use App\Models\PengajuanSewa;
use App\Models\Pengeluaran;
use App\Models\Properti;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StayNestIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_proof_is_served_from_private_storage_to_authorized_user(): void
    {
        Storage::fake('private');
        $owner = $this->user('pemilik');
        $tenant = $this->user('penyewa');
        $unit = $this->unit($owner);
        $application = $this->application($unit, $tenant, 'menunggu_pembayaran');
        $payment = Pembayaran::create([
            'pengajuan_sewa_id' => $application->id,
            'jumlah' => 100000,
            'tanggal_bayar' => now()->toDateString(),
            'status' => 'menunggu_verifikasi',
            'bukti_pembayaran' => 'bukti-pembayaran/bukti.jpg',
            'dicatat_oleh' => $tenant->id,
        ]);
        Storage::disk('private')->put($payment->bukti_pembayaran, 'proof-content');

        $this->actingAs($owner)
            ->get(route('pembayaran.proof', $payment))
            ->assertOk();

        $this->assertFalse(Storage::disk('public')->exists($payment->bukti_pembayaran));

        $otherTenant = $this->user('penyewa');
        $this->actingAs($otherTenant)
            ->get(route('pembayaran.proof', $payment))
            ->assertForbidden();
    }

    public function test_financial_report_counts_only_verified_payments(): void
    {
        $owner = $this->user('pemilik');
        $tenant = $this->user('penyewa');
        $unit = $this->unit($owner);
        $application = $this->application($unit, $tenant, 'aktif');

        foreach ([['terverifikasi', 120000], ['menunggu_verifikasi', 80000], ['ditolak', 50000]] as [$status, $amount]) {
            Pembayaran::create([
                'pengajuan_sewa_id' => $application->id,
                'jumlah' => $amount,
                'tanggal_bayar' => now()->toDateString(),
                'status' => $status,
                'dicatat_oleh' => $owner->id,
            ]);
        }

        $this->actingAs($owner)
            ->get(route('dashboard-pemilik.laporan-keuangan.index'))
            ->assertOk()
            ->assertViewHas('totalPemasukan', 120000.0)
            ->assertViewHas('pembayaran', fn ($payments) => $payments->count() === 1);
    }

    public function test_owner_cannot_attach_expense_to_another_owners_property(): void
    {
        $owner = $this->user('pemilik');
        $otherOwner = $this->user('pemilik');
        $foreignProperty = $this->property($otherOwner);

        $this->actingAs($owner)->post(route('dashboard-pemilik.pengeluaran.store'), [
            'properti_id' => $foreignProperty->id,
            'kategori' => 'Perawatan',
            'jumlah' => 100000,
            'tanggal' => now()->toDateString(),
        ])->assertSessionHasErrors('properti_id');

        $this->assertDatabaseCount('pengeluaran', 0);
    }

    public function test_owner_cannot_skip_application_status_transitions(): void
    {
        $owner = $this->user('pemilik');
        $tenant = $this->user('penyewa');
        $unit = $this->unit($owner);
        $application = $this->application($unit, $tenant, 'diajukan');
        Pembayaran::create([
            'pengajuan_sewa_id' => $application->id,
            'jumlah' => 100000,
            'tanggal_bayar' => now()->toDateString(),
            'status' => 'terverifikasi',
            'dicatat_oleh' => $owner->id,
        ]);

        $this->actingAs($owner)
            ->patch(route('pengajuan-sewa.update-status', $application), ['status' => 'aktif'])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('pengajuan_sewa', ['id' => $application->id, 'status' => 'diajukan']);
    }

    public function test_unavailable_units_reject_new_application_and_survey_requests(): void
    {
        $owner = $this->user('pemilik');
        $tenant = $this->user('penyewa');
        $unit = $this->unit($owner, 'tidak_tersedia');

        $this->actingAs($tenant)
            ->post(route('pengajuan-sewa.store', $unit), ['message' => 'Saya berminat'])
            ->assertStatus(409);
        $this->post(route('booking-survey.store', $unit), ['scheduled_at' => now()->addDay()->format('Y-m-d\TH:i')])
            ->assertStatus(409);

        $this->assertDatabaseCount('pengajuan_sewa', 0);
        $this->assertDatabaseCount('booking_survey', 0);
    }

    public function test_active_rental_cannot_be_made_available_and_owner_routes_require_owner_role(): void
    {
        $owner = $this->user('pemilik');
        $tenant = $this->user('penyewa');
        $unit = $this->unit($owner, 'tidak_tersedia');
        $this->application($unit, $tenant, 'aktif');

        $this->actingAs($owner)
            ->patch(route('kelola.kamar.update-status', $unit), ['status' => 'tersedia'])
            ->assertSessionHasErrors('status');
        $this->assertDatabaseHas('units', ['id' => $unit->id, 'status' => 'tidak_tersedia']);

        $this->actingAs($tenant)
            ->get(route('dashboard-pemilik.pengajuan-sewa.index'))
            ->assertForbidden();
    }

    private function user(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'verification_status' => 'terverifikasi',
        ]);
    }

    private function property(User $owner): Properti
    {
        return Properti::create([
            'owner_id' => $owner->id,
            'name' => 'Properti Uji',
            'description' => 'Deskripsi properti uji',
            'address' => 'Jl. Uji 1',
            'city' => 'Bandung',
        ]);
    }

    private function unit(User $owner, string $status = 'tersedia'): Unit
    {
        $property = $this->property($owner);

        return Unit::create([
            'properti_id' => $property->id,
            'owner_id' => $owner->id,
            'name' => 'Unit Uji',
            'price' => 100000,
            'price_unit' => 'bulan',
            'status' => $status,
        ]);
    }

    private function application(Unit $unit, User $tenant, string $status): PengajuanSewa
    {
        return PengajuanSewa::create([
            'unit_id' => $unit->id,
            'owner_id' => $unit->owner_id,
            'penyewa_id' => $tenant->id,
            'status' => $status,
        ]);
    }
}
