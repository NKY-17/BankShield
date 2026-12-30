<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FraudProtectionController;
use App\Http\Controllers\SavedReceiverController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\StaffAuthController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FraudSettingController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\FixedDepositController;
use App\Http\Controllers\BillPaymentController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AccountOpeningController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AgentChatController;
use App\Http\Controllers\TransactionHistoryController;
use App\Http\Controllers\ScheduledTransferController;
use App\Http\Controllers\VirtualCardController;
use App\Http\Controllers\BranchAtmController;
use App\Http\Controllers\MoneyTransferController;

// F16 - Live Support Chat Demo Routes
require __DIR__.'/f16-demo.php';

// Feature 6 - Public Online Account Opening
Route::get('/account-opening', [AccountOpeningController::class, 'create'])
    ->name('account-opening.create');

Route::post('/account-opening', [AccountOpeningController::class, 'store'])
    ->name('account-opening.store');

Route::get('/account-opening/track/{tracking_token}', [AccountOpeningController::class, 'track'])
    ->name('account-opening.track');

// Homepage
Route::get('/', function () {
    return view('welcome');
});

// F19 - Transaction History
Route::get('/transactions', [TransactionHistoryController::class, 'index'])
    ->name('transactions.index');

// Customer Login and Logout
Route::get('/customer/login', [CustomerAuthController::class, 'showLogin'])
    ->name('customer.login');

Route::post('/customer/login', [CustomerAuthController::class, 'login'])
    ->name('customer.login.submit');

Route::post('/customer/logout', [CustomerAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('customer.logout');

// Shared Notifications for Customers and Staff
Route::middleware('auth')->group(function () {

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

});

// Money Transfer with OTP
Route::middleware('customer')->group(function () {

    Route::get('/money-transfer',
        [MoneyTransferController::class, 'showTransferForm'])
        ->name('money-transfer.create');

    Route::post('/money-transfer/verify-otp',
    [MoneyTransferController::class, 'verifyOTP'])
    ->name('money-transfer.verify-otp');

    // Initiate money transfer
Route::post('/money-transfer', [MoneyTransferController::class, 'initiateTransfer'])
    ->name('money-transfer.initiate');

// Complete money transfer
Route::post('/money-transfer/complete', [MoneyTransferController::class, 'completeTransfer'])
    ->name('money-transfer.complete');

    // Download money transfer receipt
Route::get('/money-transfer/receipt/{receipt}', function (\App\Models\Receipt $receipt) {

    $customer = \Illuminate\Support\Facades\Auth::user()->customer;
    $transaction = $receipt->transaction;

    abort_unless(
        $customer &&
        $transaction &&
        $transaction->status === 'completed' &&
        $transaction->senderAccount &&
        $transaction->senderAccount->customer_id == $customer->id,
        403
    );

    return $receipt->downloadReceipt();

})->name('money-transfer.receipt');

});

// Customer Live Support Chat
Route::middleware('auth')->group(function () {

    Route::get('/support-chat', function () {
        return view('chat');
    })->name('chat.interface');

    Route::get('/chat', [ChatController::class, 'index'])
        ->name('chat.index');

    Route::post('/chat', [ChatController::class, 'store'])
        ->name('chat.store');

    Route::get('/chat/{conversation}', [ChatController::class, 'show'])
        ->name('chat.show');

    Route::get('/chat/{conversation}/messages', [ChatController::class, 'messages'])
        ->name('chat.messages');

    Route::post('/chat/{conversation}/messages', [ChatController::class, 'sendMessage'])
        ->name('chat.messages.send');

    Route::post('/chat/{conversation}/resolve', [ChatController::class, 'resolve'])
        ->name('chat.resolve');

});

// Staff Login and Logout
Route::get('/staff/login', [StaffAuthController::class, 'showLogin'])
    ->name('login');

Route::post('/staff/login', [StaffAuthController::class, 'login'])
    ->name('login.submit');

Route::post('/staff/logout', [StaffAuthController::class, 'logout'])
    ->name('logout');

// Saved Receivers
Route::resource('saved-receivers', SavedReceiverController::class)
    ->except(['show']);

// Staff Live Support Chat
Route::middleware(['auth', 'f16.demo.staff'])->group(function () {

    Route::get('/staff/chat', [AgentChatController::class, 'index'])
        ->name('staff.chat.index');

    Route::post('/staff/chat/{conversation}/accept', [AgentChatController::class, 'accept'])
        ->name('staff.chat.accept');

    Route::get('/staff/chat/{conversation}', [AgentChatController::class, 'show'])
        ->name('staff.chat.show');

    Route::get('/staff/chat/{conversation}/messages', [AgentChatController::class, 'messages'])
        ->name('staff.chat.messages');

    Route::post('/staff/chat/{conversation}/messages', [AgentChatController::class, 'sendMessage'])
        ->name('staff.chat.messages.send');

    Route::post('/staff/chat/{conversation}/resolve', [AgentChatController::class, 'resolve'])
        ->name('staff.chat.resolve');

});

// Staff Protected Routes
Route::middleware('staff')->group(function () {

    // Customer Management - Feature 9
    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.index');

    Route::get('/customers/create', [CustomerController::class, 'create'])
        ->name('customers.create');

    Route::post('/customers', [CustomerController::class, 'store'])
        ->name('customers.store');

    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])
        ->name('customers.edit');

    Route::put('/customers/{customer}', [CustomerController::class, 'update'])
        ->name('customers.update');

    Route::get('/customers/search', [CustomerController::class, 'search'])
        ->name('customers.search');

    // Account Management - Feature 9
    Route::get('/accounts', [AccountController::class, 'index'])
        ->name('accounts.index');

    Route::get('/accounts/create', [AccountController::class, 'create'])
        ->name('accounts.create');

    Route::post('/accounts', [AccountController::class, 'store'])
        ->name('accounts.store');

    Route::patch('/accounts/{account}/freeze', [AccountController::class, 'freeze'])
        ->name('accounts.freeze');

    Route::patch('/accounts/{account}/unfreeze', [AccountController::class, 'unfreeze'])
        ->name('accounts.unfreeze');

    Route::patch('/accounts/{account}/close', [AccountController::class, 'close'])
        ->name('accounts.close');

    // F11 and F12 - Fraud Protection
    Route::post('/fraud/check', [FraudProtectionController::class, 'checkTransaction'])
        ->name('fraud.check');

    Route::get('/fraud/cases', [FraudProtectionController::class, 'index'])
        ->name('fraud.board');

    Route::patch('/fraud/cases/{fraudCase}', [FraudProtectionController::class, 'updateCase'])
        ->name('fraud.cases.update');

    Route::get('/fraud/dashboard', [FraudProtectionController::class, 'dashboard'])
        ->name('fraud.dashboard');

    Route::post('/accounts/check-fraud', [AccountController::class, 'checkFraud'])
        ->name('accounts.check-fraud');

    // F14 - Fraud Limit Settings
    Route::get('/fraud/settings', [FraudSettingController::class, 'index'])
        ->name('fraud.settings');

    Route::put('/fraud/settings', [FraudSettingController::class, 'update'])
        ->name('fraud.settings.update');

    // Staff Loan Application Review - Feature 7
    Route::get('/staff/loan-applications', [LoanController::class, 'staffIndex'])
        ->name('staff.loan-applications.index');

    Route::get('/staff/loan-applications/{id}', [LoanController::class, 'staffShow'])
        ->name('staff.loan-applications.show');

    Route::post('/staff/loan-applications/{id}/approve', [LoanController::class, 'approve'])
        ->name('staff.loan-applications.approve');

    Route::post('/staff/loan-applications/{id}/reject', [LoanController::class, 'reject'])
        ->name('staff.loan-applications.reject');

    Route::get('/staff/loan-applications/documents/{id}/download', [LoanController::class, 'downloadDocument'])
        ->name('staff.loan-applications.documents.download');

    // Feature 6 - Staff Account Opening Management
    Route::get('/staff/account-opening-applications', [AccountOpeningController::class, 'staffIndex'])
        ->name('staff.account-opening.index');

    Route::get('/staff/account-opening-applications/{id}', [AccountOpeningController::class, 'staffShow'])
        ->name('staff.account-opening.show');

    Route::post('/staff/account-opening-applications/{id}/meeting', [AccountOpeningController::class, 'scheduleMeeting'])
        ->name('staff.account-opening.meeting');

    Route::get('/staff/account-opening-applications/{id}/nid/{side}', [AccountOpeningController::class, 'downloadNid'])
        ->name('staff.account-opening.nid');

    Route::post('/staff/account-opening-applications/{id}/kyc', [AccountOpeningController::class, 'updateKyc'])
        ->name('staff.account-opening.kyc');

    Route::post('/staff/account-opening-applications/{id}/approve', [AccountOpeningController::class, 'approve'])
        ->name('staff.account-opening.approve');

    Route::post('/staff/account-opening-applications/{id}/reject', [AccountOpeningController::class, 'reject'])
        ->name('staff.account-opening.reject');

    Route::post('/staff/account-opening-applications/{id}/resend-password', [AccountOpeningController::class, 'resendPasswordSetup'])
        ->name('staff.account-opening.password.resend');

    // F15 - Staff Virtual Card Management
    Route::get('/staff/virtual-cards', [VirtualCardController::class, 'staffIndex'])
        ->name('staff.virtual-cards.index');

    Route::post('/staff/virtual-cards', [VirtualCardController::class, 'staffStore'])
        ->name('staff.virtual-cards.store');

    Route::patch('/staff/virtual-cards/{id}/freeze', [VirtualCardController::class, 'staffToggleFreeze'])
        ->name('staff.virtual-cards.freeze');

    Route::patch('/staff/virtual-cards/{id}/limit', [VirtualCardController::class, 'staffUpdateLimit'])
        ->name('staff.virtual-cards.limit');

});

// Customer Fixed Deposits - Feature 10
Route::middleware('customer')->group(function () {

    Route::get('/fixed-deposits', [FixedDepositController::class, 'index'])
        ->name('fixed-deposits.index');

    Route::get('/fixed-deposits/create', [FixedDepositController::class, 'create'])
        ->name('fixed-deposits.create');

    Route::post('/fixed-deposits', [FixedDepositController::class, 'store'])
        ->name('fixed-deposits.store');

});

// Bill Payment and Mobile Recharge
Route::middleware('customer')->group(function () {

    Route::get('/bill-payments', [BillPaymentController::class, 'showBillPaymentForm'])
        ->name('bill-payments.create');

    Route::post('/bill-payments', [BillPaymentController::class, 'processBillPayment'])
        ->name('bill-payments.store');

    Route::get('/mobile-recharges', [BillPaymentController::class, 'showRechargeForm'])
        ->name('mobile-recharges.create');

    Route::post('/mobile-recharges', [BillPaymentController::class, 'processRecharge'])
        ->name('mobile-recharges.store');

});

// Customer Loan Applications - Feature 7
Route::middleware('customer')->group(function () {

    Route::get('/loan-applications', [LoanController::class, 'index'])
        ->name('loan-applications.index');

    Route::get('/loan-applications/create', [LoanController::class, 'create'])
        ->name('loan-applications.create');

    Route::post('/loan-applications', [LoanController::class, 'store'])
        ->name('loan-applications.store');

    Route::get('/loan-applications/{id}', [LoanController::class, 'show'])
        ->name('loan-applications.show');

    Route::get('/loan-applications/documents/{id}/download', [LoanController::class, 'downloadDocument'])
        ->name('loan-applications.documents.download');

});

// Fraud Verification - Public Customer Link
Route::get('/fraud/verify/{token}', [FraudProtectionController::class, 'showVerification'])
    ->name('fraud.verify.show');

Route::post('/fraud/verify/{token}', [FraudProtectionController::class, 'verifyTransaction'])
    ->name('fraud.verify.submit');

// Feature 6 - Applicant Password Setup
Route::get('/account-opening/set-password/{token}', [
    \App\Http\Controllers\AccountOpeningPasswordController::class,
    'show'
])->name('account-opening.password.show');

Route::post('/account-opening/set-password', [
    \App\Http\Controllers\AccountOpeningPasswordController::class,
    'update'
])->name('account-opening.password.update');

// F20 - Scheduled Transfers
Route::middleware('customer')->group(function () {

    Route::get('/scheduled-transfers', [ScheduledTransferController::class, 'index'])
        ->name('scheduled-transfers.index');

    Route::get('/scheduled-transfers/create', [ScheduledTransferController::class, 'create'])
        ->name('scheduled-transfers.create');

    Route::post('/scheduled-transfers', [ScheduledTransferController::class, 'createSchedule'])
        ->name('scheduled-transfers.store');

    Route::get('/scheduled-transfers/{id}/edit', [ScheduledTransferController::class, 'edit'])
        ->name('scheduled-transfers.edit');

    Route::put('/scheduled-transfers/{id}', [ScheduledTransferController::class, 'modifySchedule'])
        ->name('scheduled-transfers.update');

    Route::post('/scheduled-transfers/{id}/pause', [ScheduledTransferController::class, 'pauseSchedule'])
        ->name('scheduled-transfers.pause');

    Route::post('/scheduled-transfers/{id}/resume', [ScheduledTransferController::class, 'resumeSchedule'])
        ->name('scheduled-transfers.resume');

    Route::post('/scheduled-transfers/{id}/cancel', [ScheduledTransferController::class, 'cancelSchedule'])
        ->name('scheduled-transfers.cancel');

});

// F15 - Customer Virtual Cards
Route::middleware('customer')->group(function () {

    Route::get('/virtual-cards', [VirtualCardController::class, 'index'])
        ->name('virtual-cards.index');

});
// Feature 8: Branch & ATM Map (Staff and Customers)
Route::middleware('auth')->group(function () {
    Route::get('/branch-atm-map', [BranchAtmController::class, 'index'])
        ->name('branch-atm-map.index');
});