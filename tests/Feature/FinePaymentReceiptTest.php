<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Admin;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Fine;
use App\Models\Setting;
use Carbon\Carbon;

class FinePaymentReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_mark_fine_as_paid_sets_fields_and_admin()
    {
        $admin = Admin::factory()->create();
        $book = Book::factory()->create();

        $loan = Loan::factory()->create([
            'book_id' => $book->id,
            'status' => 'Dikembalikan',
            'tanggal_dikembalikan' => Carbon::today()->toDateString(),
        ]);

        $fine = Fine::create([
            'kode_kwitansi' => 'KW-TEST',
            'loan_id' => $loan->id,
            'nama_siswa' => $loan->nama_lengkap,
            'nis' => $loan->nis,
            'jumlah_denda' => 10000,
            'status_bayar' => 'Belum',
        ]);

        $response = $this->actingAs($admin, 'admin')->post(route('admin.fines.pay', $fine->id));
        $response->assertRedirect();

        $fine->refresh();
        $this->assertEquals('Lunas', $fine->status_bayar);
        $this->assertNotNull($fine->tanggal_bayar);
        $this->assertEquals($admin->id, $fine->admin_id);
    }

    public function test_receipt_route_returns_view_or_pdf()
    {
        $admin = Admin::factory()->create();
        $book = Book::factory()->create();

        $loan = Loan::factory()->create([
            'book_id' => $book->id,
            'status' => 'Dikembalikan',
            'tanggal_dikembalikan' => Carbon::today()->toDateString(),
        ]);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.loans.receipt', $loan->id));
        $response->assertStatus(200);
        $response->assertSee($loan->kode_peminjaman);
    }
}
