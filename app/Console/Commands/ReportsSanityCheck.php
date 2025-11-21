<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Loan;
use App\Exports\LoansExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportsSanityCheck extends Command
{
    protected $signature = 'reports:sanity-check';
    protected $description = 'Generate sample report files (PDF and Excel) into storage/app/exports for local verification';

    public function handle()
    {
        $this->info('Starting reports sanity check...');

        $loans = Loan::with('book')->orderBy('tanggal_pinjam','desc')->limit(20)->get();

        $exportDir = storage_path('app/exports');
        if (!is_dir($exportDir)) {
            mkdir($exportDir, 0755, true);
        }

        // Excel
        try {
            Excel::store(new LoansExport($loans), 'exports/loans-sanity.xlsx');
            $this->info('Excel saved to: storage/app/exports/loans-sanity.xlsx');
        } catch (\Throwable $e) {
            $this->error('Excel generation failed: ' . $e->getMessage());
        }

        // PDF
        try {
            if (class_exists(Pdf::class)) {
                $pdf = Pdf::loadView('admin.reports.loans_pdf', ['loans' => $loans]);
                $pdf->save($exportDir . '/loans-sanity.pdf');
                $this->info('PDF saved to: storage/app/exports/loans-sanity.pdf');
            } else {
                $this->warn('DomPDF not available; skipping PDF generation.');
            }
        } catch (\Throwable $e) {
            $this->error('PDF generation failed: ' . $e->getMessage());
        }

        $this->info('Sanity check finished. Inspect files in storage/app/exports');
        return 0;
    }
}
