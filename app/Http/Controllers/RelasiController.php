<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class RelasiController extends Controller
{
    public function index(): View
    {
        return view('relasi.index');
    }
}
