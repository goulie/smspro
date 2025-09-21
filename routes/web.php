<?php

use App\Http\Controllers\Client\ContactController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\GroupController;
use App\Http\Controllers\Client\NotificationController;
use App\Http\Controllers\Client\OrganisationController;
use App\Http\Controllers\Client\PackController;
use App\Http\Controllers\Client\PageController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\Client\SenderNameController;
use App\Http\Controllers\Client\SmsController;
use App\Http\Controllers\Client\UserController;
use App\Http\Controllers\LoginFormController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use TCG\Voyager\Facades\Voyager;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('redirect.dashboard');
    }
    return view('welcome');
});


Route::group(['prefix' => 'admin'], function () {

    Voyager::routes();

    Route::get('login', [LoginFormController::class, 'index'])->name('voyager.login');

    Route::get('/logout', function () {
        Auth::logout();
        return redirect()->route('voyager.login');
    })->name('auth.user.login');
});

Auth::routes();

Route::get('/home', function () {
    return app(\TCG\Voyager\Http\Controllers\VoyagerController::class)->index();
})->name('home');



/* Group for client */
Route::prefix('client')->controller(PageController::class)->group(function () {
    Route::get('/', 'index')->name('client.index');
    Route::get('/', 'index')->name('client.dashboard');
});

/*
|--------------------------------------------------------------------------
| Create user
|--------------------------------------------------------------------------
*/
Route::POST('/create-user', [UserController::class, 'createUser'])->name('create.user');
Route::POST('/verify-otp', [UserController::class, 'verifyOtp'])->name('verify.otp');
Route::get('/verify', [UserController::class, 'otp_page'])->name('page.otp');
/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('redirect.dashboard');

/*
|--------------------------------------------------------------------------
| Contacts
|--------------------------------------------------------------------------
*/
//->middleware(['auth', 'otp.verified'])

Route::prefix('pro')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('contacts')->group(function () {
        Route::get('/', [ContactController::class, 'index'])->name('contacts.index');
        Route::get('/all', [ContactController::class, 'all'])->name('contacts.all');      // Répertoire
        //Route::get('/groupes', [GroupController::class, 'index'])->name('contacts.groupes'); // Groupes
        Route::post('/store', [ContactController::class, 'store'])->name('contacts.store');
        Route::put('/update/{id}', [ContactController::class, 'update'])->name('contacts.update');
        Route::delete('/destroy/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');
    });
    /*
|--------------------------------------------------------------------------
| groupes
|--------------------------------------------------------------------------
*/
    Route::prefix('groupes')->name('groupes.')->group(function () {
        Route::get('/', [App\Http\Controllers\Client\GroupController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\Client\GroupController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\Client\GroupController::class, 'show'])->name('show');
        Route::put('/{id}', [App\Http\Controllers\Client\GroupController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Client\GroupController::class, 'destroy'])->name('destroy');
    });
    /*
|--------------------------------------------------------------------------
| SMS
|--------------------------------------------------------------------------
*/
    Route::prefix('sms')->group(function () {
        Route::get('/add', [SmsController::class, 'index'])->name('sms.create'); // Nouveau SMS
        Route::post('/envoyer', [SmsController::class, 'store'])->name('sms.store');  // Envoi
        Route::get('/historique', [SmsController::class, 'history'])->name('sms.index'); // Historique
    });

    /*
|--------------------------------------------------------------------------
| Packs SMS
|--------------------------------------------------------------------------
*/
    Route::prefix('packs')->group(function () {
        Route::get('/catalogue', [PackController::class, 'catalogue'])->name('packs.catalogue'); // Catalogue
        Route::get('/mes-achats', [PackController::class, 'purchases'])->name('packs.purchases'); // Mes achats
    });

    /*
|--------------------------------------------------------------------------
| Organisations (Admin uniquement)
|--------------------------------------------------------------------------
*/
    Route::prefix('organisations')->middleware('can:isAdmin')->group(function () {
        Route::get('/', [OrganisationController::class, 'index'])->name('organisations.index'); // Liste organisations
        Route::get('/utilisateurs', [UserController::class, 'index'])->name('organisations.users'); // Gestion utilisateurs
    });

    /*
|--------------------------------------------------------------------------
| Paramètres
|--------------------------------------------------------------------------
*/
    Route::prefix('parametres')->group(function () {
        Route::get('/profil', [ProfileController::class, 'index'])->name('parametres.profil');
        Route::get('/sender-name', [SenderNameController::class, 'index'])->name('parametres.sendername');
        Route::get('/notifications', [NotificationController::class, 'index'])->name('parametres.notifications');
    });
});
