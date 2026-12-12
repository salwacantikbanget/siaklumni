<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // data alumni milik user yang sedang login (bisa null kalau belum diisi)
        $alumni = $request->user()->alumni;

        return view('alumni.dashboard', compact('alumni'));
    }
}