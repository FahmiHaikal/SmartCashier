<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    /**
     * Display transaction history.
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'transactionItems.product'])
            ->latest();

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by cashier
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $transactions = $query->paginate(20);

        // Get all users for filter
        $users = \App\Models\User::all();

        return view('transactions.index', compact('transactions', 'users'));
    }

    /**
     * Display transaction detail.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'transactionItems.product']);

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Generate receipt PDF.
     */
    public function receipt(Transaction $transaction)
    {
        $transaction->load(['user', 'transactionItems.product']);

        $pdf = Pdf::loadView('transactions.receipt', compact('transaction'));

        return $pdf->download('receipt-' . $transaction->id . '.pdf');
    }

    /**
     * Export transactions to Excel.
     */
    public function export(Request $request)
    {
        $query = Transaction::with(['user', 'transactionItems.product'])
            ->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $transactions = $query->get();

        $pdf = Pdf::loadView('transactions.export', compact('transactions'));

        return $pdf->download('transactions-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Display sales reports.
     */
    public function reports(Request $request)
    {
        $period = $request->get('period', 'daily');

        // Daily report (last 30 days)
        if ($period === 'daily') {
            $data = Transaction::selectRaw('DATE(created_at) as date, SUM(total_amount) as total, COUNT(*) as count')
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('date', 'asc')
                ->get();
        }

        // Weekly report (last 12 weeks)
        elseif ($period === 'weekly') {
            // Get transactions from last 12 weeks
            $transactions = Transaction::where('created_at', '>=', now()->subWeeks(12))
                ->orderBy('created_at', 'asc')
                ->get();

            // Group by week manually
            $data = $transactions->groupBy(function($transaction) {
                return $transaction->created_at->format('Y-W'); // Year-Week format
            })->map(function($weekTransactions, $week) {
                return (object)[
                    'week' => $week,
                    'total' => $weekTransactions->sum('total_amount'),
                    'count' => $weekTransactions->count(),
                ];
            })->values();
        }

        // Monthly report (last 12 months)
        else {
            $data = Transaction::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(total_amount) as total, COUNT(*) as count')
                ->where('created_at', '>=', now()->subMonths(12))
                ->groupBy(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'))
                ->orderBy('month', 'asc')
                ->get();
        }

        return view('transactions.reports', compact('data', 'period'));
    }
}
