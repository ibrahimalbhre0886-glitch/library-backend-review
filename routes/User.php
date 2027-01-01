
<?php

use App\Http\Controllers\Api\User\BookController;
use App\Http\Controllers\Api\User\FavoriteController;
use App\Http\Controllers\Api\User\ProfileController;
use App\Http\Controllers\Api\User\CategoryController;
use App\Http\Controllers\Api\User\AuthorController;
use App\Http\Controllers\Api\User\UserLoanController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')
    ->name('user.')
    ->group(function () {

        // Profile
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/', [ProfileController::class, 'show'])
                ->middleware('can:profile.view-own')
                ->name('show');

            Route::put('/', [ProfileController::class, 'update'])
                ->middleware('can:profile.update-own')
                ->name('update');

            Route::post('/password', [ProfileController::class, 'changePassword'])
                ->middleware('can:profile.change-password')
                ->name('password');

            Route::post('/language', [ProfileController::class, 'changeLanguage'])
                ->middleware('can:profile.change-language')
                ->name('language');

            Route::post('/avatar', [ProfileController::class, 'uploadAvatar'])
                ->middleware('can:profile.update-own')
                ->name('avatar');
        });

        // Books
        Route::prefix('books')->name('books.')->group(function () {
            Route::get('/', [BookController::class, 'index'])
                ->middleware('can:books.view')
                ->name('index');

            Route::get('/{book}', [BookController::class, 'show'])
                ->middleware('can:books.view')
                ->name('show');
        });

        // Categories
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])
                ->middleware('can:categories.view')
                ->name('index');

            Route::get('/{category}/books', [CategoryController::class, 'books'])
                ->middleware('can:categories.view')
                ->name('books');

            Route::get('/{category}', [CategoryController::class, 'show'])
                ->middleware('can:categories.view')
                ->name('show');
        });

        // Authors
        Route::prefix('authors')->name('authors.')->group(function () {
            Route::get('/', [AuthorController::class, 'index'])
                ->middleware('can:authors.view')
                ->name('index');

            Route::get('/{author}/books', [AuthorController::class, 'books'])
                ->middleware('can:authors.view')
                ->name('books');

            Route::get('/{author}', [AuthorController::class, 'show'])
                ->middleware('can:authors.view')
                ->name('show');
        });

        // Favorites
        Route::prefix('favorites')->name('favorites.')->group(function () {
            Route::get('/', [FavoriteController::class, 'index'])
                ->middleware('can:favorites.view-own')
                ->name('index');

            Route::post('/', [FavoriteController::class, 'store'])
                ->middleware('can:favorites.create-own')
                ->name('store');

            Route::delete('/{favorite}', [FavoriteController::class, 'destroy'])
                ->middleware('can:favorites.delete-own')
                ->name('destroy');
        });

        // Loans (outside requested scope)
        Route::prefix('loans')->name('loans.')->group(function () {
            Route::get('/', [UserLoanController::class, 'index'])
                ->middleware('can:loans.view-own')
                ->name('index');

            Route::post('/', [UserLoanController::class, 'store'])
                ->middleware('can:loans.create')
                ->name('store');

            Route::get('/{loan}', [UserLoanController::class, 'show'])
                ->middleware('can:loans.view-own')
                ->name('show');

            Route::patch('/{loan}/receive', [UserLoanController::class, 'receive'])
                ->middleware('can:loans.mark-received-own')
                ->name('receive');
        });

        // Payments
        // Notifications
        // Reports
    });
