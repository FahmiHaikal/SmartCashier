<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Today's sales
        $todaySales = Transaction::whereDate('created_at', today())
            ->sum('total_amount');

        // Today's transactions count
        $todayTransactions = Transaction::whereDate('created_at', today())
            ->count();

        // Top selling product today
        $topProduct = DB::table('transaction_items')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereDate('transactions.created_at', today())
            ->select('products.name', DB::raw('SUM(transaction_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->first();

        // Low stock products (stock < 10)
        $lowStockCount = Product::where('stock', '<', 10)
            ->where('stock', '>', 0)
            ->count();

        return view('dashboard', compact(
            'todaySales',
            'todayTransactions',
            'topProduct',
            'lowStockCount'
        ));
    }
}
