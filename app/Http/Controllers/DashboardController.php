<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'jumlahBuku' => Book::count(),
            'jumlahAnggota' => User::where('role', 'anggota')->count(),
            'jumlahPetugas' => User::where('role', 'petugas')->count(),
            'jumlahPinjaman' => Loan::count(),
        ]);
    }
}