<?php

/**
 * SmartCashier - Comprehensive Automated Testing Script
 *
 * This script performs automated testing of all major features
 * without requiring PHPUnit or other testing frameworks.
 *
 * Run: php comprehensive_test.php
 */

// Bootstrap Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Test Results
$tests = [];
$passed = 0;
$failed = 0;

function test($name, $callback) {
    global $tests, $passed, $failed;

    try {
        $result = $callback();
        if ($result === true) {
            $tests[] = ['name' => $name, 'status' => 'PASS'];
            $passed++;
            echo "✅ PASS: $name\n";
        } else {
            $tests[] = ['name' => $name, 'status' => 'FAIL', 'message' => $result];
            $failed++;
            echo "❌ FAIL: $name - $result\n";
        }
    } catch (Exception $e) {
        $tests[] = ['name' => $name, 'status' => 'ERROR', 'message' => $e->getMessage()];
        $failed++;
        echo "❌ ERROR: $name - " . $e->getMessage() . "\n";
    }
}

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║     SmartCashier - Comprehensive Automated Testing        ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n";
echo "\n";

// ============================================================================
// DATABASE TESTS
// ============================================================================
echo "📊 DATABASE TESTS\n";
echo "─────────────────────────────────────────────────────────────\n";

test('Database connection', function() {
    try {
        DB::connection()->getPdo();
        return true;
    } catch (Exception $e) {
        return "Cannot connect to database";
    }
});

test('Users table exists', function() {
    return Schema::hasTable('users') ? true : "Table not found";
});

test('Products table exists', function() {
    return Schema::hasTable('products') ? true : "Table not found";
});

test('Categories table exists', function() {
    return Schema::hasTable('categories') ? true : "Table not found";
});

test('Transactions table exists', function() {
    return Schema::hasTable('transactions') ? true : "Table not found";
});

test('Transaction items table exists', function() {
    return Schema::hasTable('transaction_items') ? true : "Table not found";
});

test('Stock histories table exists', function() {
    return Schema::hasTable('stock_histories') ? true : "Table not found";
});

test('Sales predictions table exists', function() {
    return Schema::hasTable('sales_predictions') ? true : "Table not found";
});

// ============================================================================
// MODEL TESTS
// ============================================================================
echo "\n📦 MODEL TESTS\n";
echo "─────────────────────────────────────────────────────────────\n";

test('User model exists', function() {
    return class_exists('App\Models\User') ? true : "Model not found";
});

test('Product model exists', function() {
    return class_exists('App\Models\Product') ? true : "Model not found";
});

test('Category model exists', function() {
    return class_exists('App\Models\Category') ? true : "Model not found";
});

test('Transaction model exists', function() {
    return class_exists('App\Models\Transaction') ? true : "Model not found";
});

test('TransactionItem model exists', function() {
    return class_exists('App\Models\TransactionItem') ? true : "Model not found";
});

test('StockHistory model exists', function() {
    return class_exists('App\Models\StockHistory') ? true : "Model not found";
});

test('Users exist in database', function() {
    $count = App\Models\User::count();
    return $count > 0 ? true : "No users found";
});

test('Products exist in database', function() {
    $count = App\Models\Product::count();
    return $count > 0 ? true : "No products found";
});

test('Categories exist in database', function() {
    $count = App\Models\Category::count();
    return $count > 0 ? true : "No categories found";
});

// ============================================================================
// PRODUCT TESTS
// ============================================================================
echo "\n🛍️ PRODUCT TESTS\n";
echo "─────────────────────────────────────────────────────────────\n";

test('Product has required fields', function() {
    $product = App\Models\Product::first();
    if (!$product) return "No products found";

    $required = ['name', 'sku', 'price', 'stock', 'category_id'];
    foreach ($required as $field) {
        if (!isset($product->$field)) {
            return "Missing field: $field";
        }
    }
    return true;
});

test('Product belongs to category', function() {
    $product = App\Models\Product::first();
    if (!$product) return "No products found";

    return $product->categoryRelation ? true : "Category relationship not working";
});

test('Product price is numeric', function() {
    $product = App\Models\Product::first();
    if (!$product) return "No products found";

    return is_numeric($product->price) ? true : "Price is not numeric";
});

test('Product stock is numeric', function() {
    $product = App\Models\Product::first();
    if (!$product) return "No products found";

    return is_numeric($product->stock) ? true : "Stock is not numeric";
});

// ============================================================================
// CATEGORY TESTS
// ============================================================================
echo "\n🏷️ CATEGORY TESTS\n";
echo "─────────────────────────────────────────────────────────────\n";

test('Category has required fields', function() {
    $category = App\Models\Category::first();
    if (!$category) return "No categories found";

    $required = ['name', 'slug', 'icon'];
    foreach ($required as $field) {
        if (!isset($category->$field)) {
            return "Missing field: $field";
        }
    }
    return true;
});

test('Category has products relationship', function() {
    $category = App\Models\Category::first();
    if (!$category) return "No categories found";

    return method_exists($category, 'products') ? true : "Products relationship not defined";
});

test('Category slug is unique', function() {
    $slugs = App\Models\Category::pluck('slug')->toArray();
    return count($slugs) === count(array_unique($slugs)) ? true : "Duplicate slugs found";
});

// ============================================================================
// TRANSACTION TESTS
// ============================================================================
echo "\n💰 TRANSACTION TESTS\n";
echo "─────────────────────────────────────────────────────────────\n";

test('Transaction model has relationships', function() {
    $transaction = new App\Models\Transaction();
    return method_exists($transaction, 'user') && method_exists($transaction, 'transactionItems')
        ? true : "Missing relationships";
});

test('TransactionItem has product relationship', function() {
    $item = new App\Models\TransactionItem();
    return method_exists($item, 'product') && method_exists($item, 'transaction')
        ? true : "Missing relationships";
});

// ============================================================================
// STOCK TESTS
// ============================================================================
echo "\n📦 STOCK TESTS\n";
echo "─────────────────────────────────────────────────────────────\n";

test('StockHistory model has relationships', function() {
    $history = new App\Models\StockHistory();
    return method_exists($history, 'product') && method_exists($history, 'user')
        ? true : "Missing relationships";
});

test('Products have stock levels', function() {
    $products = App\Models\Product::all();
    foreach ($products as $product) {
        if (!isset($product->stock)) {
            return "Product {$product->id} missing stock field";
        }
    }
    return true;
});

// ============================================================================
// ROUTE TESTS
// ============================================================================
echo "\n🛣️ ROUTE TESTS\n";
echo "─────────────────────────────────────────────────────────────\n";

test('Login route exists', function() {
    return Route::has('login') ? true : "Route not found";
});

test('Dashboard route exists', function() {
    return Route::has('dashboard') ? true : "Route not found";
});

test('Products routes exist', function() {
    $routes = ['products.index', 'products.create', 'products.store', 'products.edit', 'products.update', 'products.destroy'];
    foreach ($routes as $route) {
        if (!Route::has($route)) {
            return "Route $route not found";
        }
    }
    return true;
});

test('Categories routes exist', function() {
    $routes = ['categories.index', 'categories.create', 'categories.store', 'categories.edit', 'categories.update', 'categories.destroy'];
    foreach ($routes as $route) {
        if (!Route::has($route)) {
            return "Route $route not found";
        }
    }
    return true;
});

test('Stock routes exist', function() {
    $routes = ['stock.index', 'stock.adjust', 'stock.update', 'stock.history', 'stock.bulk', 'stock.alerts'];
    foreach ($routes as $route) {
        if (!Route::has($route)) {
            return "Route $route not found";
        }
    }
    return true;
});

test('Transaction routes exist', function() {
    $routes = ['transactions.index', 'transactions.show', 'transactions.receipt', 'transactions.export', 'transactions.reports'];
    foreach ($routes as $route) {
        if (!Route::has($route)) {
            return "Route $route not found";
        }
    }
    return true;
});

test('POS route exists', function() {
    return Route::has('pos') ? true : "Route not found";
});

// ============================================================================
// VIEW TESTS
// ============================================================================
echo "\n👁️ VIEW TESTS\n";
echo "─────────────────────────────────────────────────────────────\n";

test('Login view exists', function() {
    return view()->exists('auth.login') ? true : "View not found";
});

test('Dashboard view exists', function() {
    return view()->exists('dashboard') ? true : "View not found";
});

test('Products views exist', function() {
    $views = ['products.index', 'products.create', 'products.edit'];
    foreach ($views as $view) {
        if (!view()->exists($view)) {
            return "View $view not found";
        }
    }
    return true;
});

test('Categories views exist', function() {
    $views = ['categories.index', 'categories.create', 'categories.edit'];
    foreach ($views as $view) {
        if (!view()->exists($view)) {
            return "View $view not found";
        }
    }
    return true;
});

test('Stock views exist', function() {
    $views = ['stock.index', 'stock.adjust', 'stock.history', 'stock.bulk', 'stock.alerts'];
    foreach ($views as $view) {
        if (!view()->exists($view)) {
            return "View $view not found";
        }
    }
    return true;
});

test('Transaction views exist', function() {
    $views = ['transactions.index', 'transactions.show', 'transactions.receipt', 'transactions.export', 'transactions.reports'];
    foreach ($views as $view) {
        if (!view()->exists($view)) {
            return "View $view not found";
        }
    }
    return true;
});

test('POS view exists', function() {
    return view()->exists('pos.index') ? true : "View not found";
});

test('Livewire POS view exists', function() {
    return view()->exists('livewire.pos-system') ? true : "View not found";
});

// ============================================================================
// PACKAGE TESTS
// ============================================================================
echo "\n📦 PACKAGE TESTS\n";
echo "─────────────────────────────────────────────────────────────\n";

test('Livewire is installed', function() {
    return class_exists('Livewire\Component') ? true : "Livewire not installed";
});

test('DomPDF is installed', function() {
    return class_exists('Barryvdh\DomPDF\Facade\Pdf') ? true : "DomPDF not installed";
});

test('QR Code is installed', function() {
    return class_exists('SimpleSoftwareIO\QrCode\Facades\QrCode') ? true : "QR Code not installed";
});

// ============================================================================
// LIVEWIRE TESTS
// ============================================================================
echo "\n⚡ LIVEWIRE TESTS\n";
echo "─────────────────────────────────────────────────────────────\n";

test('PosSystem Livewire component exists', function() {
    return class_exists('App\Livewire\PosSystem') ? true : "Component not found";
});

test('PosSystem has required methods', function() {
    $component = new App\Livewire\PosSystem();
    $methods = ['addToCart', 'removeFromCart', 'updateQuantity', 'checkout', 'clearCart', 'scanBarcode'];
    foreach ($methods as $method) {
        if (!method_exists($component, $method)) {
            return "Method $method not found";
        }
    }
    return true;
});

// ============================================================================
// SPECIAL FEATURES TESTS
// ============================================================================
echo "\n✨ SPECIAL FEATURES TESTS\n";
echo "─────────────────────────────────────────────────────────────\n";

test('Barcode scanner functionality exists', function() {
    $component = new App\Livewire\PosSystem();
    return method_exists($component, 'scanBarcode') ? true : "Barcode scanner not implemented";
});

test('Top sellers functionality exists', function() {
    $component = new App\Livewire\PosSystem();
    return method_exists($component, 'toggleFavorites') ? true : "Top sellers not implemented";
});

test('Recent products functionality exists', function() {
    $component = new App\Livewire\PosSystem();
    return method_exists($component, 'toggleRecent') ? true : "Recent products not implemented";
});

// ============================================================================
// SUMMARY
// ============================================================================
echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║                      TEST SUMMARY                          ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n";
echo "\n";
echo "Total Tests:    " . ($passed + $failed) . "\n";
echo "✅ Passed:      $passed\n";
echo "❌ Failed:      $failed\n";
echo "Success Rate:   " . round(($passed / ($passed + $failed)) * 100, 2) . "%\n";
echo "\n";

if ($failed === 0) {
    echo "🎉 All tests passed! The application is working correctly.\n";
} else {
    echo "⚠️  Some tests failed. Please review the errors above.\n";
}

echo "\n";
