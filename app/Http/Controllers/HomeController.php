<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
{
    // Produk handphone
    $handphones = Product::where('category', 'handphone')->get();

    // Produk komponen PC
    $komponen_pc = Product::where('category', 'komponen_pc')->get();

    // Billboard (ambil 2–3 produk dengan gambar)
    $billboards = Product::whereNotNull('image')
        ->latest()
        ->take(3)
        ->get();

    return view('landing.index', compact(
        'handphones',
        'komponen_pc',
        'billboards'
    ));
}
}
