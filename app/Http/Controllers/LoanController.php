<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['anggota', 'book', 'petugas'])->latest()->get();
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $anggota = User::where('role', 'anggota')->get();
        $books = Book::where('stok', '>', 0)->get();

        return view('loans.create', compact('anggota', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'book_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->stok <= 0) {
            return back()->with('error', 'Stok buku habis');
        }

        Loan::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'petugas_id' => auth()->id(),
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dipinjam',
        ]);

        $book->decrement('stok');

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil');
    }

    public function edit(Loan $loan)
    {
        return view('loans.edit', compact('loan'));
    }

    public function update(Request $request, Loan $loan)
    {
        if ($request->status == 'dikembalikan' && !$loan->tanggal_dikembalikan) {
            $loan->update([
                'status' => 'dikembalikan',
                'tanggal_dikembalikan' => now(),
            ]);

            $loan->book->increment('stok');
        }

        return redirect()->route('loans.index')->with('success', 'Data peminjaman diperbarui');
    }

    public function riwayatSaya()
    {
        $loans = Loan::with('book')->where('user_id', auth()->id())->latest()->get();
        return view('loans.riwayat', compact('loans'));
    }
}