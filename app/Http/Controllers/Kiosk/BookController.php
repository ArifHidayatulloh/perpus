<?php

namespace App\Http\Controllers\Kiosk;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        // filter by search
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('judul', 'like', "%{$q}%");
        }

        // filter by jenis
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // filter by kelas (kelas stored as JSON array)
        if ($request->filled('kelas')) {
            $kelas = $request->kelas;
            // whereJsonContains is supported for JSON columns
            $query->whereJsonContains('kelas', $kelas);
        }

        $books = $query->paginate(12);

        // get distinct jenis values for filter dropdown
        $jenisList = Book::query()->whereNotNull('jenis')->groupBy('jenis')->pluck('jenis')->toArray();

        $kelasOptions = ['X','XI','XII'];

        return view('kiosk.books.index', compact('books','jenisList','kelasOptions'));
    }
}
