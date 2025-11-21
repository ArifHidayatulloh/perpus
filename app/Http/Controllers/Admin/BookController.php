<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();
        if ($request->filled('q')) {
            $query->where('judul', 'like', "%{$request->q}%");
        }

        $books = $query->orderBy('created_at','desc')->paginate(15);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $kelasOptions = ['X','XI','XII'];
        $jenisOptions = ['Novel','Komik','LKS','Buku Paket','Referensi','Lainnya'];
        return view('admin.books.create', compact('kelasOptions','jenisOptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_buku' => 'required|string|unique:books,kode_buku',
            'judul' => 'required|string',
            'penerbit' => 'nullable|string',
            'tahun_terbit' => 'nullable|digits:4',
            'jenis' => 'nullable|string',
            'kelas' => 'nullable|array',
            'stok_total' => 'required|integer|min:0',
            'stok_tersedia' => 'required|integer|min:0',
        ]);

        if (!empty($data['kelas'])) {
            $data['kelas'] = json_encode($data['kelas']);
        }

        Book::create($data);
        return redirect()->route('admin.books.index')->with('success','Buku berhasil ditambahkan');
    }

    public function edit(Book $book)
    {
        $kelasOptions = ['X','XI','XII'];
        $jenisOptions = ['Novel','Komik','LKS','Buku Paket','Referensi','Lainnya'];
        return view('admin.books.edit', compact('book','kelasOptions','jenisOptions'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'kode_buku' => "required|string|unique:books,kode_buku,{$book->id}",
            'judul' => 'required|string',
            'penerbit' => 'nullable|string',
            'tahun_terbit' => 'nullable|digits:4',
            'jenis' => 'nullable|string',
            'kelas' => 'nullable|array',
            'stok_total' => 'required|integer|min:0',
            'stok_tersedia' => 'required|integer|min:0',
        ]);

        if (!empty($data['kelas'])) {
            $data['kelas'] = json_encode($data['kelas']);
        }

        $book->update($data);
        return redirect()->route('admin.books.index')->with('success','Buku berhasil diupdate');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books.index')->with('success','Buku berhasil dihapus');
    }
}
