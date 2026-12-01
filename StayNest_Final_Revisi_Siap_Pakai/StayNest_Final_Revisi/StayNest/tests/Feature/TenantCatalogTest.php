<?php

namespace Tests\Feature;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TenantCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_catalog_shows_at_least_ten_available_units_with_photos_on_both_pages(): void
    {
        $this->seed();

        $this->assertGreaterThanOrEqual(10, Unit::where('status', 'tersedia')->count());

        $home = $this->get(route('home'))
            ->assertOk()
            ->assertViewHas('units', fn ($units) => $units->count() >= 10);

        $homeUnits = $home->viewData('units');
        $this->assertTrue($homeUnits->every(fn (Unit $unit) => $unit->photos->isNotEmpty()));
        $this->assertTrue($homeUnits->every(fn (Unit $unit) => Storage::disk('public')->exists($unit->photos->first()->photo_url)));
        $this->assertGreaterThanOrEqual($homeUnits->count(), substr_count($home->getContent(), '<img'));
        $this->assertStringContainsString('/storage/demo/units/', $home->getContent());

        $listing = $this->get(route('unit.index'))
            ->assertOk()
            ->assertViewHas('units', fn ($units) => $units->count() >= 10);

        $this->assertTrue($listing->viewData('units')->every(fn (Unit $unit) => $unit->photos->isNotEmpty()));
        $this->assertTrue($listing->viewData('units')->every(fn (Unit $unit) => Storage::disk('public')->exists($unit->photos->first()->photo_url)));
        $this->assertGreaterThanOrEqual($listing->viewData('units')->count(), substr_count($listing->getContent(), '<img'));
        $this->assertTrue(Storage::disk('public')->exists('demo/units/unit-1.jpg'));
    }

    public function test_tenant_history_and_owner_dashboard_render_with_seeded_data(): void
    {
        $this->seed();

        $tenant = User::where('email', 'dewi@staynest.test')->firstOrFail();
        $owner = User::where('email', 'budi@staynest.test')->firstOrFail();
        $admin = User::where('email', 'wawan@staynest.test')->firstOrFail();

        $this->actingAs($tenant)
            ->get(route('pengajuan-sewa.index'))
            ->assertOk()
            ->assertSee('Riwayat Sewa');

        $this->actingAs($tenant)
            ->get(route('booking-survey.index'))
            ->assertOk()
            ->assertSee('Booking Survey');

        $this->actingAs($owner)
            ->get(route('dashboard-pemilik.index'))
            ->assertOk()
            ->assertSee('Properti Anda')
            ->assertSee('Pembayaran terbaru')
            ->assertSee('<table', false);

        $this->actingAs($admin)
            ->get(route('dashboard-admin.index'))
            ->assertOk()
            ->assertSee('Dashboard Admin');
    }
}
