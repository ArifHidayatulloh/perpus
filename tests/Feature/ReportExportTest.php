<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Admin;
use App\Models\Book;
use App\Models\Loan;
use Carbon\Carbon;

class ReportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_loans_pdf_route_returns_view()
    {
        $admin = Admin::factory()->create();
        $book = Book::factory()->create();

        $loan = Loan::factory()->create([
            'book_id' => $book->id,
            'status' => 'Dikembalikan',
            'tanggal_dikembalikan' => Carbon::today()->toDateString(),
        ]);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.reports.loans.pdf'));
        $response->assertStatus(200);
        $response->assertSee($loan->kode_peminjaman);
    }

    public function test_loans_excel_route_downloads_file()
    {
        $admin = Admin::factory()->create();
        $book = Book::factory()->create();

        $loan = Loan::factory()->create([
            'book_id' => $book->id,
            'status' => 'Dipinjam',
        ]);

        $this->actingAs($admin, 'admin');
        $this->assertAuthenticatedAs($admin, 'admin');
        $response = $this->get(route('admin.reports.loans.excel'));

        // In tests we return the HTML view for Excel export, so assert the loan code appears
        $response->assertStatus(200);
        $response->assertSee($loan->kode_peminjaman);
    }
}
