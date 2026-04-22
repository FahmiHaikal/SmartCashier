<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PosSystem extends Component
{
    public $products = [];
    public $cart = [];
    public $search = '';
    public $barcodeInput = '';
    public $selectedCategory = '';
    public $paymentMethod = 'cash';
    public $taxRate = 0.10; // 10% tax
    public $showFavorites = false;
    public $showRecent = false;

    public function mount()
    {
        $this->loadProducts();
    }

    public function loadProducts()
    {
        $query = Product::query()->where('stock', '>', 0);

        if ($this->showFavorites) {
            // Show products with high sales (top 10 most sold)
            $topProductIds = TransactionItem::select('product_id', DB::raw('SUM(quantity) as total_sold'))
                ->groupBy('product_id')
                ->orderByDesc('total_sold')
                ->limit(10)
                ->pluck('product_id');

            $query->whereIn('id', $topProductIds);
        } elseif ($this->showRecent) {
            // Show recently sold products (last 24 hours)
            $recentProductIds = TransactionItem::whereHas('transaction', function ($q) {
                $q->where('created_at', '>=', now()->subDay());
            })
            ->select('product_id')
            ->distinct()
            ->pluck('product_id');

            $query->whereIn('id', $recentProductIds);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('sku', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedCategory) {
            $query->where('category', $this->selectedCategory);
        }

        $this->products = $query->get();
    }

    public function scanBarcode()
    {
        if (empty($this->barcodeInput)) {
            return;
        }

        // Search product by SKU (barcode)
        $product = Product::where('sku', $this->barcodeInput)
            ->where('stock', '>', 0)
            ->first();

        if ($product) {
            $this->addToCart($product->id);
            $this->barcodeInput = ''; // Clear input after scan
            session()->flash('success', 'Product added to cart: ' . $product->name);
            $this->dispatch('barcode-scanned');
        } else {
            session()->flash('error', 'Product not found or out of stock');
            $this->barcodeInput = '';
        }
    }

    public function toggleFavorites()
    {
        $this->showFavorites = !$this->showFavorites;
        $this->showRecent = false;
        $this->loadProducts();
    }

    public function toggleRecent()
    {
        $this->showRecent = !$this->showRecent;
        $this->showFavorites = false;
        $this->loadProducts();
    }

    public function updatedSearch()
    {
        $this->loadProducts();
    }

    public function updatedSelectedCategory()
    {
        $this->loadProducts();
    }

    public function addToCart($productId)
    {
        $product = Product::find($productId);

        if (!$product || $product->stock <= 0) {
            session()->flash('error', 'Product out of stock');
            return;
        }

        $cartKey = 'product_' . $productId;

        if (isset($this->cart[$cartKey])) {
            if ($this->cart[$cartKey]['quantity'] >= $product->stock) {
                session()->flash('error', 'Not enough stock available');
                return;
            }
            $this->cart[$cartKey]['quantity']++;
        } else {
            $this->cart[$cartKey] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'stock' => $product->stock,
            ];
        }

        $this->dispatch('item-added');
    }

    public function removeFromCart($cartKey)
    {
        unset($this->cart[$cartKey]);
    }

    public function updateQuantity($cartKey, $quantity)
    {
        if ($quantity <= 0) {
            $this->removeFromCart($cartKey);
            return;
        }

        if (isset($this->cart[$cartKey])) {
            if ($quantity > $this->cart[$cartKey]['stock']) {
                session()->flash('error', 'Not enough stock available');
                return;
            }
            $this->cart[$cartKey]['quantity'] = $quantity;
        }
    }

    public function getSubtotalProperty()
    {
        return collect($this->cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
    }

    public function getTaxProperty()
    {
        return $this->subtotal * $this->taxRate;
    }

    public function getTotalProperty()
    {
        return $this->subtotal + $this->tax;
    }

    public function checkout()
    {
        if (empty($this->cart)) {
            session()->flash('error', 'Cart is empty');
            return;
        }

        DB::beginTransaction();

        try {
            // Create transaction
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'total_amount' => $this->total,
                'payment_method' => $this->paymentMethod,
                'status' => 'completed',
            ]);

            // Create transaction items and update stock
            foreach ($this->cart as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);

                // Update product stock
                $product = Product::find($item['id']);
                $stockBefore = $product->stock;
                $product->decrement('stock', $item['quantity']);

                // Record stock history
                \App\Models\StockHistory::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'out',
                    'quantity' => -$item['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockBefore - $item['quantity'],
                    'reference_type' => 'Transaction',
                    'reference_id' => $transaction->id,
                    'notes' => 'Sale transaction #' . $transaction->id,
                ]);
            }

            DB::commit();

            // Clear cart
            $this->cart = [];
            $this->loadProducts();

            session()->flash('success', 'Transaction completed successfully!');
            $this->dispatch('checkout-success');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Transaction failed: ' . $e->getMessage());
        }
    }

    public function clearCart()
    {
        $this->cart = [];
    }

    public function render()
    {
        return view('livewire.pos-system');
    }
}
