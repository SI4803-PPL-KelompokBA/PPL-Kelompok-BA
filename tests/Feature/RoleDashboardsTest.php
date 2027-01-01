<?php

namespace Tests\Feature;

use App\Models\EmissionFactor;
use App\Models\Land;
use App\Models\Period;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RoleDashboardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_role_receives_its_own_dashboard_without_changing_inputter_dashboard(): void
    {
        $esg = User::factory()->create(['role' => User::ROLE_ESG]);
        $auditor = User::factory()->create(['role' => User::ROLE_AUDITOR]);
        $inputter = User::factory()->create(['role' => User::ROLE_INPUTTER]);

        $this->actingAs($esg)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Monitoring Emisi');

        $this->actingAs($auditor)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Audit Emisi');

        $this->actingAs($inputter)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Inputter');
    }

    public function test_esg_dashboard_filters_land_data_and_uses_target_module_calculation(): void
    {
        $year = now()->year;
        $esg = User::factory()->create(['role' => User::ROLE_ESG]);
        $factor = $this->createFactor();
        $achievedLand = $this->createLand('Kebun Tercapai', 20);
        $otherLand = $this->createLand('Kebun Lain', 20);

        $this->createEmission($achievedLand, $factor, $year - 1, 100);
        $this->createEmission($achievedLand, $factor, $year, 70);
        $this->createEmission($otherLand, $factor, $year - 1, 100);
        $this->createEmission($otherLand, $factor, $year, 120);

        $response = $this->actingAs($esg)->get(route('dashboard', [
            'year' => $year,
            'land_id' => $achievedLand->id,
        ]));

        $response->assertOk()
            ->assertViewHas('stats', function (array $stats): bool {
                return $stats['total_lands'] === 1
                    && $stats['gross_emissions'] === 70.0
                    && $stats['achieved_count'] === 1
                    && $stats['not_achieved_count'] === 0;
            })
            ->assertViewHas('landRows', function ($lands) use ($achievedLand): bool {
                return $lands->count() === 1
                    && $lands->first()->id === $achievedLand->id
                    && $lands->first()->status_code === 'achieved'
                    && $lands->first()->reduction_percentage === 30.0;
            });

        $this->actingAs($esg)
            ->get(route('esg.targets.index', ['year' => $year]))
            ->assertOk()
            ->assertViewHas('lands', function ($lands) use ($achievedLand): bool {
                return $lands->firstWhere('id', $achievedLand->id)?->status_code === 'achieved';
            });
    }

    public function test_auditor_period_filter_scopes_emission_totals_chart_and_land_ranking(): void
    {
        $year = now()->year;
        $auditor = User::factory()->create(['role' => User::ROLE_AUDITOR]);
        $factor = $this->createFactor();
        $land = $this->createLand('Kebun Audit', 10);
        $firstPeriod = Period::create([
            'nama' => 'Semester Pertama ' . $year,
            'tanggal_mulai' => "{$year}-01-01",
            'tanggal_selesai' => "{$year}-06-30",
        ]);
        Period::create([
            'nama' => 'Semester Kedua ' . $year,
            'tanggal_mulai' => "{$year}-07-01",
            'tanggal_selesai' => "{$year}-12-31",
        ]);

        $this->createEmission($land, $factor, $year, 40, "{$year}-03-15");
        $this->createEmission($land, $factor, $year, 60, "{$year}-09-15");

        $response = $this->actingAs($auditor)->get(route('dashboard', [
            'year' => $year,
            'land_id' => $land->id,
            'period_id' => $firstPeriod->id,
        ]));

        $response->assertOk()
            ->assertViewHas('stats', function (array $stats): bool {
                return $stats['total_activities'] === 1
                    && $stats['gross_emissions'] === 40.0
                    && $stats['periods_with_data'] === 1;
            })
            ->assertViewHas('periodChart', fn ($chart) => $chart->count() === 1)
            ->assertViewHas('ranking', function ($ranking) use ($land): bool {
                return $ranking->count() === 1
                    && $ranking->first()['id'] === $land->id
                    && $ranking->first()['net_emissions'] === 40.0;
            })
            ->assertViewHas('landPeriodRows', fn (array $rows) => count($rows) === 1);
    }

    public function test_both_role_dashboards_render_when_there_is_no_emission_or_period_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ESG]))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tidak ada lahan yang sesuai filter');

        $this->actingAs(User::factory()->create(['role' => User::ROLE_AUDITOR]))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tidak ada periode atau lahan yang sesuai filter');
    }

    public function test_role_dashboards_render_when_periods_table_has_not_been_migrated(): void
    {
        Schema::dropIfExists('periods');

        $this->actingAs(User::factory()->create(['role' => User::ROLE_ESG]))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Monitoring Emisi');

        $this->actingAs(User::factory()->create(['role' => User::ROLE_AUDITOR]))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Audit Emisi');
    }

    private function createFactor(): EmissionFactor
    {
        return EmissionFactor::create([
            'kategori' => 'listrik',
            'nama_faktor' => 'Faktor uji',
            'scope' => 2,
            'nilai_emisi' => 1,
            'satuan' => 'kg CO2e',
        ]);
    }

    private function createLand(string $name, float $target): Land
    {
        return Land::create([
            'nama_lahan' => $name,
            'lokasi' => 'Lokasi uji',
            'luas_area' => 10,
            'target_pengurangan_emisi' => $target,
            'status_operasional' => 'aktif',
        ]);
    }

    private function createEmission(
        Land $land,
        EmissionFactor $factor,
        int $year,
        float $amount,
        ?string $date = null
    ): void {
        DB::table('emissions')->insert([
            'land_id' => $land->id,
            'kategori_aktivitas' => 'listrik',
            'emission_factor_id' => $factor->id,
            'jumlah_penggunaan' => $amount,
            'total_emisi_kotor' => $amount,
            'tanggal_aktivitas' => $date ?? "{$year}-03-15",
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
