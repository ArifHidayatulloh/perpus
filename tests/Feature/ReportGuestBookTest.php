<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Admin;
use App\Models\GuestBook;

class ReportGuestBookTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_book_pdf_route_returns_view()
    {
        $admin = Admin::factory()->create();
        $g = GuestBook::factory()->create([ 'nama_lengkap' => 'Budi' ]);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.reports.guest-book.pdf'));
        $response->assertStatus(200);
        $response->assertSee('Budi');
    }

    public function test_guest_book_excel_route_returns_view()
    {
        $admin = Admin::factory()->create();
        $g = GuestBook::factory()->create([ 'nama_lengkap' => 'Siti' ]);

        $this->actingAs($admin, 'admin');
        $response = $this->get(route('admin.reports.guest-book.excel'));
        $response->assertStatus(200);
        $response->assertSee('Siti');
    }
}
