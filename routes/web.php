<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminMessageController;
use App\Http\Controllers\AdminInventoryController;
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

// Public routes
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

// Development/Test routes - LOCAL ONLY
if (app()->isLocal()) {
    Route::prefix('test')->name('test.')->group(function() {
        Route::get('/products', function() {
            $products = \App\Models\Product::all();
            return response()->json([
                'count' => $products->count(),
                'products' => $products->take(3)->map(function($p) {
                    return [
                        'id' => $p->id,
                        'name' => $p->name,
                        'status' => $p->status,
                        'category' => $p->category
                    ];
                })
            ]);
        });

        Route::get('/active-products', function() {
            $products = \App\Models\Product::active()->get();
            return response()->json([
                'count' => $products->count(),
                'products' => $products->take(3)->map(function($p) {
                    return [
                        'id' => $p->id,
                        'name' => $p->name,
                        'status' => $p->status,
                        'category' => $p->category
                    ];
                })
            ]);
        });

        Route::get('/image-urls', function() {
            $products = \App\Models\Product::all();
            return response()->json([
                'products' => $products->map(function($p) {
                    return [
                        'id' => $p->id,
                        'name' => $p->name,
                        'image_path' => $p->image_path,
                        'image_url' => $p->image_url
                    ];
                })
            ]);
        });

        Route::get('/admin-route', function() {
            return response()->json([
                'status' => 'success',
                'message' => 'Admin route is accessible',
                'user' => auth()->user() ? auth()->user()->email : 'Not authenticated',
                'is_admin' => auth()->user() ? auth()->user()->role === 'admin' : false
            ]);
        })->middleware('admin');

        Route::get('/storage', function() {
            return response()->json([
                'storage_path' => storage_path('app/public'),
                'public_exists' => file_exists(storage_path('app/public')),
                'public_products_exists' => file_exists(storage_path('app/public/products')),
            ]);
        });

        Route::get('/file-storage', function() {
            try {
                $testContent = 'Test file content';
                $testFileName = 'test_' . time() . '.txt';
                
                $publicResult = Storage::disk('public')->put('test/' . $testFileName, $testContent);
                $publicPath = storage_path('app/public/test/' . $testFileName);
                
                return response()->json([
                    'public_result' => $publicResult,
                    'public_path' => $publicPath,
                    'public_exists' => file_exists($publicPath),
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'error' => $e->getMessage()
                ]);
            }
        });
    });
}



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



// Admin routes (admin middleware with rate limiting)
Route::middleware(['auth', 'admin', 'throttle:120,1'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Products management
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::post('/products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('products.toggle-status');
    
    // Orders management
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/stats', [AdminOrderController::class, 'getStats'])->name('orders.stats');
    Route::get('/orders/all', [AdminOrderController::class, 'getAllOrders'])->name('orders.all');
    
    // Messages management
    Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/conversations', [AdminMessageController::class, 'getConversations'])->name('messages.conversations');
    Route::get('/messages/conversation', [AdminMessageController::class, 'getConversation'])->name('messages.conversation');
    Route::post('/messages/send', [AdminMessageController::class, 'sendMessage'])->name('admin.messages.send');
    Route::get('/messages/users', [AdminMessageController::class, 'getUsers'])->name('messages.users');
    
    // Inventory management
    Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/batch-update', [AdminInventoryController::class, 'batchUpdate'])->name('inventory.batch-update');
});

// Profile routes (authenticated with rate limiting)
Route::middleware(['auth', 'throttle:30,1'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Disabled default Laravel auth routes - using custom auth
// require __DIR__.'/auth.php';
