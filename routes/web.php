<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckAuthMiddleware;
use App\Http\Middleware\CheckIsAdminRoleMiddleware;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\Student\StudentBookController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\UserBorrowingController;
use App\Http\Controllers\BorrowingController as PinjamUser;  // peminjaman buku, **hapus ini**
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ShelfController;
use App\Http\Controllers\Admin\PublisherController;
use App\Http\Controllers\Admin\BorrowingController as AdminBorrowingController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\User\UserProfileController;


// ==========================
// Public Routes
// ==========================

// Home
Route::get('/', [HomeController::class, 'index'])->name('user.home');

// Auth: Register
Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'index')->name('auth.register');
    Route::post('/register', 'action')->name('auth.registerAction');
});

// Auth: Login / Logout
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'index')->name('auth.login');
    Route::post('/login', 'action')->name('auth.loginAction');
    Route::post('/logout', 'logout')->name('auth.logout');
});


// ==========================
// Student Routes (Login required)
// ==========================
Route::middleware(CheckAuthMiddleware::class)->group(function () {

    // 📚 Buku untuk student


    // 👤 Profil
    Route::get('/profile/{id}/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/{id}/update', [ProfileController::class, 'update'])->name('profile.update');
});


// ==========================
// Admin Routes (Login + Admin Role required)
// ==========================
Route::middleware([CheckAuthMiddleware::class, CheckIsAdminRoleMiddleware::class])->prefix('admin')->name('admin.')->group(function () {

    // 📊 Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // ✍️ Author
    Route::controller(AuthorController::class)->group(function () {
        Route::get('/author', 'index')->name('author');
        Route::post('/author', 'store')->name('author.store');
        Route::patch('/author/{author_id}', 'update')->name('author.update');
        Route::delete('/author/{author_id}', 'delete')->name('author.delete');
    });

    // 🏢 Publisher
    Route::controller(PublisherController::class)->group(function () {
        Route::get('/publisher', 'index')->name('publisher');
        Route::post('/publisher/store', 'store')->name('publisher.store');
        Route::patch('/publisher/update/{publisher_id}', 'update')->name('publisher.update');
        Route::delete('/publisher/delete/{publisher_id}', 'delete')->name('publisher.delete');
    });

    // 📁 Category
    Route::controller(CategoryController::class)->group(function () {
        Route::get('/category', 'index')->name('category');
        Route::post('/category', 'store')->name('category.store');
        Route::patch('/category/{category_id}', 'update')->name('category.update');
        Route::delete('/category/{category_id}', 'delete')->name('category.delete');
    });

    // 🗄️ Shelf
    Route::controller(ShelfController::class)->group(function () {
        Route::get('/shelf', 'index')->name('shelf');
        Route::post('/shelf', 'store')->name('shelf.store');
        Route::patch('/shelf/{shelf_id}', 'update')->name('shelf.update');
        Route::delete('/shelf/{shelf_id}', 'delete')->name('shelf.delete');
    });




    // 📦 Borrowings (Admin)
    Route::controller(AdminBorrowingController::class)->group(function () {
        Route::get('/borrowing', 'index')->name('borrowings.index');
        Route::post('/borrowing/{id}/update', 'update')->name('borrowings.update');
    });

});



    Route::post('/book', [AdminBookController::class, 'store'])->name('book.store');  // <== Ini yang kamu butuhkan
    // 📚 Book
    Route::controller(AdminBookController::class)->group(function () {
    Route::get('admin/book', 'index')->name('admin.books.index');
    Route::get('admin/book/create', 'create')->name('books.create');
    Route::post('admin/book', 'store')->name('book.store');  // <== Ini yang kamu butuhkan
    Route::get('admin/book/{book}/edit', 'edit')->name('book.edit');
    Route::patch('admin/book/{book}', 'update')->name('book.update');
    Route::delete('admin/book/{book}', 'destroy')->name('book.destroy');
    Route::get('admin/book/{book}', 'show')->name('books.show');
});




    Route::get('/student/book', [StudentBookController::class, 'index'])->name('books');

    // 📥 Pinjam buku
    Route::post('/student/book/{book}', [PinjamUser::class, 'borrowBook'])->name('borrow.book');

    // 📖 Riwayat Peminjaman
    Route::get('/student/borrowing', [UserBorrowingController::class, 'index'])->name('user.borrowings');
    Route::post('/student/{borrowing}/return', [UserBorrowingController::class, 'markReturned'])->name('user.borrowings.return');


    Route::controller(SettingsController::class)->group(function () {
    // Route::get('/settings/{id}', 'edit')->name('admin.settings');
    // Route::patch('/settings/update-profile-image', 'updateProfileImage')->name('admin.settings.updateProfileImage');
});


   // Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/profile/{id}', [SettingsController::class, 'edit'])->name('settings');
    Route::patch('/profile/{id}/update', [SettingsController::class, 'update'])->name('profile.update');
    Route::patch('/profile/update-image', [SettingsController::class, 'updateProfileImage'])->name('settings.updateProfileImage');
});

// Student Routes
Route::prefix('student')->name('student.')->group(function () {
    Route::get('/profile/{id}', [UserProfileController::class, 'edit'])->name('profile');
    Route::patch('/profile/{id}/update', [UserProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/update-image', [UserProfileController::class, 'updateProfileImage'])->name('settings.updateProfileImage');
});
