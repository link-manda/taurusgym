<?php

namespace App\Http\Controllers;

use App\Models\MemberSubscription;
use App\Models\Product;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Menampilkan laporan penjualan dengan fitur filter, search, dan sort.
     */
    public function salesReport(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $search = $request->input('search', '');
        $sortBy = $request->input('sortBy', 'transaction_date');
        $sortDirection = $request->input('sortDirection', 'desc');

        $query = Sale::with('user', 'member')
            ->whereBetween('transaction_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', '%' . $search . '%')
                    ->orWhereHas('user', fn($userQuery) => $userQuery->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('member', fn($memberQuery) => $memberQuery->where('name', 'like', '%' . $search . '%'));
            });
        }

        $totalRevenue = $query->sum('total_amount');

        $allowedSorts = ['invoice_number', 'transaction_date', 'total_amount'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDirection);
        }

        $sales = $query->paginate(15);

        return view('reports.sales', compact('sales', 'totalRevenue', 'startDate', 'endDate', 'search', 'sortBy', 'sortDirection'));
    }

    /**
     * Menampilkan laporan membership dengan fitur filter, search, dan sort.
     */
    public function membershipsReport(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $search = $request->input('search', '');
        $sortBy = $request->input('sortBy', 'transaction_date');
        $sortDirection = $request->input('sortDirection', 'desc');

        $query = MemberSubscription::with('member', 'membershipType')
            ->whereBetween('transaction_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('member', fn($memberQuery) => $memberQuery->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('membershipType', fn($typeQuery) => $typeQuery->where('name', 'like', '%' . $search . '%'));
            });
        }

        $totalRevenue = $query->sum('amount_paid');

        $allowedSorts = ['transaction_date', 'end_date', 'amount_paid'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDirection);
        }

        $subscriptions = $query->paginate(15);

        return view('reports.memberships', compact('subscriptions', 'totalRevenue', 'startDate', 'endDate', 'search', 'sortBy', 'sortDirection'));
    }

    /**
     * Menampilkan laporan stok dengan fitur search.
     */
    public function stockReport(Request $request)
    {
        $search = $request->input('search', '');
        $sortBy = $request->input('sortBy', 'name'); // Default sort by name
        $sortDirection = $request->input('sortDirection', 'asc'); // Default direction

        // Query dasar untuk produk
        $query = Product::query();

        // Terapkan pencarian
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        // Hitung total nilai inventaris dari SEMUA produk (tidak terpengaruh paginasi/pencarian)
        // Nilai inventaris dihitung berdasarkan harga beli (purchase_price)
        $totalInventoryValue = Product::sum(DB::raw('purchase_price * quantity'));

        // Terapkan pengurutan
        $allowedSorts = ['sku', 'name', 'quantity', 'purchase_price', 'selling_price'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDirection);
        }

        // Terapkan paginasi
        $products = $query->paginate(15);

        return view('reports.stock', compact('products', 'search', 'sortBy', 'sortDirection', 'totalInventoryValue'));
    }

    /**
     * Mengekspor laporan penjualan ke PDF dengan filter.
     */
    public function exportSales(Request $request, $type)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $search = $request->input('search', '');
        $sortBy = $request->input('sortBy', 'transaction_date');
        $sortDirection = $request->input('sortDirection', 'desc');
        $fileName = 'Laporan_Penjualan_' . Carbon::parse($startDate)->format('d-m-Y') . '_ke_' . Carbon::parse($endDate)->format('d-m-Y');

        $query = Sale::with('user', 'member', 'details.product')
            ->whereBetween('transaction_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', '%' . $search . '%')
                    ->orWhereHas('user', fn($userQuery) => $userQuery->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('member', fn($memberQuery) => $memberQuery->where('name', 'like', '%' . $search . '%'));
            });
        }

        $allowedSorts = ['invoice_number', 'transaction_date', 'total_amount'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDirection);
        }

        $sales = $query->get();

        if ($type === 'pdf') {
            $totalRevenue = $sales->sum('total_amount');
            $pdf = Pdf::loadView('reports.templates.sales_pdf', compact('sales', 'totalRevenue', 'startDate', 'endDate', 'search'));
            return $pdf->download($fileName . '.pdf');
        }
    }

    /**
     * Mengekspor laporan membership ke PDF dengan filter.
     */
    public function exportMemberships(Request $request, $type)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $search = $request->input('search', '');
        $sortBy = $request->input('sortBy', 'transaction_date');
        $sortDirection = $request->input('sortDirection', 'desc');
        $fileName = 'Laporan_Member_' . Carbon::parse($startDate)->format('d-m-Y') . '_ke_' . Carbon::parse($endDate)->format('d-m-Y');

        $query = MemberSubscription::with('member', 'membershipType')
            ->whereBetween('transaction_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('member', fn($memberQuery) => $memberQuery->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('membershipType', fn($typeQuery) => $typeQuery->where('name', 'like', '%' . $search . '%'));
            });
        }

        $allowedSorts = ['transaction_date', 'end_date', 'amount_paid'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDirection);
        }

        $subscriptions = $query->get();

        if ($type === 'pdf') {
            $totalRevenue = $subscriptions->sum('amount_paid');
            $pdf = Pdf::loadView('reports.templates.memberships_pdf', compact('subscriptions', 'totalRevenue', 'startDate', 'endDate', 'search'));
            return $pdf->download($fileName . '.pdf');
        }
    }

    /**
     * Mengekspor laporan stok ke PDF.
     */
    public function exportStock(Request $request, $type)
    {
        $search = $request->input('search', '');
        $fileName = 'Laporan_Stok_' . now()->format('d-m-Y');

        $products = Product::where('name', 'like', '%' . $search . '%')->orWhere('sku', 'like', '%' . $search . '%')->get();

        if ($type === 'pdf') {
            $pdf = Pdf::loadView('reports.templates.stock_pdf', compact('products', 'search'));
            return $pdf->download($fileName . '.pdf');
        }
    }
}
