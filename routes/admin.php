<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminInventoryController;
use App\Http\Controllers\Admin\AdminInventoryPredictionController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminSoldController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| These routes are for admin panel access only. They are protected by
| admin middleware and require authentication with admin role.
|
*/

// Admin authentication routes (no middleware - accessible to public for login)
Route::prefix('admin')->name('admin.')->group(function () {
    // Login routes (public access)
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login');
    
    // Protected admin routes (require authentication and admin role)
    Route::middleware(['auth', 'admin'])->group(function () {
        // Dashboard
        Route::get('/', function() {
            return redirect()->route('admin.dashboard');
        })->name('dashboard');
        Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');
        
        // Logout
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        
        // Products management
        Route::resource('products', AdminProductController::class);
        Route::post('products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('products.toggle-status');
        
        // Inventory management
        Route::get('inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
        Route::post('inventory/update-stock', [AdminInventoryController::class, 'updateStock'])->name('inventory.update-stock');
        Route::post('inventory/batch-update', [AdminInventoryController::class, 'updateStock'])->name('inventory.batch-update');
        
        // Inventory predictions
        Route::get('inventory/predictions', [AdminInventoryPredictionController::class, 'index'])->name('inventory.predictions');
        Route::get('inventory/predictions/data', [AdminInventoryPredictionController::class, 'getPredictionData'])->name('inventory.predictions.data');
        // Alias for existing frontend reference
        Route::get('inventory-prediction/data', [AdminInventoryPredictionController::class, 'getPredictionData'])->name('inventory-prediction.data');
        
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
        
        // Sales reports
        Route::get('sold', [AdminSoldController::class, 'index'])->name('sold.index');
        Route::get('sold/export', [AdminSoldController::class, 'export'])->name('sold.export');
        
        // Reports and analytics
        Route::get('reports', [AdminController::class, 'reports'])->name('reports');
        Route::get('reports/sales', [AdminController::class, 'salesReport'])->name('reports.sales');
        Route::get('reports/inventory', [AdminController::class, 'inventoryReport'])->name('reports.inventory');
    });
});
