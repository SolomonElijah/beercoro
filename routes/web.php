<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{LoginController, RegisterController, ForgotPasswordController, ResetPasswordController};
use App\Http\Controllers\User\{DashboardController, ProductController, DepositController, WithdrawalController, TeamController, ProfileController, GateAuthController};
use App\Http\Controllers\Admin\DashboardController as AdminDash;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\DepositsController;
use App\Http\Controllers\Admin\WithdrawalsController;
use App\Http\Controllers\Admin\PackagesController;
use App\Http\Controllers\Admin\CryptoWalletsController;
use App\Http\Controllers\Admin\CurrenciesController;
use App\Http\Controllers\Admin\GatesController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\EmailController;
use App\Http\Controllers\Admin\GateAuthorizationsController;
use App\Http\Controllers\Admin\Auth\LoginController as AdminLoginController;

// ── Public landing pages ──────────────────────────────────────
use App\Http\Controllers\PageController;
Route::get('/',          [PageController::class, 'home'])->name('home');
Route::get('/about',     [PageController::class, 'about'])->name('about');
Route::get('/plans',     [PageController::class, 'plans'])->name('plans.public');
Route::get('/contact',   [PageController::class, 'contact'])->name('contact');
Route::post('/contact',  [PageController::class, 'contactSend'])->name('contact.send');

Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class,          'showForm'])->name('login');
    Route::post('/login',   [LoginController::class,          'login'])->middleware('throttle:5,1');
    Route::get('/register', [RegisterController::class,       'showForm'])->name('register');
    Route::post('/register',[RegisterController::class,       'register']);

    // Forgot password
    Route::get('/password/forgot',  [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/password/forgot', [ForgotPasswordController::class, 'sendLink'])->name('password.email');

    // Reset password
    Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showForm'])->name('password.reset');
    Route::post('/password/reset',        [ResetPasswordController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ── Admin auth (separate guard/session from the public site) ──
Route::prefix('adminauth')->name('admin.')->group(function () {
    Route::get('/login',  [AdminLoginController::class, 'showForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->middleware('throttle:5,1');
});
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout')->middleware('auth:admin');

Route::middleware(['auth', 'active.user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/{package}/buy', [ProductController::class, 'buy'])->name('buy');
        Route::post('/{package}/buy', [ProductController::class, 'confirmBuy'])->name('confirm-buy');
    });
    Route::prefix('deposits')->name('deposits.')->group(function () {
        Route::get('/', [DepositController::class, 'index'])->name('index');
        Route::get('/create', [DepositController::class, 'create'])->name('create');
        Route::post('/', [DepositController::class, 'store'])->name('store');
        Route::get('/{deposit}', [DepositController::class, 'show'])->name('show');
    });
    Route::prefix('withdrawals')->name('withdrawals.')->group(function () {
        Route::get('/', [WithdrawalController::class, 'index'])->name('index');
        Route::get('/create', [WithdrawalController::class, 'create'])->name('create');
        Route::post('/', [WithdrawalController::class, 'store'])->name('store');
        Route::get('/{withdrawal}/gates', [WithdrawalController::class, 'gates'])->name('gates');
        Route::post('/{withdrawal}/gates/{gate}', [WithdrawalController::class, 'submitGate'])->name('submit-gate');
    });
    Route::get('/team', [TeamController::class, 'index'])->name('team.index');
    Route::post('/gate-auth/submit',      [GateAuthController::class, 'submit'])->name('gate-auth.submit');
    Route::post('/gate-auth/verify-code', [GateAuthController::class, 'verifyCode'])->name('gate-auth.verify-code');
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::patch('/password', [ProfileController::class, 'changePassword'])->name('password');
    });
});

Route::middleware(['auth:admin', 'role:admin,admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDash::class, 'index'])->name('dashboard');
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UsersController::class, 'index'])->name('index');
        Route::get('/create', [UsersController::class, 'create'])->name('create');
        Route::post('/', [UsersController::class, 'store'])->name('store');
        Route::get('/{user}', [UsersController::class, 'show'])->name('show');
        Route::post('/{user}/toggle', [UsersController::class, 'toggleActive'])->name('toggle');
        Route::post('/{user}/wallet', [UsersController::class, 'adjustWallet'])->name('wallet');
    });
    Route::prefix('packages')->name('packages.')->group(function () {
        Route::get('/', [PackagesController::class, 'index'])->name('index');
        Route::get('/create', [PackagesController::class, 'create'])->name('create');
        Route::post('/', [PackagesController::class, 'store'])->name('store');
        Route::get('/{package}/edit', [PackagesController::class, 'edit'])->name('edit');
        Route::put('/{package}', [PackagesController::class, 'update'])->name('update');
        Route::delete('/{package}', [PackagesController::class, 'destroy'])->name('destroy');
        Route::post('/{package}/toggle', [PackagesController::class, 'toggle'])->name('toggle');
    });
    Route::prefix('deposits')->name('deposits.')->group(function () {
        Route::get('/', [DepositsController::class, 'index'])->name('index');
        Route::get('/{deposit}', [DepositsController::class, 'show'])->name('show');
        Route::post('/{deposit}/approve', [DepositsController::class, 'approve'])->name('approve');
        Route::post('/{deposit}/reject', [DepositsController::class, 'reject'])->name('reject');
    });
    Route::prefix('withdrawals')->name('withdrawals.')->group(function () {
        Route::get('/', [WithdrawalsController::class, 'index'])->name('index');
        Route::get('/{withdrawal}', [WithdrawalsController::class, 'show'])->name('show');
        Route::post('/{withdrawal}/approve', [WithdrawalsController::class, 'approve'])->name('approve');
        Route::post('/{withdrawal}/reject', [WithdrawalsController::class, 'reject'])->name('reject');
        Route::post('/gate-payments/{gatePayment}/approve',   [WithdrawalsController::class, 'approveGatePayment'])->name('gate.approve');
        Route::post('/gate-payments/{gatePayment}/reject',    [WithdrawalsController::class, 'rejectGatePayment'])->name('gate.reject');
        Route::post('/gate-payments/{gatePayment}/send-code', [WithdrawalsController::class, 'sendGateCode'])->name('gate.send-code');
    });
    Route::prefix('crypto')->name('crypto.')->group(function () {
        Route::get('/', [CryptoWalletsController::class, 'index'])->name('index');
        Route::get('/create', [CryptoWalletsController::class, 'create'])->name('create');
        Route::post('/', [CryptoWalletsController::class, 'store'])->name('store');
        Route::get('/{cryptoWallet}/edit', [CryptoWalletsController::class, 'edit'])->name('edit');
        Route::put('/{cryptoWallet}', [CryptoWalletsController::class, 'update'])->name('update');
        Route::delete('/{cryptoWallet}', [CryptoWalletsController::class, 'destroy'])->name('destroy');
        Route::post('/{cryptoWallet}/toggle', [CryptoWalletsController::class, 'toggle'])->name('toggle');
    });
    Route::prefix('currencies')->name('currencies.')->group(function () {
        Route::get('/', [CurrenciesController::class, 'index'])->name('index');
        Route::post('/', [CurrenciesController::class, 'store'])->name('store');
        Route::put('/{currency}', [CurrenciesController::class, 'update'])->name('update');
        Route::post('/{currency}/toggle', [CurrenciesController::class, 'toggle'])->name('toggle');
        Route::post('/{currency}/default', [CurrenciesController::class, 'setDefault'])->name('default');
        Route::delete('/{currency}', [CurrenciesController::class, 'destroy'])->name('destroy');
    });
    Route::prefix('gates')->name('gates.')->group(function () {
        Route::get('/', [GatesController::class, 'index'])->name('index');
        Route::post('/', [GatesController::class, 'store'])->name('store');
        Route::put('/{gate}', [GatesController::class, 'update'])->name('update');
        Route::post('/{gate}/toggle', [GatesController::class, 'toggle'])->name('toggle');
        Route::delete('/{gate}', [GatesController::class, 'destroy'])->name('destroy');
    });
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('/emails',    [EmailController::class, 'index'])->name('emails.index');
    Route::post('/emails',   [EmailController::class, 'send'])->name('emails.send');
    Route::prefix('gate-authorizations')->name('gate-authorizations.')->group(function () {
        Route::get('/',                                    [GateAuthorizationsController::class, 'index'])->name('index');
        Route::post('/{gateAuthorization}/approve',        [GateAuthorizationsController::class, 'approve'])->name('approve');
        Route::post('/{gateAuthorization}/reject',         [GateAuthorizationsController::class, 'reject'])->name('reject');
        Route::post('/{gateAuthorization}/send-code',      [GateAuthorizationsController::class, 'sendCode'])->name('send-code');
        Route::delete('/{gateAuthorization}',              [GateAuthorizationsController::class, 'destroy'])->name('destroy');
    });
});
