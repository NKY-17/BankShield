<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FraudProtectionController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AgentChatController;
use App\Http\Controllers\TransactionHistoryController;
use App\Http\Controllers\SavedReceiverController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\StaffAuthController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\FixedDepositController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AccountOpeningController;
// =====================================
// Temporary F16 Demo Routes
// =====================================

require __DIR__.'/f16-demo.php';
// Feature 6: Online Account Opening
Route::get('/account-opening',
[AccountOpeningController::class, 'create'])
    ->name('account-opening.create');

Route::post('/account-opening',
[AccountOpeningController::class, 'store'])
    ->name('account-opening.store');

Route::get('/account-opening/track/{tracking_token}',
[AccountOpeningController::class, 'track'])
    ->name('account-opening.track');
// =====================================
// Homepage
// =====================================

Route::get('/', function () {
    return view('welcome');
});

// =====================================
// F19 - Transaction History
// =====================================

Route::get('/transactions', [TransactionHistoryController::class, 'index'])
    ->name('transactions.index');

// =====================================
// F16 - Customer Login and Logout
// =====================================

Route::get('/customer/login', [CustomerAuthController::class, 'showLogin'])
    ->name('customer.login');

Route::post('/customer/login', [CustomerAuthController::class, 'login'])
    ->name('customer.login.submit');

Route::post('/customer/logout', [CustomerAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('customer.logout');

// =====================================
// F16 - Customer Live Support Chat
// =====================================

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

// =====================================
// Central Login and Logout
// =====================================

Route::get('/staff/login', [StaffAuthController::class, 'showLogin'])
    ->name('login');

Route::post('/staff/login', [StaffAuthController::class, 'login'])
    ->name('login.submit');

Route::post('/staff/logout', [StaffAuthController::class, 'logout'])
    ->name('logout');

// =====================================
// Saved Receiver Routes
// =====================================

Route::resource('saved-receivers', SavedReceiverController::class)
    ->except(['show']);

// =====================================
// F16 - Staff Live Support Chat
// Normal staff + temporary local demo
// =====================================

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

// =====================================
// Admin and Staff Protected Routes
// =====================================

Route::middleware('staff')->group(function () {

    // Customer Management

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

    // Account Management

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

    // Loan Application Routes - Staff Review

    Route::get('/staff/loan-applications', [LoanController::class, 'staffIndex'])
        ->name('staff.loan-applications.index');

    Route::get('/staff/loan-applications/{id}', [LoanController::class, 'staffShow'])
        ->name('staff.loan-applications.show');

    Route::post('/staff/loan-applications/{id}/approve', [LoanController::class, 'approve'])
        ->name('staff.loan-applications.approve');

    Route::post('/staff/loan-applications/{id}/reject', [LoanController::class, 'reject'])
        ->name('staff.loan-applications.reject');

    // Staff: Download loan documents

    Route::get('/staff/loan-applications/documents/{id}/download', [LoanController::class, 'downloadDocument'])
        ->name('staff.loan-applications.documents.download');
});

// =====================================
// Fixed Deposit Routes
// =====================================

Route::middleware('auth')->group(function () {
    Route::get('/fixed-deposits', [FixedDepositController::class, 'index'])
        ->name('fixed-deposits.index');
});

// Only customers can create fixed deposits
Route::middleware('customer')->group(function () {
    Route::get('/fixed-deposits/create', [FixedDepositController::class, 'create'])
        ->name('fixed-deposits.create');

    Route::post('/fixed-deposits', [FixedDepositController::class, 'store'])
        ->name('fixed-deposits.store');
});

// =====================================
// Loan Application Routes - Customers
// =====================================

Route::middleware('customer')->group(function () {

    Route::get('/loan-applications', [LoanController::class, 'index'])
        ->name('loan-applications.index');

    Route::get('/loan-applications/create', [LoanController::class, 'create'])
        ->name('loan-applications.create');

    Route::post('/loan-applications', [LoanController::class, 'store'])
        ->name('loan-applications.store');

    Route::get('/loan-applications/{id}', [LoanController::class, 'show'])
        ->name('loan-applications.show');

    // Customer: Download own loan documents

    Route::get('/loan-applications/documents/{id}/download', [LoanController::class, 'downloadDocument'])
        ->name('loan-applications.documents.download');
});

// =====================================
// Fraud Verification Routes
// Public customer verification links
// =====================================

Route::get('/fraud/verify/{token}', [FraudProtectionController::class, 'showVerification'])
    ->name('fraud.verify.show');

Route::post('/fraud/verify/{token}', [FraudProtectionController::class, 'verifyTransaction'])
    ->name('fraud.verify.submit');

// Feature 6: Staff Account Opening Management
Route::middleware('staff')->group(function () {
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
});

// Feature 6: Applicant Password Setup
Route::get('/account-opening/set-password/{token}', [
    \App\Http\Controllers\AccountOpeningPasswordController::class,
    'show'
])->name('account-opening.password.show');

Route::post('/account-opening/set-password', [
    \App\Http\Controllers\AccountOpeningPasswordController::class,
    'update'
])->name('account-opening.password.update');
