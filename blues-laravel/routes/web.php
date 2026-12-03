<?php
use Illuminate\Support\Facades\Route;

// Admin imports
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\BankTransferController as AdminBankTransferController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\ModeratorsController;
use App\Http\Controllers\Admin\TransactionsController;
use App\Http\Controllers\Admin\TicketsController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\VirtualNumberOrdersController;
use App\Http\Controllers\Admin\AnnouncementsController;
use App\Http\Controllers\Admin\ReferralLeaderboardController;
use App\Http\Controllers\Admin\BoostingOrdersController;

// User API key management
use App\Http\Controllers\User\ApiKeyController;

// Public imports
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\SitemapController;

// User dashboard imports
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\WalletController;
use App\Http\Controllers\User\NotificationsController;
use App\Http\Controllers\User\SupportController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\VirtualNumberController;
use App\Http\Controllers\User\ReferralPageController;
use App\Http\Controllers\User\BankTransferController as UserBankTransferController;
use App\Http\Controllers\User\BoostingController;

// ── Public ────────────────────────────────────────────────────────────────────
Route::post('/paystack/webhook', [WalletController::class, 'webhook'])->name('paystack.webhook')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

Route::get('/',           [HomeController::class,    'index'])->name('home');
Route::get('/r/{code}',   [ReferralController::class, 'handle'])->name('referral');
Route::get('/terms',      [PagesController::class,    'terms'])->name('terms');
Route::get('/privacy',    [PagesController::class,    'privacy'])->name('privacy');
Route::get('/services',   [PagesController::class,    'services'])->name('services');
Route::get('/sitemap.xml',[SitemapController::class,  'index'])->name('sitemap');


// ── User Auth ─────────────────────────────────────────────────────────────────
Route::get('/login',    [LoginController::class,    'show'])->name('login');
Route::post('/login',   [LoginController::class,    'login'])->middleware('throttle:10,1')->name('login.post');
Route::post('/logout',  [LoginController::class,    'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register',[RegisterController::class, 'register'])->middleware('throttle:5,1')->name('register.post');

// Forgot / Reset Password
Route::get('/forgot-password',  [ForgotPasswordController::class, 'showForgotForm'])->name('forgot-password');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendReset'])->middleware('throttle:5,1')->name('forgot-password.send');
Route::get('/reset-password',   [ForgotPasswordController::class, 'showResetForm'])->name('reset-password');
Route::post('/reset-password',  [ForgotPasswordController::class, 'resetPassword'])->middleware('throttle:5,1')->name('reset-password.update');

// ── Email Verification ────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        if (auth()->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard.index');
        }
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (\Illuminate\Foundation\Auth\EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect()->route('dashboard.index')->with('success', 'Email verified! Welcome to TopVerifi.');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (Illuminate\Http\Request $request) {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard.index');
        }
        $request->user()->sendEmailVerificationNotification();
        return back()->with('success', 'Verification link sent! Please check your email.');
    })->middleware('throttle:6,1')->name('verification.send');
});

// ── User Dashboard ────────────────────────────────────────────────────────────
Route::middleware(\App\Http\Middleware\UserAuth::class)->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/',             [DashboardController::class,    'index'])->name('index');
    Route::get('/wallet',             [WalletController::class, 'index'])->name('wallet');
    Route::post('/wallet/initiate',   [WalletController::class, 'initiate'])->name('wallet.initiate');
    Route::get('/wallet/callback',    [WalletController::class, 'callback'])->name('wallet.callback');
    Route::get('/notifications',[NotificationsController::class,'index'])->name('notifications');
    Route::post('/notifications/mark-all-read',[NotificationsController::class,'markAllRead'])->name('notifications.mark-all-read');
    Route::get('/support',      [SupportController::class,      'index'])->name('support');
    Route::post('/support',     [SupportController::class,      'store'])->name('support.store');
    Route::get('/profile',      [ProfileController::class,      'index'])->name('profile');
    Route::post('/profile',     [ProfileController::class,      'update'])->name('profile.update');
    Route::post('/profile/notifications', [ProfileController::class, 'updateNotifications'])->name('profile.notifications');

    // Bank Transfer (wallet top-up)
    Route::post('/wallet/bank-transfer',             [UserBankTransferController::class, 'walletTopup'])->name('wallet.bank-transfer');
    Route::get('/bank-transfer/{id}/pending',        [UserBankTransferController::class, 'pending'])->name('bank-transfer.pending');
    Route::post('/bank-transfer/{id}/paid',          [UserBankTransferController::class, 'markPaid'])->name('bank-transfer.paid');
    Route::get('/bank-transfer/{id}/status',         [UserBankTransferController::class, 'status'])->name('bank-transfer.status');
    Route::get('/bank-transfer/{id}/success',        [UserBankTransferController::class, 'success'])->name('bank-transfer.success');

    Route::get('/referrals',        [ReferralPageController::class,  'index'])->name('referrals');

    // Virtual Numbers — Server 1 (GrizzlySMS)
    Route::get('/virtual-numbers',                  [VirtualNumberController::class, 'index'])->name('virtual-numbers');
    Route::get('/virtual-numbers/api/countries',    [VirtualNumberController::class, 'getCountries'])->name('virtual-numbers.countries');
    Route::get('/virtual-numbers/api/services',     [VirtualNumberController::class, 'getServices'])->name('virtual-numbers.services');
    Route::post('/virtual-numbers/order',           [VirtualNumberController::class, 'order'])->name('virtual-numbers.order');
    // Virtual Numbers — Server 2 (HeroSMS)
    Route::get('/virtual-numbers/server2',          [VirtualNumberController::class, 'server2'])->name('virtual-numbers.server2');
    // Shared parameterised routes
    Route::get('/virtual-numbers/{id}/sms',         [VirtualNumberController::class, 'checkSms'])->name('virtual-numbers.sms');
    Route::delete('/virtual-numbers/{id}/cancel',   [VirtualNumberController::class, 'cancel'])->name('virtual-numbers.cancel');

    // SMM Boosting
    Route::get('/boosting',                        [BoostingController::class, 'index'])->name('boosting');
    Route::post('/boosting/order',                 [BoostingController::class, 'placeOrder'])->name('boosting.order');
    Route::get('/boosting/orders',                 [BoostingController::class, 'orders'])->name('boosting-orders');
    Route::post('/boosting/orders/{id}/sync',      [BoostingController::class, 'checkStatus'])->name('boosting.sync');
    Route::get('/boosting/orders/poll',            [BoostingController::class, 'pollStatus'])->name('boosting.poll');

    // API Keys & Guide
    Route::get('/api-keys',              [ApiKeyController::class, 'index'])->name('api-keys');
    Route::post('/api-keys',             [ApiKeyController::class, 'store'])->name('api-keys.store');
    Route::post('/api-keys/{id}/toggle', [ApiKeyController::class, 'toggle'])->name('api-keys.toggle');
    Route::delete('/api-keys/{id}',      [ApiKeyController::class, 'destroy'])->name('api-keys.destroy');
    Route::get('/api-guide',             fn() => view('dashboard.api-guide'))->name('api-guide');
});

// ── Admin Auth ────────────────────────────────────────────────────────────────
Route::get('/adminlogin',      [AdminLoginController::class,    'show'])->name('admin.login');
Route::post('/adminlogin',     [AdminLoginController::class,    'login'])->middleware('throttle:5,1')->name('admin.login.post');
Route::post('/admin/logout',   [AdminLoginController::class,    'logout'])->name('admin.logout');

// ── Admin Panel ───────────────────────────────────────────────────────────────
Route::middleware(\App\Http\Middleware\AdminAuth::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',              [AdminDashboardController::class,'index'])->name('dashboard');

    // Users
    Route::get('/users',                        [UsersController::class, 'index'])->name('users');
    Route::post('/users',                       [UsersController::class, 'store'])->name('users.store');
    Route::post('/users/{user}/status',         [UsersController::class, 'updateStatus'])->name('users.status');
    Route::post('/users/{user}/password',       [UsersController::class, 'changePassword'])->name('users.password');
    Route::post('/users/{user}/wallet',         [UsersController::class, 'walletAdjust'])->name('users.wallet');
    Route::get('/users/{user}/dashboard',       [UsersController::class, 'impersonateDashboard'])->name('impersonate.dashboard');
    Route::post('/users/{user}/email',          [UsersController::class, 'sendEmail'])->name('users.email');
    Route::delete('/users/{user}',              [UsersController::class, 'destroy'])->name('users.destroy');

    // SMM Boosting Orders
    Route::get('/boosting-orders',             [BoostingOrdersController::class, 'index'])->name('boosting-orders');
    Route::post('/boosting-orders/{id}/sync',  [BoostingOrdersController::class, 'syncStatus'])->name('boosting-orders.sync');
    Route::post('/boosting-orders/sync-all',   [BoostingOrdersController::class, 'syncAll'])->name('boosting-orders.sync-all');

    // Moderators
    Route::get('/moderators',                   [ModeratorsController::class, 'index'])->name('moderators');
    Route::post('/moderators',                  [ModeratorsController::class, 'store'])->name('moderators.store');
    Route::post('/moderators/{admin}/role',     [ModeratorsController::class, 'assignRole'])->name('moderators.role');
    Route::delete('/moderators/{admin}',        [ModeratorsController::class, 'destroy'])->name('moderators.destroy');

    // Transactions, Tickets, Audit, Settings
    Route::get('/transactions',                 [TransactionsController::class, 'index'])->name('transactions');
    Route::get('/tickets',                      [TicketsController::class,      'index'])->name('tickets');
    Route::post('/tickets/{ticket}/reply',      [TicketsController::class,      'reply'])->name('tickets.reply');
    Route::get('/audit',                        [AuditController::class,        'index'])->name('audit');
    Route::get('/settings',                     [SettingsController::class,          'index'])->name('settings');
    Route::post('/settings',                    [SettingsController::class,          'update'])->name('settings.update');
    Route::post('/settings/test-email',         [SettingsController::class,          'sendTestEmail'])->name('settings.test-email');
    Route::get('/xmas-email/preview',           [\App\Http\Controllers\Admin\XmasEmailController::class, 'preview'])->name('xmas-email.preview');
    Route::post('/xmas-email/approve',          [\App\Http\Controllers\Admin\XmasEmailController::class, 'approve'])->name('xmas-email.approve');
    Route::post('/xmas-email/test',             [\App\Http\Controllers\Admin\XmasEmailController::class, 'test'])->name('xmas-email.test');
    Route::post('/settings/ping-sitemap',       [SettingsController::class,          'pingSitemap'])->name('settings.ping-sitemap');

    Route::get('/virtual-numbers',                              [VirtualNumberOrdersController::class, 'index'])->name('virtual-numbers');
    Route::get('/virtual-numbers/grizzlysms-balance',          [VirtualNumberOrdersController::class, 'grizzlySmsBalance'])->name('virtual-numbers.grizzlysms-balance');
    Route::get('/virtual-numbers/jap-balance',                 [VirtualNumberOrdersController::class, 'japBalance'])->name('virtual-numbers.jap-balance');
    Route::get('/virtual-numbers/herosms-balance',             [VirtualNumberOrdersController::class, 'heroSmsBalance'])->name('virtual-numbers.herosms-balance');
    Route::get('/virtual-numbers/export',                      [VirtualNumberOrdersController::class, 'exportCsv'])->name('virtual-numbers.export');
    Route::post('/virtual-numbers/{order}/status',             [VirtualNumberOrdersController::class, 'updateStatus'])->name('virtual-numbers.status');
    Route::delete('/virtual-numbers/{order}',                  [VirtualNumberOrdersController::class, 'destroy'])->name('virtual-numbers.destroy');

    Route::get('/announcements',  [AnnouncementsController::class, 'index'])->name('announcements');
    Route::post('/announcements', [AnnouncementsController::class, 'store'])->name('announcements.store');

    Route::get('/referrals',      [ReferralLeaderboardController::class, 'index'])->name('referrals');

    // Bank Transfers
    Route::get('/bank-transfers',                [AdminBankTransferController::class, 'index'])->name('bank-transfers');
    Route::post('/bank-transfers/{id}/confirm',  [AdminBankTransferController::class, 'confirm'])->name('bank-transfers.confirm');
    Route::post('/bank-transfers/{id}/reject',   [AdminBankTransferController::class, 'reject'])->name('bank-transfers.reject');

    // Admin Profile
    Route::get('/profile',           [AdminProfileController::class, 'index'])->name('profile');
    Route::post('/profile',          [AdminProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/api/pending-count', [AdminProfileController::class, 'pendingCount'])->name('api.pending-count');
});

// ── One-click unsubscribe from promo emails (signed link) ─────────────────────
Route::match(['get', 'post'], '/unsubscribe/{user}', function (\Illuminate\Http\Request $request, \App\Models\User $user) {
    $user->update(['email_notifications' => false]);
    if ($request->isMethod('post')) return response('', 200);
    return response('<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Unsubscribed</title></head>'
        . '<body style="font-family:sans-serif;background:#0b1220;color:#e2e8f0;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0">'
        . '<div style="text-align:center;padding:24px"><h1 style="font-size:22px">You\'re unsubscribed</h1>'
        . '<p style="color:#94a3b8">You won\'t get promo emails from TopVerifi anymore. You can turn them back on in your profile.</p>'
        . '<p><a href="' . url('/') . '" style="color:#38bdf8">Back to TopVerifi</a></p></div></body></html>');
})->middleware(['signed', 'throttle:20,1'])->name('xmas.unsubscribe');
