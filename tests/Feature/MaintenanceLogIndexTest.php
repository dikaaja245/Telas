<?php

namespace Tests\Feature;

use App\Models\MaintenanceLog;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MaintenanceLogIndexTest extends TestCase
{
    use DatabaseMigrations;

    public function test_index_displays_logs_whose_asset_has_been_deleted(): void
    {
        $user = User::factory()->create();
        $log = $this->createLogWithoutAsset();

        $response = $this->actingAs($user)->get(route('admin.maintenance.index'));

        $response->assertOk();
        $response->assertSee('Aset tidak ditemukan');
        $response->assertSee($log->issue_description);
    }

    public function test_resolve_does_not_fail_when_asset_has_been_deleted(): void
    {
        $user = User::factory()->create();
        $log = $this->createLogWithoutAsset();

        $response = $this->actingAs($user)->patch(route('admin.maintenance.resolve', $log), [
            'repair_action' => 'Ganti kabel',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('maintenance_logs', [
            'id' => $log->id,
            'status' => 'resolved',
            'repair_action' => 'Ganti kabel',
        ]);
    }

    public function test_export_csv_streams_maintenance_logs(): void
    {
        $user = User::factory()->create();
        $log = $this->createLogWithoutAsset();

        $response = $this->actingAs($user)->get(route('admin.maintenance.export'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString($log->issue_description, $response->streamedContent());
    }

    public function test_print_page_renders_maintenance_logs(): void
    {
        $user = User::factory()->create();
        $log = $this->createLogWithoutAsset();

        $response = $this->actingAs($user)->get(route('admin.maintenance.print'));

        $response->assertOk();
        $response->assertSee('Laporan Log Pemeliharaan Aset');
        $response->assertSee($log->issue_description);
        $response->assertSee('Aset tidak ditemukan');
    }

    private function createLogWithoutAsset(): MaintenanceLog
    {
        Schema::disableForeignKeyConstraints();

        $log = MaintenanceLog::create([
            'asset_id' => 999,
            'issue_description' => 'Korsleting',
            'status' => 'in_progress',
        ]);

        Schema::enableForeignKeyConstraints();

        return $log;
    }
}
