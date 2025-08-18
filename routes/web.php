<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminInventoryController;
use App\Http\Controllers\Admin\AdminSoldController;
use App\Http\Controllers\Admin\ReportExportController;

use App\Http\Controllers\Admin\AdminInventoryPredictionController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\CustomAuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Admin routes (admin middleware with rate limiting) - MOVED TO TOP TO AVOID CONFLICTS
Route::prefix('admin')->name('admin.')->group(function () {
    // Login routes (public access)
    Route::get('login', [\App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [\App\Http\Controllers\Admin\AuthController::class, 'login'])->name('login');
    
    // Logout route
    Route::post('logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

    // Dashboard route (no middleware - handles redirect logic)
    Route::get('/', function() {
        // If not authenticated, redirect to admin login
        if (!auth()->check()) {
            return redirect()->route('admin.login');
        }
        
        // If authenticated but not admin, redirect to admin login
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        // If authenticated admin, redirect to dashboard
        return redirect()->route('admin.dashboard');
    })->name('dashboard');
    
    // Protected admin routes (require authentication and admin role)
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');
        
        // Products management
        Route::resource('products', AdminProductController::class);
        Route::post('products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('products.toggle-status');
        
        // Inventory management
        Route::get('inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
        Route::post('inventory/update-stock', [AdminInventoryController::class, 'updateStock'])->name('inventory.update-stock');
        // Alias used by UI for batch operations
        Route::post('inventory/batch-update', [AdminInventoryController::class, 'updateStock'])->name('inventory.batch-update');

        // Inventory predictions
        Route::get('inventory/predictions', [AdminInventoryPredictionController::class, 'index'])->name('inventory.predictions');
        Route::get('inventory/predictions/data', [AdminInventoryPredictionController::class, 'getPredictionData'])->name('inventory.predictions.data');
        // Backward-compat alias referenced by JS
        Route::get('inventory-prediction/data', [AdminInventoryPredictionController::class, 'getPredictionData'])->name('inventory-prediction.data');
        
        // Orders management
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
        
        // Messages management (AJAX endpoints used by admin UI)
        Route::get('messages', [AdminMessageController::class, 'index'])->name('messages.index');
        Route::get('messages/conversations', [AdminMessageController::class, 'getConversations'])->name('messages.conversations');
        Route::get('messages/conversation', [AdminMessageController::class, 'getConversation'])->name('messages.conversation');
        Route::get('messages/users', [AdminMessageController::class, 'listUsers'])->name('messages.users');
        Route::post('messages/send', [AdminMessageController::class, 'sendMessage'])->name('messages.send');
        Route::patch('messages/{message}/read', [AdminMessageController::class, 'markAsRead'])->name('messages.mark-read');
        
        // Sales reports
        Route::get('sold', [AdminSoldController::class, 'index'])->name('sold.index');
        Route::get('sold/export', [AdminSoldController::class, 'export'])->name('sold.export');
        
        // Reports and analytics
        Route::get('reports', [AdminController::class, 'reports'])->name('reports');
        Route::get('reports/sales', [AdminController::class, 'salesReport'])->name('reports.sales');
        Route::get('reports/inventory', [AdminController::class, 'inventoryReport'])->name('reports.inventory');
        Route::get('reports/export/csv', [ReportExportController::class, 'export'])->name('reports.export.csv');
    });
});

// Public routes - MOVED AFTER ADMIN ROUTES
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Login redirect route - redirects to home with auth modal
Route::get('/login', function () {
    return redirect()->route('home')->with('show_auth_modal', true);
})->name('login');

// Custom Authentication Routes - with rate limiting
Route::middleware(['throttle:10,1'])->group(function () {
    Route::post('/auth/login', [CustomAuthController::class, 'login'])->name('auth.login');
    Route::post('/auth/register', [CustomAuthController::class, 'register'])->name('auth.register');
    Route::post('/auth/resend-verification', [CustomAuthController::class, 'resendVerification'])->name('auth.resend-verification');
});

Route::post('/auth/logout', [CustomAuthController::class, 'logout'])->name('auth.logout');
Route::get('/verify-email/{id}/{token}', [CustomAuthController::class, 'verifyEmail'])->name('verify.email');

// Development/Test routes - REMOVED FOR SECURITY
// These routes were removed to prevent potential data exposure in production
// Use Laravel Telescope or similar tools for development debugging instead




// Cart routes (authenticated with rate limiting)
Route::middleware(['auth', 'throttle:60,1'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
    
    // Checkout and orders
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // User messages
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/get', [MessageController::class, 'getMessages'])->name('messages.get');
    Route::post('/messages/send', [MessageController::class, 'sendMessage'])->name('messages.send');
    Route::get('/messages/unread-count', [MessageController::class, 'getUnreadCount'])->name('messages.unread-count');
});



// Profile routes (authenticated with rate limiting)
Route::middleware(['auth', 'throttle:30,1'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Disabled default Laravel auth routes - using custom auth
// require __DIR__.'/auth.php';
