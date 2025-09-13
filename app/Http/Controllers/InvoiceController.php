<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Menampilkan halaman invoice untuk dicetak.
     */
    public function show(Sale $sale)
    {
        // Memuat relasi 'details' dan 'details.product' untuk efisiensi query
        $sale->load('details', 'details.product', 'member');

        return view('invoice.show', compact('sale'));
    }
}
