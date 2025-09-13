<?php

namespace App\Livewire\Stock;

use App\Models\Product;
use App\Models\StockAdjustment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class OpnameComponent extends Component
{
    use WithPagination;

    public $physicalCounts = [];
    public $notes = [];
    public $search = '';

    // Properti baru untuk sorting
    public $sortBy = 'name';
    public $sortDirection = 'asc';

    public function mount()
    {
        $this->loadProductsIntoForm();
    }

    // Mengganti nama resetForm agar lebih jelas
    public function loadProductsIntoForm()
    {
        // Hanya muat produk yang ada di halaman saat ini untuk efisiensi
        $products = $this->getPaginatedProducts();

        foreach ($products as $product) {
            if (!isset($this->physicalCounts[$product->id])) {
                $this->physicalCounts[$product->id] = $product->quantity;
                $this->notes[$product->id] = '';
            }
        }
    }

    // Fungsi baru untuk sorting
    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortBy = $field;
        $this->resetPage(); // Kembali ke halaman 1 saat sorting berubah
    }

    public function processOpname()
    {
        $this->validate([
            'physicalCounts.*' => 'required|integer|min:0',
        ]);

        try {
            DB::transaction(function () {
                $productsToUpdate = Product::whereIn('id', array_keys($this->physicalCounts))->get();

                foreach ($productsToUpdate as $product) {
                    $recordedStock = $product->quantity;
                    $physicalStock = (int) $this->physicalCounts[$product->id];
                    $adjustment = $physicalStock - $recordedStock;

                    if ($adjustment != 0) {
                        StockAdjustment::create([
                            'product_id' => $product->id,
                            'user_id' => Auth::id(),
                            'quantity_change' => $adjustment,
                            'type' => 'opname',
                            'reason' => $this->notes[$product->id] ?: 'Penyesuaian hasil stock opname',
                            'adjustment_date' => now(),
                        ]);

                        $product->update(['quantity' => $physicalStock]);
                    }
                }
            });

            session()->flash('success', 'Stock opname berhasil diproses.');
            $this->redirectRoute('stock.opname');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Fungsi helper untuk mengambil produk
    private function getPaginatedProducts()
    {
        return Product::where(function ($query) {
            $query->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('sku', 'like', '%' . $this->search . '%');
        })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);
    }

    public function render()
    {
        $products = $this->getPaginatedProducts();
        $this->loadProductsIntoForm(); // Pastikan data form selalu ter-update

        return view('livewire.stock.opname-component', [
            'products' => $products
        ])->layout('layouts.app');
    }
}
