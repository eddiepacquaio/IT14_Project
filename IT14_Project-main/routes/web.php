<?php

use App\Http\Controllers\AddCreditController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SignupController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebtorAuthController;
use App\Http\Controllers\DebtorDebtsController;
use App\Http\Controllers\DebtorDetailController;
use App\Http\Controllers\DebtorNotificationsController;
use App\Http\Controllers\DebtorPaymentHistoryController;
use App\Http\Controllers\DebtorProfileController;
use App\Http\Controllers\DebtorsController;
use App\Http\Controllers\DebtorTransactionsController;
use App\Http\Controllers\InventoryBulkController;
use App\Http\Controllers\InventoryCategoryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceiptScannerController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SellCartController;
use App\Http\Controllers\SellController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::get('/signup', [SignupController::class, 'show'])->name('signup');
Route::post('/signup', [SignupController::class, 'register'])->name('signup.store');

Route::middleware('store.owner')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::patch('/profile/theme', [ProfileController::class, 'updateThemePreference'])
        ->name('profile.theme.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/debtors', [DebtorsController::class, 'index'])->name('debtors.index');
    Route::get('/debtors/create', [DebtorsController::class, 'create'])->name('debtors.create');
    Route::post('/debtors', [DebtorsController::class, 'store'])->name('debtors.store');
    Route::get('/debtors/{id}/edit', [DebtorsController::class, 'edit'])
        ->whereNumber('id')->name('debtors.edit');
    Route::put('/debtors/{id}', [DebtorsController::class, 'update'])
        ->whereNumber('id')->name('debtors.update');
    Route::get('/debtors/{id}', [DebtorDetailController::class, 'show'])
        ->whereNumber('id')->name('debtors.show');
    Route::delete('/debtors/{id}', [DebtorDetailController::class, 'destroy'])
        ->whereNumber('id')->name('debtors.destroy');
    Route::delete('/debtors/{id}/transactions/{transactionId}', [DebtorDetailController::class, 'destroyTransaction'])
        ->whereNumber('id')->whereNumber('transactionId')->name('debtors.transactions.destroy');

    Route::get('/debtors/{debtor}/add-credit', [AddCreditController::class, 'create'])
        ->whereNumber('debtor')->name('debtors.credit.create');
    Route::post('/debtors/{debtor}/add-credit', [AddCreditController::class, 'store'])
        ->whereNumber('debtor')->name('debtors.credit.store');

    Route::get('/debtors/{debtorId}/payments/create', [PaymentController::class, 'create'])
        ->whereNumber('debtorId')->name('debtors.payments.create');
    Route::post('/debtors/{debtorId}/payments', [PaymentController::class, 'store'])
        ->whereNumber('debtorId')->name('debtors.payments.store');

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/categories', [InventoryCategoryController::class, 'index'])
        ->name('inventory.categories.index');
    Route::post('/inventory/categories', [InventoryCategoryController::class, 'store'])
        ->name('inventory.categories.store');
    Route::put('/inventory/categories/{id}', [InventoryCategoryController::class, 'update'])
        ->whereNumber('id')->name('inventory.categories.update');
    Route::delete('/inventory/categories/{id}', [InventoryCategoryController::class, 'destroy'])
        ->whereNumber('id')->name('inventory.categories.destroy');
    Route::get('/inventory/bulk-add', [InventoryBulkController::class, 'create'])
        ->name('inventory.bulk.create');
    Route::post('/inventory/bulk-add', [InventoryBulkController::class, 'store'])
        ->name('inventory.bulk.store');
    Route::get('/inventory/bulk-restock', [InventoryBulkController::class, 'restock'])
        ->name('inventory.bulk.restock');
    Route::post('/inventory/bulk-restock/preview', [InventoryBulkController::class, 'previewRestock'])
        ->name('inventory.bulk.restock.preview');
    Route::post('/inventory/bulk-restock', [InventoryBulkController::class, 'storeRestock'])
        ->name('inventory.bulk.restock.store');
    Route::get('/inventory/import', [InventoryBulkController::class, 'import'])
        ->name('inventory.import');
    Route::get('/inventory/import/template', [InventoryBulkController::class, 'importTemplate'])
        ->name('inventory.import.template');
    Route::post('/inventory/import/preview', [InventoryBulkController::class, 'previewImport'])
        ->name('inventory.import.preview');
    Route::post('/inventory/import/{token}/save', [InventoryBulkController::class, 'storeImport'])
        ->name('inventory.import.save');
    Route::get('/inventory/stock-history', [InventoryBulkController::class, 'stockHistory'])
        ->name('inventory.stock-history');
    Route::get('/inventory/{id}/edit', [InventoryController::class, 'edit'])
        ->whereNumber('id')->name('inventory.edit');
    Route::put('/inventory/{id}', [InventoryController::class, 'update'])
        ->whereNumber('id')->name('inventory.update');
    Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])
        ->whereNumber('id')->name('inventory.destroy');
    Route::get('/inventory/{id}', function ($id) {
        return redirect()->route('inventory.edit', ['id' => $id]);
    })->whereNumber('id')->name('inventory.show');

    Route::get('/sell', [SellController::class, 'index'])->name('sell.index');
    Route::post('/sell/cart/add/{id}', [SellCartController::class, 'add'])
        ->whereNumber('id')->name('sell.cart.add');
    Route::patch('/sell/cart/update/{id}', [SellCartController::class, 'update'])
        ->whereNumber('id')->name('sell.cart.update');
    Route::delete('/sell/cart/remove/{id}', [SellCartController::class, 'remove'])
        ->whereNumber('id')->name('sell.cart.remove');
    Route::delete('/sell/cart/clear', [SellCartController::class, 'clear'])->name('sell.cart.clear');
    Route::get('/sell/cart', [SellCartController::class, 'index'])->name('sell.cart');

    Route::get('/sell/checkout', [CheckoutController::class, 'index'])->name('sell.checkout');
    Route::post('/sell/checkout/complete', [CheckoutController::class, 'complete'])->name('sell.complete');
    Route::get('/sell/receipt/{id}', [CheckoutController::class, 'receipt'])
        ->whereNumber('id')->name('sell.receipt');

    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
    Route::get('/reports/print', [ReportsController::class, 'print'])->name('reports.print');
    Route::delete('/reports/history', [ReportsController::class, 'clearHistory'])
        ->name('reports.history.clear');
    Route::delete('/reports/history/{source}/{id}', [ReportsController::class, 'deleteHistoryEntry'])
        ->whereIn('source', ['sale', 'transaction'])->whereNumber('id')
        ->name('reports.history.delete');

    Route::get('/receipt-scanner', [ReceiptScannerController::class, 'index'])->name('receipt.index');
    Route::post('/receipt-scanner/scan', [ReceiptScannerController::class, 'scan'])->name('receipt.scan');
    Route::post('/receipt-scanner/import', [ReceiptScannerController::class, 'import'])->name('receipt.import');
});

Route::get('/debtor/login', [DebtorAuthController::class, 'showLogin'])->name('debtor.login');
Route::post('/debtor/login', [DebtorAuthController::class, 'login'])->name('debtor.login.submit');
Route::post('/debtor/logout', [DebtorAuthController::class, 'logout'])->name('debtor.logout');

Route::middleware('debtor.auth')->group(function () {
    Route::get('/debtor/dashboard', [DebtorAuthController::class, 'dashboard'])->name('debtor.dashboard');
    Route::get('/debtor/debts', [DebtorDebtsController::class, 'index'])->name('debtor.debts');
    Route::get('/debtor/transactions', [DebtorTransactionsController::class, 'index'])
        ->name('debtor.transactions');
    Route::get('/debtor/payment-history', [DebtorPaymentHistoryController::class, 'index'])
        ->name('debtor.payment-history');

    Route::get('/debtor/profile', [DebtorProfileController::class, 'index'])->name('debtor.profile');
    Route::put('/debtor/profile', function (Request $request) {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:30'],
        ]);

        DB::table('debtors')
            ->where('id', $request->session()->get('debtor_id'))
            ->update([
                'full_name' => $validated['full_name'],
                'contact_number' => $validated['contact_number'] ?? null,
            ]);

        $request->session()->put([
            'debtor_name' => $validated['full_name'],
            'debtor_contact' => $validated['contact_number'] ?? '',
        ]);

        return redirect()->route('debtor.profile')->with('success', 'Profile updated successfully!');
    })->name('debtor.profile.update');
    Route::put('/debtor/profile/password', [DebtorProfileController::class, 'updatePassword'])
        ->name('debtor.profile.password');
    Route::patch('/debtor/profile/theme', [DebtorProfileController::class, 'updateThemePreference'])
        ->name('debtor.profile.theme.update');

    Route::get('/debtor/notifications', [DebtorNotificationsController::class, 'index'])
        ->name('debtor.notifications');
    Route::post('/debtor/notifications/read-all', [DebtorNotificationsController::class, 'markAllRead'])
        ->name('debtor.notifications.read-all');
    Route::post('/debtor/notifications/{id}/read', [DebtorNotificationsController::class, 'markRead'])
        ->name('debtor.notifications.read');
    Route::post('/debtor/notifications/{id}/flag', [DebtorNotificationsController::class, 'toggleFlag'])
        ->name('debtor.notifications.flag');
});
