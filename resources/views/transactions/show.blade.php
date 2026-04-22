@extends('layouts.app')

@section('title', 'Transaction Detail')
@section('page-title', 'Transaction Detail')

@section('content')
<div class="max-w-4xl space-y-6">
    <!-- Back Button -->
    <div>
        <a href="{{ route('transactions.index') }}"
           class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Transactions
        </a>
    </div>

    <!-- Transaction Info -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Transaction #{{ $transaction->id }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $transaction->created_at->format('l, d F Y - H:i:s') }}</p>
            </div>
            <a href="{{ route('transactions.receipt', $transaction) }}"
               class="px-6 py-3 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 transition-colors inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Download Receipt
            </a>
        </div>

        <!-- Transaction Details -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-xs font-medium text-gray-500 uppercase mb-1">Cashier</p>
                <p class="text-sm font-semibold text-gray-900">{{ $transaction->user->name }}</p>
                <p class="text-xs text-gray-500 capitalize">{{ $transaction->user->role }}</p>
            </div>

            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-xs font-medium text-gray-500 uppercase mb-1">Payment Method</p>
                <p class="text-sm font-semibold text-gray-900 capitalize">{{ $transaction->payment_method }}</p>
            </div>

            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-xs font-medium text-gray-500 uppercase mb-1">Status</p>
                <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-green-700 bg-green-50 rounded-full">
                    {{ ucfirst($transaction->status) }}
                </span>
            </div>
        </div>

        <!-- Items -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Items Purchased</h3>
            <div class="border border-gray-200 rounded-xl overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($transaction->transactionItems as $item)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->product->category }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 text-right">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Total -->
        <div class="border-t border-gray-200 pt-6">
            <div class="space-y-3">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($transaction->total_amount / 1.1, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Tax (10%)</span>
                    <span>Rp {{ number_format($transaction->total_amount - ($transaction->total_amount / 1.1), 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-xl font-bold text-gray-900 pt-3 border-t border-gray-200">
                    <span>Total</span>
                    <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
