<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Admin;
use App\Models\Book;
use App\Models\Loan;
use Carbon\Carbon;

class ReportFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_loans_export_filters_by_date()
    {
        $admin = Admin::factory()->create();
        $book = Book::factory()->create();

        $loan1 = Loan::factory()->create(['book_id' => $book->id, 'tanggal_pinjam' => Carbon::parse('2025-01-01')->toDateString()]);
        $loan2 = Loan::factory()->create(['book_id' => $book->id, 'tanggal_pinjam' => Carbon::parse('2025-06-01')->toDateString()]);

        $this->actingAs($admin, 'admin');
        $response = $this->get(route('admin.reports.loans.pdf', ['start_date' => '2025-05-01', 'end_date' => '2025-12-31']));
        $response->assertStatus(200);
        $response->assertSee($loan2->kode_peminjaman);
        $response->assertDontSee($loan1->kode_peminjaman);
    }
}
