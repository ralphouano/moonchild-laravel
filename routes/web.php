<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminInventoryController;
use App\Http\Controllers\Admin\AdminInventoryPredictionController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminPerformanceController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminSoldController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\ProductReviewController;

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

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Product Reviews Routes
Route::get('/products/{product}/reviews', [App\Http\Controllers\ProductReviewController::class, 'index'])->name('products.reviews.index');
Route::middleware('auth')->group(function () {
    Route::post('/products/{product}/reviews', [App\Http\Controllers\ProductReviewController::class, 'store'])->name('products.reviews.store');
    Route::put('/reviews/{review}', [App\Http\Controllers\ProductReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [App\Http\Controllers\ProductReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::post('/reviews/{review}/helpful', [App\Http\Controllers\ProductReviewController::class, 'toggleHelpful'])->name('reviews.helpful');
});

// Product reviews API (JSON)
Route::prefix('products/{product}')->group(function () {
    Route::get('reviews', [ProductReviewController::class, 'index'])->name('products.reviews.index');
    Route::middleware('auth')->group(function () {
        Route::post('reviews', [ProductReviewController::class, 'store'])->name('products.reviews.store');
    });
});

Route::middleware('auth')->group(function () {
    Route::patch('reviews/{review}', [ProductReviewController::class, 'update'])->name('reviews.update');
    Route::delete('reviews/{review}', [ProductReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::post('reviews/{review}/helpful', [ProductReviewController::class, 'toggleHelpful'])->name('reviews.helpful.toggle');
    Route::post('reviews/{review}/helpful', [ProductReviewController::class, 'toggleHelpful'])->name('reviews.helpful');
});

// Wishlist Routes
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [App\Http\Controllers\WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{product}', [App\Http\Controllers\WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::post('/wishlist/{product}/toggle', [App\Http\Controllers\WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/wishlist/count', [App\Http\Controllers\WishlistController::class, 'count'])->name('wishlist.count');
    Route::get('/wishlist/{product}/check', [App\Http\Controllers\WishlistController::class, 'check'])->name('wishlist.check');
});

// Order Tracking Routes
Route::post('/track-order', [OrderTrackingController::class, 'track'])->name('orders.track');
Route::middleware('auth')->group(function () {
    Route::get('/orders/{order}/tracking', [OrderTrackingController::class, 'show'])->name('orders.tracking.show');
});

// Return/Refund Routes
Route::middleware('auth')->group(function () {
    Route::get('/returns', [App\Http\Controllers\ProductReturnController::class, 'index'])->name('returns.index');
    Route::get('/orders/{order}/returns/create', [App\Http\Controllers\ProductReturnController::class, 'create'])->name('returns.create');
    Route::post('/orders/{order}/returns', [App\Http\Controllers\ProductReturnController::class, 'store'])->name('returns.store');
    Route::get('/returns/{return}', [App\Http\Controllers\ProductReturnController::class, 'show'])->name('returns.show');
    Route::post('/returns/{return}/cancel', [App\Http\Controllers\ProductReturnController::class, 'cancel'])->name('returns.cancel');
});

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

// Admin routes (admin middleware with rate limiting)
Route::prefix('admin')->name('admin.')->group(function () {
    // Login routes (public access)
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login');

    // Protected admin routes (require authentication and admin role)
    Route::middleware(['auth', 'admin'])->group(function () {
        // Dashboard
        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });
        Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');

        // Logout
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        // Products management
        Route::resource('products', AdminProductController::class);
        Route::post('products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('products.toggle-status');

        // Staff management (admin only)
        Route::middleware(['admin.only'])->group(function () {
            Route::resource('staff', StaffController::class);
            Route::post('staff/{staff}/reset-password', [StaffController::class, 'resetPassword'])->name('staff.reset-password');
        });

        // Inventory management (admin only)
        Route::middleware(['admin.only'])->group(function () {
            Route::get('inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
            Route::post('inventory/update-stock', [AdminInventoryController::class, 'updateStock'])->name('inventory.update-stock');
            Route::post('inventory/batch-update', [AdminInventoryController::class, 'updateStock'])->name('inventory.batch-update');

            // Inventory predictions
            Route::get('inventory/predictions', [AdminInventoryPredictionController::class, 'index'])->name('inventory.predictions');
            Route::get('inventory/predictions/data', [AdminInventoryPredictionController::class, 'getPredictionData'])->name('inventory.predictions.data');
            // Alias for existing frontend reference
            Route::get('inventory-prediction/data', [AdminInventoryPredictionController::class, 'getPredictionData'])->name('inventory-prediction.data');
        });

        // Orders management
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

        // Messages management
        Route::get('messages', [AdminMessageController::class, 'index'])->name('messages.index');
        Route::get('messages/conversations', [AdminMessageController::class, 'getConversations'])->name('messages.conversations');
        Route::get('messages/conversation', [AdminMessageController::class, 'getConversation'])->name('messages.conversation');
        Route::get('messages/users', [AdminMessageController::class, 'listUsers'])->name('messages.users');
        Route::post('messages/send', [AdminMessageController::class, 'sendMessage'])->name('messages.send');
        Route::patch('messages/{message}/read', [AdminMessageController::class, 'markAsRead'])->name('messages.mark-read');

        // Sales and exports (admin only)
        Route::middleware(['admin.only'])->group(function () {
            Route::get('sold', [AdminSoldController::class, 'index'])->name('sold.index');
            Route::get('sold/export', [AdminSoldController::class, 'export'])->name('sold.export');
            Route::get('inventory/export', [AdminInventoryController::class, 'exportCsv'])->name('inventory.export');
        });

        // Performance monitoring and optimization (admin only)
        Route::middleware(['admin.only'])->group(function () {
            Route::get('performance', [AdminPerformanceController::class, 'index'])->name('performance.index');
            Route::get('performance/metrics', [AdminPerformanceController::class, 'getMetrics'])->name('performance.metrics');
            Route::post('performance/optimize', [AdminPerformanceController::class, 'optimize'])->name('performance.optimize');
            Route::post('performance/cache/clear', [AdminPerformanceController::class, 'clearCache'])->name('performance.cache.clear');
            Route::get('performance/database', [AdminPerformanceController::class, 'getDatabaseMetricsApi'])->name('performance.database');
        });

        // Order Tracking Management (admin only)
        Route::middleware(['admin.only'])->group(function () {
            Route::post('orders/{order}/tracking/entries', [OrderTrackingController::class, 'addTrackingEntry'])->name('orders.tracking.entries.store');
            Route::patch('orders/{order}/tracking', [OrderTrackingController::class, 'updateTracking'])->name('orders.tracking.update');
            Route::get('orders/{order}/tracking/entries', [OrderTrackingController::class, 'getTrackingEntries'])->name('orders.tracking.entries.index');
        });
    });
});

// Disabled default Laravel auth routes - using custom auth
// require __DIR__.'/auth.php';

// Customer tracking page (view) - distinct URI to avoid collision with /orders/{order}
Route::middleware(['auth'])->group(function () {
    Route::get('/order-tracking/{order}', [OrderTrackingController::class, 'showPage'])->name('orders.tracking.page');
    // Backward-safe: if someone hits /orders/tracking without ID, send to orders list
    Route::get('/orders/tracking', function () { return redirect()->route('orders.index'); });
});

// Admin tracking page (view) - distinct URI
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['auth','admin'])->group(function () {
        Route::get('order-tracking/{order}', [OrderTrackingController::class, 'adminPage'])->name('orders.tracking.page');
    });
});
