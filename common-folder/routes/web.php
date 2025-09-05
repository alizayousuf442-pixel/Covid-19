<?php
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HospitalAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VaccineRegisterController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CovidTestController;
use Illuminate\Support\Facades\Mail;


Route::get('/blog', [BlogController::class, 'userIndex'])->name('blog');
Route::resource('covidtests', CovidTestController::class)->middleware('auth');

Route::resource('vaccine', VaccineRegisterController::class);
Route::resource('contact', ContactController::class);

// Public pages
Route::get('/', [UserController::class, 'index'])->name('index');
Route::get('/contact', fn() => view('user.contact'))->name('contact');
Route::get('/symptoms', fn() => view('user.symptoms'))->name('symptoms');
Route::get('/about', fn() => view('user.about'))->name('about');
Route::get('/prevention.socialdistancing', fn() => view('user.prevention'))->name('prevention.socialdistancing');
Route::get('/prevention.facemask', fn() => view('user.wash'))->name('prevention.facemask');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    // User CRUD
    Route::get('/admin/users', [adminController::class, 'usersIndex'])->name('admin.users.index');
    Route::get('/admin/users/create', [adminController::class, 'usersCreate'])->name('admin.users.create');
    Route::post('/admin/users', [adminController::class, 'usersStore'])->name('admin.users.store');
    Route::get('/admin/users/{id}/edit', [adminController::class, 'usersEdit'])->name('admin.users.edit');
    Route::put('/admin/users/{id}', [adminController::class, 'usersUpdate'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [adminController::class, 'usersDestroy'])->name('admin.users.destroy');
});


Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/contacts', [ContactController::class, 'adminIndex'])->name('admin.contacts.index');
    Route::delete('/admin/contacts/{id}', [ContactController::class, 'destroy'])->name('admin.contacts.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/blogs', [BlogController::class, 'index'])->name('admin.blogs.index');
    Route::get('/admin/blogs/create', [BlogController::class, 'create'])->name('admin.blogs.create');
    Route::post('/admin/blogs/store', [BlogController::class, 'store'])->name('admin.blogs.store');
    Route::get('/admin/blogs/{id}/edit', [BlogController::class, 'edit'])->name('admin.blogs.edit');
    Route::put('/admin/blogs/{id}', [BlogController::class, 'update'])->name('admin.blogs.update');
    Route::delete('/admin/blogs/{id}', [BlogController::class, 'destroy'])->name('admin.blogs.destroy');
});
// Public user routes
Route::get('covidtests/create', [CovidTestController::class, 'create'])->name('covidtests.create');
Route::post('covidtests', [CovidTestController::class, 'store'])->name('covidtests.store');

Route::middleware(['auth', 'hospital'])->prefix('hospital')->name('hospital.')->group(function () {
    Route::get('dashboard', [HospitalAuthController::class, 'index'])->name('dashboard');

    Route::resource('covidtests', CovidTestController::class)->except(['create', 'store']);

   

     Route::get('hospital/contacts', [ContactController::class, 'adminIndex'])->name('hospital.contacts.index');
    Route::delete('hospital/contacts/{id}', [ContactController::class, 'destroy'])->name('hospital.contacts.destroy');
    Route::get('hospital/covid/{covid}/edit', [CovidController::class, 'edit'])->name('hospital.covid.edit');


    Route::resource('vaccine', VaccineRegisterController::class, [
        'names' => [
            'index'   => 'vaccine.index',
            'create'  => 'vaccine.create',
            'store'   => 'vaccine.store',
            'edit'    => 'vaccine.edit',
            'update'  => 'vaccine.update',
            'destroy' => 'vaccine.destroy',
        ]
    ]);

    Route::get('statistics', function () {
        return view('hospital.statistics.index');
    })->name('statistics.index');
});



// User blog listing page
Route::get('/blogs', [BlogController::class, 'userIndex'])->name('blogs.index');
// Statistics
Route::get('/admin/statistics', function () {
    return view('admin.statistics.index');
})->name('admin.statistics.index');

Route::get('/hospital/dashboard', [HospitalAuthController::class, 'index'])
    ->name('hospital.dashboard');

require __DIR__.'/auth.php';
