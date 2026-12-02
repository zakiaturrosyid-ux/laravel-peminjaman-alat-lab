<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Contracts\View\View;

class RelasiController extends Controller
{
    public function index(): View
    {
        $bukus = Buku::with(['kategori', 'detail', 'penulis'])
            ->orderBy('judul')
            ->get();
        $kategoris = Kategori::with('bukus')->orderBy('nama')->get();

        return view('relasi.index', compact('bukus', 'kategoris'));
    }
}