@extends('layouts.app')

@section('title', 'Categories')
@section('page-title', 'Category Management')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">All Categories</h3>
            <p class="text-sm text-gray-600">Manage product categories</p>
        </div>
        <a href="{{ route('categories.create') }}"
           class="inline-flex items-center px-4 py-3 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 transition-colors shadow-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Category
        </a>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($categories as $category)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                <!-- Icon -->
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-blue-50 rounded-xl">
                    @if($category->icon)
                        <span class="text-3xl">{{ $category->icon }}</span>
                    @else
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    @endif
                </div>

                <!-- Name -->
                <h3 class="text-lg font-semibold text-gray-900 text-center mb-2">{{ $category->name }}</h3>

                <!-- Description -->
                @if($category->description)
                    <p class="text-sm text-gray-600 text-center mb-4 line-clamp-2">{{ $category->description }}</p>
                @endif

                <!-- Products Count -->
                <div class="flex items-center justify-center mb-4">
                    <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-blue-700 bg-blue-50 rounded-full">
                        {{ $category->products_count }} Products
                    </span>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-center space-x-2 pt-4 border-t border-gray-100">
                    <a href="{{ route('categories.edit', $category) }}"
                       class="flex-1 px-4 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors text-center">
                        Edit
                    </a>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this category?');"
                          class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full px-4 py-2 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <p class="text-gray-500 text-sm mb-4">No categories found</p>
                    <a href="{{ route('categories.create') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                        Create your first category
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="flex justify-center">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
