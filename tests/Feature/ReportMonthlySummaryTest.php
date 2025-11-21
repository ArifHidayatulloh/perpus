<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Admin;

class ReportMonthlySummaryTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function monthly_index_and_exports_return_views_or_downloads()
    {
        // create admin and act as admin guard
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin');

        $response = $this->get(route('admin.reports.monthly'));
        $response->assertStatus(200);

        $pdf = $this->get(route('admin.reports.monthly.pdf', ['month' => '01', 'year' => '2025']));
        $pdf->assertStatus(200);

        $excel = $this->get(route('admin.reports.monthly.excel', ['month' => '01', 'year' => '2025']));
        $excel->assertStatus(200);
    }
}
