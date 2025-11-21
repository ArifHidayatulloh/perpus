<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Admin;
use App\Models\GuestBook;

class ReportGuestBookMonthlyTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function guest_book_monthly_index_and_exports_work()
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin');

        // create sample guest book entries
        GuestBook::factory()->count(3)->create(['nis' => '111']);
        GuestBook::factory()->count(1)->create(['nis' => '222']);

        $resp = $this->get(route('admin.reports.guest-book.monthly', ['month' => now()->format('m'), 'year' => now()->format('Y')]));
        $resp->assertStatus(200);

        $pdf = $this->get(route('admin.reports.guest-book.monthly.pdf', ['month' => now()->format('m'), 'year' => now()->format('Y')]));
        $pdf->assertStatus(200);

        $excel = $this->get(route('admin.reports.guest-book.monthly.excel', ['month' => now()->format('m'), 'year' => now()->format('Y')]));
        $excel->assertStatus(200);
    }
}
