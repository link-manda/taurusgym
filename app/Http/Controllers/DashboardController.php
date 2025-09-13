<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Pendapatan Hari Ini
        $revenueToday = Sale::whereDate('transaction_date', Carbon::today())->sum('total_amount');

        // 2. Total Member Aktif
        $activeMembersCount = Member::where('subscription_end_date', '>=', Carbon::now())->count();

        // 3. Member Baru Bulan Ini
        $newMembersThisMonth = Member::whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->count();

        // 4. Produk Stok Menipis (Stok <= 10)
        $lowStockProductsCount = Product::where('quantity', '<=', 10)->count();

        // 5. Data untuk Grafik Penjualan 7 Hari Terakhir
        $salesData = Sale::select(
            DB::raw('DATE(transaction_date) as date'),
            DB::raw('SUM(total_amount) as total')
        )
            ->whereBetween('transaction_date', [Carbon::now()->subDays(6)->startOfDay(), Carbon::now()->endOfDay()])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Inisialisasi data 7 hari dengan pendapatan 0 untuk memastikan grafik selalu menampilkan 7 hari
        $chartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('d M');
            $chartLabels[$date] = 0;
        }

        // Isi data pendapatan dari query
        foreach ($salesData as $data) {
            $date = Carbon::parse($data->date)->format('d M');
            if (isset($chartLabels[$date])) {
                $chartLabels[$date] = $data->total;
            }
        }

        $chartData = [
            'labels' => array_keys($chartLabels),
            'data' => array_values($chartLabels)
        ];

        // Mengirim SEMUA variabel yang dibutuhkan ke view
        return view('dashboard', compact(
            'revenueToday',
            'activeMembersCount',
            'newMembersThisMonth',
            'lowStockProductsCount',
            'chartData'
        ));
    }
}
