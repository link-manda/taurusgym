<?php

namespace App\Livewire\Pos;

use App\Models\Member;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon; // Pastikan Carbon di-import

class PosComponent extends Component
{
    use WithPagination;

    public $cart = [];
    public $total = 0;
    public $payment = 0;
    public $change = 0;
    public $search = '';

    public $customerType = 'non-member';
    public $memberSearch = '';
    public $selectedMemberId = null;
    public $selectedMemberName = null;
    public $members = [];


    public function mount()
    {
        $this->calculateTotal();
    }

    /**
     * Mencari member.
     * PERBAIKAN: Logika query diubah untuk hanya mencari member yang aktif berdasarkan tanggal.
     */
    public function updatedMemberSearch($value)
    {
        if (strlen($value) >= 2) {
            $this->members = Member::where(function ($query) use ($value) {
                $query->where('name', 'like', '%' . $value . '%')
                    ->orWhere('member_code', 'like', '%' . $value . '%');
            })
                // KUNCI PERBAIKAN: Filter ini memastikan hanya member aktif yang muncul.
                ->where('subscription_end_date', '>=', Carbon::today()->toDateString())
                ->limit(5)
                ->get();
        } else {
            $this->members = [];
        }
    }

    /**
     * Memilih member dari hasil pencarian.
     * PERBAIKAN: Menambahkan validasi akhir untuk keamanan.
     */
    public function selectMember($memberId)
    {
        $member = Member::find($memberId);

        // Validasi ganda untuk memastikan member benar-benar aktif
        if ($member && $member->subscription_end_date && $member->subscription_end_date->gte(Carbon::today())) {
            $this->selectedMemberId = $member->id;
            $this->selectedMemberName = $member->name;
            $this->reset(['memberSearch', 'members']); // Reset pencarian
        } else {
            // Jika member tidak aktif, tampilkan error dan reset
            session()->flash('error', 'Member ini tidak aktif atau sudah kedaluwarsa. Transaksi harus sebagai Non-Member.');
            $this->reset(['memberSearch', 'members']);
        }
    }

    public function resetMember()
    {
        $this->reset(['selectedMemberId', 'selectedMemberName', 'memberSearch', 'members']);
    }

    public function clearCart()
    {
        $this->reset(['cart', 'payment', 'total', 'change', 'customerType', 'selectedMemberId', 'selectedMemberName', 'memberSearch', 'members']);
    }

    public function processSale()
    {
        $this->validate([
            'payment' => 'required|numeric|min:' . $this->total,
            'customerType' => 'required|in:non-member,member',
            'selectedMemberId' => 'required_if:customerType,member',
        ], [
            'payment.min' => 'Jumlah pembayaran tidak mencukupi.',
            'payment.required' => 'Jumlah pembayaran harus diisi.',
            'selectedMemberId.required_if' => 'Silakan pilih member yang aktif terlebih dahulu.',
        ]);


        try {
            $sale = DB::transaction(function () {
                $invoiceNumber = $this->generateInvoiceNumber();

                $createdSale = Sale::create([
                    'invoice_number' => $invoiceNumber,
                    'user_id' => Auth::id(),
                    'member_id' => $this->customerType === 'member' ? $this->selectedMemberId : null,
                    'total_amount' => $this->total,
                    'transaction_date' => now(),
                ]);

                foreach ($this->cart as $item) {
                    $product = Product::find($item['id']);
                    if (!$product || $product->quantity < $item['quantity']) {
                        throw new \Exception("Stok produk {$item['name']} tidak mencukupi.");
                    }

                    SaleDetail::create([
                        'sale_id' => $createdSale->id,
                        'product_id' => $item['id'],
                        'quantity' => $item['quantity'],
                        'price_at_sale' => $item['price'],
                        'subtotal' => $item['price'] * $item['quantity'],
                    ]);

                    $product->decrement('quantity', $item['quantity']);
                }


                return $createdSale;
            });

            $this->dispatch('sale-success', saleId: $sale->id);
            $this->clearCart();
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ... (Sisa method tidak ada perubahan) ...
    public function render()
    {
        $products = Product::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('sku', 'like', '%' . $this->search . '%')
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.pos.pos-component', [
            'products' => $products
        ])->layout('layouts.app');
    }

    public function addToCart($productId)
    {
        $product = Product::find($productId);

        if (!$product || $product->quantity < 1) {
            session()->flash('error', 'Stok produk tidak mencukupi atau produk tidak ditemukan.');
            return;
        }

        if (isset($this->cart[$productId])) {
            if ($product->quantity > $this->cart[$productId]['quantity']) {
                $this->cart[$productId]['quantity']++;
            } else {
                session()->flash('error', 'Stok produk ' . $product->name . ' tidak mencukupi.');
                return;
            }
        } else {
            $this->cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->selling_price,
                'quantity' => 1,
            ];
        }
        $this->calculateTotal();
    }

    public function removeFromCart($productId)
    {
        unset($this->cart[$productId]);
        $this->calculateTotal();
    }

    public function updateQuantity($productId, $quantity)
    {
        $product = Product::find($productId);
        $newQuantity = (int) $quantity;

        if ($newQuantity < 1) {
            $this->removeFromCart($productId);
            return;
        }

        if ($product && $newQuantity > $product->quantity) {
            session()->flash('error', 'Stok produk ' . $product->name . ' hanya tersisa ' . $product->quantity);
            $this->cart[$productId]['quantity'] = $product->quantity;
        } else {
            $this->cart[$productId]['quantity'] = $newQuantity;
        }

        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total = collect($this->cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
        $this->calculateChange();
    }

    public function updatedPayment($value)
    {
        $this->payment = empty($value) ? 0 : (float) $value;
        $this->calculateChange();
    }

    public function calculateChange()
    {
        if ($this->payment > 0 && $this->payment >= $this->total) {
            $this->change = $this->payment - $this->total;
        } else {
            $this->change = 0;
        }
    }

    private function generateInvoiceNumber(): string
    {
        $datePart = now()->format('Ymd');
        $prefix = 'INV-' . $datePart . '-';

        $lastSaleToday = Sale::where('invoice_number', 'like', $prefix . '%')
            ->orderBy('invoice_number', 'desc')
            ->first();

        $sequence = 1;
        if ($lastSaleToday) {
            $lastSequence = (int) substr($lastSaleToday->invoice_number, -4);
            $sequence = $lastSequence + 1;
        }

        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
