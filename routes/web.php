<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Response;
use App\Models\Reservation;
// Public Routes
Route::get('/', [HomeController::class, 'home']);
Route::get('/services', [HomeController::class, 'index']);
Route::get('/service_details/{id}', [HomeController::class, 'service_details']);

// Authentication and Dashboard
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Route for user bookings
    Route::get('/accepted_bookings', [ReservationController::class, 'showUserBookings'])->name('user.bookings');
});

// Admin Routes
Route::post('/add_service', [AdminController::class, 'add_service']);
Route::get('/create_service', [AdminController::class, 'create_service']);
Route::get('/show_service', [AdminController::class, 'show_service']);
Route::get('/delete_service/{id}', [AdminController::class, 'delete_service']);
Route::post('/addreservation/{id}', [HomeController::class, 'addreservation']);
Route::get('/show_reservation', [AdminController::class, 'show_reservation']);
Route::get('edit_service/{id}', [AdminController::class, 'edit'])->name('edit_service');
Route::post('update_service/{id}', [AdminController::class, 'update'])->name('update_service');
Route::get('/graph', [ChartController::class, 'user_chart']);
Route::get('/export_reservation', [ReservationController::class, 'export'])->name('export_reservation');

// Reservation Management Routes
Route::post('/show_reservation/accept/{id}', [ReservationController::class, 'accept'])->name('reservation.accept');
Route::post('/show_reservation/deny/{id}', [ReservationController::class, 'deny'])->name('reservation.deny');
Route::get('/show_reservation', [ReservationController::class, 'showReservations'])->name('show_reservations');
Route::delete('/reservation/{reservation}', [ReservationController::class, 'destroy'])->name('reservation.delete');

// Redirect logic
Route::get('/redirect', function () {
    if (Auth::check()) {
        $user = Auth::user();  // Get the authenticated user

        if ($user->usertype == '1' && request()->path() != 'create_service') {
            return redirect('/create_service');
        } elseif ($user->usertype == '0' && request()->path() != '/') {
            return redirect()->to('http://127.0.0.1:8000/');
        }
    }

    return redirect('/login');
});

Route::get('accepted_bookings', [ReservationController::class, 'showUserBookings'])->name('accepted_bookings');


// Reservation Cancellation
Route::post('/reservation/cancel/{id}', [ReservationController::class, 'cancel'])->name('reservation.cancel');

Route::get('/new-bookings', function () {
    // Fetch all pending bookings in descending order of creation
    $pendingBookings = Reservation::where('status', 'pending')
                                  ->orderBy('created_at', 'desc')
                                  ->get();

    // Return the result as a JSON response
    return Response::json($pendingBookings);
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/accepted_bookings', [ReservationController::class, 'showUserBookings'])->name('user.bookings');
});
