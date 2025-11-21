<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Admin;
use App\Models\Fine;
use App\Models\Setting;
use Carbon\Carbon;

class ReturnLoanTest extends TestCase
{
    use RefreshDatabase;

    public function test_on_time_return_creates_no_fine_and_increments_stock()
    {
        // arrange
        $admin = Admin::factory()->create();
        $book = Book::factory()->create(['stok_total' => 3, 'stok_tersedia' => 2]);

        $loan = Loan::factory()->create([
            'book_id' => $book->id,
            'tanggal_pinjam' => Carbon::today()->subDays(3)->toDateString(),
            'tanggal_kembali' => Carbon::today()->toDateString(),
            'status' => 'Dipinjam'
        ]);

        // act as admin
        $response = $this->actingAs($admin, 'admin')->post(route('admin.loans.processReturn', $loan->id));

        $response->assertRedirect();

        $loan->refresh();
        $book->refresh();

        $this->assertEquals('Dikembalikan', $loan->status);
        $this->assertEquals(0, $loan->hari_terlambat);
        $this->assertEquals(0, $loan->denda);
        $this->assertEquals(3, $book->stok_tersedia);
        $this->assertDatabaseMissing('fines', ['loan_id' => $loan->id]);
    }

    public function test_late_return_creates_fine_and_marks_loan_returned()
    {
        $admin = Admin::factory()->create();
        $book = Book::factory()->create(['stok_total' => 2, 'stok_tersedia' => 1]);

        // set fine per day
        Setting::create(['key' => 'FINE_PER_DAY', 'value' => 5000, 'type' => 'decimal', 'description' => 'Fine per day']);

        // loan due 5 days ago
        $loan = Loan::factory()->create([
            'book_id' => $book->id,
            'tanggal_pinjam' => Carbon::today()->subDays(15)->toDateString(),
            'tanggal_kembali' => Carbon::today()->subDays(5)->toDateString(),
            'status' => 'Dipinjam'
        ]);

        $response = $this->actingAs($admin, 'admin')->post(route('admin.loans.processReturn', $loan->id));
        $response->assertRedirect();

        $loan->refresh();
        $book->refresh();

        $this->assertEquals('Dikembalikan', $loan->status);
        $this->assertGreaterThan(0, $loan->hari_terlambat);
        $this->assertGreaterThan(0, $loan->denda);
        $this->assertDatabaseHas('fines', ['loan_id' => $loan->id]);
        $this->assertEquals(min($book->stok_total, 2), $book->stok_tersedia);
    }
}
