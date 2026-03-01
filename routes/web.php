<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Depan (Opsional)
Route::get('/', fn () => redirect()->route('login'));

// 2. PUBLIC ROUTES (tanpa login)
Route::prefix('track')->group(function () {
    Route::get('/{code}', [TrackingController::class, 'show'])->name('ticket.track');
    Route::get('/{code}/status', [TrackingController::class, 'liveStatus'])->name('ticket.liveStatus');
});

// 3. AUTHENTICATED ROUTES
Route::middleware(['auth', 'verified'])->group(function () {

    // ✅ Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/dashboard/live-stats', [DashboardController::class, 'liveStats'])->name('dashboard.live-stats');

    // ✅ Tickets (Admin)
    Route::prefix('admin/tickets')->group(function () {
        Route::get('/', [TicketController::class, 'index'])->name('tickets.index');
        Route::get('/create', [TicketController::class, 'create'])->name('tickets.create');
        Route::post('/store', [TicketController::class, 'store'])->name('tickets.store');
        Route::get('/{ticket}/edit', [TicketController::class, 'edit'])->name('tickets.edit');
        Route::match(['put', 'patch'], '/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
        Route::delete('/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
        Route::post('/assign', [TicketController::class, 'assign'])->name('tickets.assign');
        Route::patch('/{ticket}/resolve', [TicketController::class, 'resolve'])->name('tickets.resolve');
    });

    Route::get('/admin/settings', [SettingsController::class, 'index'])->name('admin.settings');
    Route::get('/admin/help', function () { return view('admin.help');})->name('admin.help');

    // ✅ Parse Telegram (keluar dari prefix admin)
    Route::post('/tickets/parse', [TicketController::class, 'parseTelegram'])->name('tickets.parse');

    // ✅ Technicians (Admin)
    Route::prefix('admin/technicians')->group(function () {
        Route::get('/', [TechnicianController::class, 'index'])->name('technicians.index');
        Route::get('/create', [TechnicianController::class, 'create'])->name('technicians.create');
        Route::post('/', [TechnicianController::class, 'store'])->name('technicians.store');
        Route::get('/{technician}', [TechnicianController::class, 'show'])->name('technicians.show');
        Route::get('/{technician}/edit', [TechnicianController::class, 'edit'])->name('technicians.edit');
        Route::match(['put', 'patch'], '/{technician}', [TechnicianController::class, 'update'])->name('technicians.update');
        Route::delete('/{technician}', [TechnicianController::class, 'destroy'])->name('technicians.destroy');
    });

    // ✅ Technician Dashboard & Actions
    Route::middleware(['role:technician'])->prefix('technician')->group(function () {
        Route::get('/dashboard', [TechnicianController::class, 'dashboard'])->name('technician.dashboard');
        Route::get('/history', [TechnicianController::class, 'history'])->name('technician.history');
        Route::get('/profile', [TechnicianController::class, 'profile'])->name('technician.profile');
        Route::post('/update-status', [TechnicianController::class, 'updateStatus'])->name('technician.updateStatus');
        Route::post('/update-location', [TechnicianController::class, 'updateLocation'])->name('technician.updateLocation');
    });

    // ✅ Ticket Status Update (technicians)
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])->name('tickets.updateStatus');

    // ✅ Profile Management (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. GUEST ROUTES
Route::middleware('guest')->group(function () {
    // Login
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Password Reset
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// 5. AUTH ROUTES (email verification, confirm password, logout)
Route::middleware('auth')->group(function () {
    // Email Verification
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // Password Confirmation
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

require __DIR__ . '/auth.php';
