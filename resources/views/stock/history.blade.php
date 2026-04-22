@extends('layouts.app')

@section('title', 'Stock History')
@section('page-title', 'Stock History')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <div>
        <a href="{{ route('stock.index') }}"
           class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Stock Management
        </a>
    </div>

    <!-- Product Info -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-900">{{ $product->name }}</h3>
                <p class="text-sm text-gray-600 mt-1">SKU: {{ $product->sku }} • {{ $product->category }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">Current Stock</p>
                <p class="text-3xl font-bold text-blue-600">{{ $product->stock }}</p>
            </div>
        </div>
    </div>

    <!-- History Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Stock Movement History</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Before</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">After</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Notes</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($histories as $history)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $history->created_at->format('d M Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $history->created_at->format('H:i:s') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($history->type === 'in')
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-green-700 bg-green-50 rounded-full">
                                        Stock In
                                    </span>
                                @elseif($history->type === 'out')
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-red-700 bg-red-50 rounded-full">
                                        Stock Out
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-blue-700 bg-blue-50 rounded-full">
                                        Adjustment
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="text-sm font-semibold {{ $history->quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $history->quantity > 0 ? '+' : '' }}{{ $history->quantity }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">
                                {{ $history->stock_before }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-semibold text-gray-900">
                                {{ $history->stock_after }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $history->user->name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $history->notes ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">
                                No stock history available
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($histories->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $histories->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
