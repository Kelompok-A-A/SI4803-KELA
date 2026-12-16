<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class TrendReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::syncDefinitions();
    }

    /**
     * TC01 - Guest tidak dapat mengakses halaman laporan tren.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('leader.trend-report.index'))
            ->assertRedirect('/login');
    }

    /**
     * TC02 - Leader dapat membuka halaman laporan tren.
     */
    public function test_leader_can_access_trend_report(): void
    {
        $this->actingAs($this->leader())
            ->get(route('leader.trend-report.index'))
            ->assertOk()
            ->assertSee('Laporan Tren');
    }

    /**
     * TC03 - Laporan hanya menampilkan kegiatan yang disetujui.
     */
    public function test_report_only_displays_approved_events(): void
    {
        Event::factory()->approved()->create([
            'title' => 'Kegiatan Disetujui',
        ]);

        Event::factory()->create([
            'title' => 'Kegiatan Menunggu',
        ]);

        Event::factory()->rejected()->create([
            'title' => 'Kegiatan Ditolak',
        ]);

        $this->actingAs($this->leader())
            ->get(route('leader.trend-report.index'))
            ->assertOk()
            ->assertSee('Kegiatan Disetujui')
            ->assertDontSee('Kegiatan Menunggu')
            ->assertDontSee('Kegiatan Ditolak');
    }

    /**
     * TC04 - Leader tetap dapat membuka laporan ketika belum ada kegiatan.
     */
    public function test_report_can_be_opened_without_approved_events(): void
    {
        $this->actingAs($this->leader())
            ->get(route('leader.trend-report.index'))
            ->assertOk()
            ->assertSee('Belum terdapat kegiatan yang disetujui untuk dianalisis.');
    }

    /**
     * TC05 - Leader dapat mengunduh laporan PDF.
     */
    public function test_leader_can_download_trend_report_pdf(): void
    {
        $this->actingAs($this->leader())
            ->get(route('leader.trend-report.pdf'))
            ->assertOk()
            ->assertDownload('laporan-tren-kegiatan.pdf');
    }

    /**
     * TC06 - Leader dapat mengunduh laporan Excel.
     */
    public function test_leader_can_download_trend_report_excel(): void
    {
        Excel::fake();

        $this->actingAs($this->leader())
            ->get(route('leader.trend-report.excel'))
            ->assertOk();

        Excel::assertDownloaded('laporan-tren-kegiatan.xlsx');
    }

    /**
     * TC07 - User selain Leader tidak dapat mengakses laporan tren.
     */
    public function test_only_leader_can_access_trend_report(): void
    {
        foreach ([
            Role::ADMIN,
            Role::ANALYST,
            Role::CHRONICLER,
        ] as $roleName) {
            $user = User::factory()->create();
            $user->assignRole($roleName);

            $this->actingAs($user)
                ->get(route('leader.trend-report.index'))
                ->assertForbidden();

            $this->actingAs($user)
                ->get(route('leader.trend-report.pdf'))
                ->assertForbidden();

            $this->actingAs($user)
                ->get(route('leader.trend-report.excel'))
                ->assertForbidden();
        }
    }

    /**
     * Membuat user dengan role Leader.
     */
    private function leader(): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::LEADER);

        return $user;
    }
}