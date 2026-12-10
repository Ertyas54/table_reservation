<?php

use App\Http\Controllers\ProfileController;
use App\Livewire\Bookings\BookingRequestList;
use App\Livewire\Bookings\BookingRequests;
use App\Livewire\Bookings\CreateBookingRequest;
use App\Livewire\Restaurants\RestaurantForm;
use App\Livewire\Restaurants\RestaurantList;
use App\Livewire\Restaurants\ManageManagers;
use App\Livewire\Tables\TableForm;
use App\Livewire\Tables\TableList;
use App\Livewire\Users\Edit as UserEdit;
use App\Livewire\Users\Index as UserIndex;
use Illuminate\Support\Facades\Route;
use App\Livewire\WaiterRequests;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/restaurants', RestaurantList::class)->name('restaurants.index');
    Route::get('/restaurants/{restaurant}/tables', TableList::class)->name('tables.index');

    Route::middleware(['role:client,admin'])->group(function () {
        Route::get('/restaurants/{restaurant}/bookings/create', CreateBookingRequest::class)
            ->name('bookings.create');
        Route::get('/bookings/my', BookingRequests::class)->name('bookings.my');
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/restaurants/create', RestaurantForm::class)->name('restaurants.create');
        Route::get('/users', UserIndex::class)->name('users.index');
        Route::get('/users/{user}/edit', UserEdit::class)->name('users.edit');
    });

    Route::middleware(['auth', 'role:admin,owner,manager'])->group(function () {
        Route::get('/restaurants/{restaurant}/edit', RestaurantForm::class)->name('restaurants.edit');
        Route::get('/restaurants/{restaurant}/tables/create', TableForm::class)->name('tables.create');
        Route::get('/restaurants/{restaurant}/tables/{table}/edit', TableForm::class)->name('tables.edit');
    });

    Route::middleware(['auth', 'role:admin,owner,manager'])->group(function () {
        Route::get('/admin/booking-requests', BookingRequestList::class)->name('admin.booking-requests');
    });

    Route::middleware(['auth', 'role:admin,owner'])->group(function () {
        Route::get('/restaurants/{restaurant}/managers', ManageManagers::class)
            ->name('restaurants.managers');
    });

    Route::middleware(['role:waiter'])->group(function () {
        Route::get('/waiter/requests', WaiterRequests::class)->name('waiter.requests');
    });
});

require __DIR__.'/auth.php';
