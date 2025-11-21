<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fine;
use Illuminate\Support\Facades\DB;

class FineController extends Controller
{
    public function index(Request $request)
    {
        $query = Fine::with('loan');
        if ($request->filled('q')) {
            $query->where('nama_siswa', 'like', "%{$request->q}%")->orWhere('nis', 'like', "%{$request->q}%");
        }
        if ($request->filled('status')) {
            $query->where('status_bayar', $request->status);
        }

        $fines = $query->orderBy('created_at','desc')->paginate(20);
        return view('admin.fines.index', compact('fines'));
    }

    public function show(Fine $fine)
    {
        $fine->load('loan');
        return view('admin.fines.show', compact('fine'));
    }

    public function pay(Request $request, Fine $fine)
    {
        if ($fine->status_bayar === 'Lunas') {
            return redirect()->back()->with('warning', 'Denda sudah dilunasi');
        }

        DB::transaction(function() use ($fine) {
            $fine->status_bayar = 'Lunas';
            $fine->tanggal_bayar = now()->toDateString();
            $fine->admin_id = auth()->guard('admin')->id() ?? $fine->admin_id;
            $fine->save();
        });

        return redirect()->route('admin.fines.show', $fine->id)->with('success', 'Denda telah ditandai Lunas');
    }
}
