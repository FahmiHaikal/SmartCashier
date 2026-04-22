<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    /**
     * Display stock management page.
     */
    public function index()
    {
        $products = Product::with('categoryRelation')
            ->orderBy('stock', 'asc')
            ->paginate(20);

        return view('stock.index', compact('products'));
    }

    /**
     * Show stock adjustment form.
     */
    public function adjust(Product $product)
    {
        return view('stock.adjust', compact('product'));
    }

    /**
     * Process stock adjustment.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'type' => 'required|in:add,reduce,set',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $stockBefore = $product->stock;

            // Calculate new stock
            if ($validated['type'] === 'add') {
                $newStock = $stockBefore + $validated['quantity'];
                $historyType = 'in';
                $historyQuantity = $validated['quantity'];
            } elseif ($validated['type'] === 'reduce') {
                $newStock = max(0, $stockBefore - $validated['quantity']);
                $historyType = 'out';
                $historyQuantity = -$validated['quantity'];
            } else { // set
                $newStock = $validated['quantity'];
                $historyType = 'adjustment';
                $historyQuantity = $newStock - $stockBefore;
            }

            // Update product stock
            $product->update(['stock' => $newStock]);

            // Record history
            StockHistory::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => $historyType,
                'quantity' => $historyQuantity,
                'stock_before' => $stockBefore,
                'stock_after' => $newStock,
                'reference_type' => 'Manual',
                'notes' => $validated['notes'],
            ]);

            DB::commit();

            return redirect()->route('stock.index')
                ->with('success', 'Stock updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update stock: ' . $e->getMessage());
        }
    }

    /**
     * Show stock history.
     */
    public function history(Product $product)
    {
        $histories = StockHistory::where('product_id', $product->id)
            ->with('user')
            ->latest()
            ->paginate(20);

        return view('stock.history', compact('product', 'histories'));
    }

    /**
     * Bulk stock update page.
     */
    public function bulk()
    {
        $products = Product::with('categoryRelation')->get();

        return view('stock.bulk', compact('products'));
    }

    /**
     * Process bulk stock update.
     */
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.stock' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            foreach ($validated['products'] as $productData) {
                $product = Product::find($productData['id']);
                $stockBefore = $product->stock;
                $newStock = $productData['stock'];

                if ($stockBefore != $newStock) {
                    $product->update(['stock' => $newStock]);

                    StockHistory::create([
                        'product_id' => $product->id,
                        'user_id' => auth()->id(),
                        'type' => 'adjustment',
                        'quantity' => $newStock - $stockBefore,
                        'stock_before' => $stockBefore,
                        'stock_after' => $newStock,
                        'reference_type' => 'Bulk Update',
                        'notes' => 'Bulk stock adjustment',
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('stock.index')
                ->with('success', 'Bulk stock update completed successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update stocks: ' . $e->getMessage());
        }
    }

    /**
     * Low stock alerts.
     */
    public function alerts()
    {
        $lowStockProducts = Product::with('categoryRelation')
            ->where('stock', '<', 10)
            ->where('stock', '>', 0)
            ->orderBy('stock', 'asc')
            ->get();

        $outOfStockProducts = Product::with('categoryRelation')
            ->where('stock', '=', 0)
            ->get();

        return view('stock.alerts', compact('lowStockProducts', 'outOfStockProducts'));
    }
}
