<?php

use App\Http\Controllers\EtudiantAuthController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\SeanceController;
use App\Http\Controllers\EnseignantAuthController;
use App\Http\Controllers\EmploiAutoController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\CoordinateurInfoAuthController;
use App\Http\Controllers\CoordinateurEcoAuthController;
use App\Http\Controllers\CoordinateurAgroAuthController;
use App\Http\Controllers\EnseignantDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmploiDuTempsController;
use App\Http\Controllers\ReservationController; // ← ligne déjà présente

// ⚠️ PLACE CE BLOC ICI (avant auth, avant fallback)
Route::prefix('reservations')->group(function () {
    Route::get('/create', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/store', [ReservationController::class, 'store'])->name('reservations.store');
});
Route::view('/login', 'auth.profil')->name('login');
// Logout générique (pour tous les rôles)
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login')->with('success', 'Vous êtes déconnecté.');
})->name('logout');
/* ===== PAGES STATIQUES ===== */
Route::view('/', 'welcome')->name('accueil');
Route::view('/profil', 'auth.profil')->name('profil');
Route::post('/contact', function () {
    \Log::info('Contact reçu', request()->all());
    return back()->with('success', 'Message envoyé avec succès.');
})->name('contact.submit');

/* ===== AUTH PAR RÔLE ===== */
Route::view('/login/etudiant',        'auth.login-etudiant')       ->name('login.etudiant');
Route::view('/login/enseignant',      'auth.login-enseignant')     ->name('login.enseignant');
Route::view('/login/admin',           'auth.login-admin')          ->name('login.admin');
Route::view('/login/coordinateur-info',  'auth.login-coordinateur-info')->name('login.coordinateur-info');
Route::view('/login/coordinateur-eco',   'auth.login-coordinateur-eco') ->name('login.coordinateur-eco');
Route::view('/login/coordinateur-agro',  'auth.login-coordinateur-agro')->name('login.coordinateur-agro');

/* ===== AUTH POST ===== */
Route::post('/login/etudiant',        [EtudiantAuthController::class, 'login'])->name('etudiant.login');
Route::post('/register/etudiant',     [EtudiantAuthController::class, 'register'])->name('etudiant.register');
Route::post('/login/etudiant/recovery', [EtudiantAuthController::class, 'sendRecovery'])->name('etudiant.sendRecovery');

Route::post('/login/enseignant',      [EnseignantAuthController::class, 'login'])->name('enseignant.login');
Route::post('/register/enseignant',   [EnseignantAuthController::class, 'register'])->name('enseignant.register');
Route::post('/login/enseignant/recovery', [EnseignantAuthController::class, 'sendRecovery'])->name('enseignant.sendRecovery');

Route::post('/login/admin',           [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/register/admin',        [AdminAuthController::class, 'register'])->name('admin.register');
Route::post('/login/admin/recovery',  [AdminAuthController::class, 'sendRecovery'])->name('admin.sendRecovery');

Route::post('/login/coordinateur-info',  [CoordinateurInfoAuthController::class, 'login'])->name('coordinateur-info.login');
Route::post('/register/coordinateur-info', [CoordinateurInfoAuthController::class, 'register'])->name('coordinateur-info.register');
Route::post('/login/coordinateur-info/recovery', [CoordinateurInfoAuthController::class, 'sendRecovery'])->name('coordinateur-info.sendRecovery');

Route::post('/login/coordinateur-eco',   [CoordinateurEcoAuthController::class, 'login'])->name('coordinateur-eco.login');
Route::post('/register/coordinateur-eco', [CoordinateurEcoAuthController::class, 'register'])->name('coordinateur-eco.register');
Route::post('/login/coordinateur-eco/recovery', [CoordinateurEcoAuthController::class, 'sendRecovery'])->name('coordinateur-eco.sendRecovery');

Route::post('/login/coordinateur-agro',  [CoordinateurAgroAuthController::class, 'login'])->name('coordinateur-agro.login');
Route::post('/register/coordinateur-agro', [CoordinateurAgroAuthController::class, 'register'])->name('coordinateur-agro.register');
Route::post('/login/coordinateur-agro/recovery', [CoordinateurAgroAuthController::class, 'sendRecovery'])->name('coordinateur-agro.sendRecovery');

/* ===== CRUD SALLES ===== */
Route::resource('salles', \App\Http\Controllers\SalleController::class);


/* ===== DASHBOARDS (auth) ===== */
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/etudiant',     function () { return view('dashboard.etudiant'); })->name('etudiant.dashboard');
   
    Route::view('/dashboard/admin',       'dashboard.admin')       ->name('admin.dashboard');
    Route::view('/dashboard/coordinateur-info','dashboard.coordinateur-info')->name('coordinateur-info.dashboard');
    Route::view('/dashboard/coordinateur-eco', 'dashboard.coordinateur-eco') ->name('coordinateur-eco.dashboard');
    Route::view('/dashboard/coordinateur-agro','dashboard.coordinateur-agro')->name('coordinateur-agro.dashboard');
    Route::get('/dashboard/coordinateur-info', [\App\Http\Controllers\CoordinateurInfoController::class,'index'])
         ->name('coordinateur-info.dashboard');

    Route::get('/coordinateur-info/filiere/{filiere}', [\App\Http\Controllers\CoordinateurInfoController::class,'filiere'])
         ->name('coordinateur-info.filiere');

    Route::get('/coordinateur-info/filiere/{filiere}/{semestre}', [\App\Http\Controllers\CoordinateurInfoController::class,'semestre'])
         ->name('coordinateur-info.semestre');
    Route::get('/dashboard/coordinateur-eco', [\App\Http\Controllers\CoordinateurEcoController::class,'index'])
         ->name('coordinateur-eco.dashboard');

    Route::get('/coordinateur-eco/filiere/{filiere}', [\App\Http\Controllers\CoordinateurEcoController::class,'filiere'])
         ->name('coordinateur-eco.filiere');

    Route::get('/coordinateur-eco/filiere/{filiere}/{semestre}', [\App\Http\Controllers\CoordinateurEcoController::class,'semestre'])
         ->name('coordinateur-eco.semestre');
    Route::get('/dashboard/coordinateur-agro', [\App\Http\Controllers\CoordinateurAgroController::class,'index'])
         ->name('coordinateur-agro.dashboard');

    Route::get('/coordinateur-agro/filiere/{filiere}', [\App\Http\Controllers\CoordinateurAgroController::class,'filiere'])
         ->name('coordinateur-agro.filiere');

    Route::get('/coordinateur-agro/filiere/{filiere}/{semestre}', [\App\Http\Controllers\CoordinateurAgroController::class,'semestre'])
         ->name('coordinateur-agro.semestre');
    Route::get('/etudiant/emploi/{filiere}/{semestre}', [\App\Http\Controllers\EtudiantController::class,'emploi'])
         ->name('etudiant.emploi'); 
     Route::get('/etudiant/emploi/download/{filiere}/{semestre}/{format}', [EtudiantController::class, 'download'])
     ->name('etudiant.emploi.download');       
    // après les autres routes admin

    Route::get('/dashboard/admin', function () {
        return view('dashboard.admin');
    })->name('admin.dashboard');
   
     // Dashboard principal
    Route::get('/dashboard/enseignant', [EnseignantDashboardController::class, 'index'])
         ->name('enseignant.dashboard');

    // Emploi d’un enseignant donné
    Route::get('/enseignant/{enseignant}/emploi', [EnseignantDashboardController::class, 'emploi'])
         ->name('enseignant.emploi');
     Route::get('/enseignant/{enseignant}/emploi/download/{format}', [EnseignantDashboardController::class, 'download'])
         ->name('enseignant.emploi.download');  
     Route::resource('emploi', EmploiDuTempsController::class);    
});
/* ===== PAGES FILIÈRES ===== */
Route::view('/filiere/gi', 'filieres.gi')->name('filiere.gi');
Route::view('/filiere/isitw', 'filieres.isitw')->name('filiere.isitw');
Route::view('/filiere/cstc', 'filieres.cstc')->name('filiere.cstc');
Route::view('/filiere/tm', 'filieres.tm')->name('filiere.tm');
Route::view('/filiere/cca&cgf', 'filieres.cca&cgf')->name('filiere.cca&cgf');
Route::view('/filiere/ga', 'filieres.ga')->name('filiere.ga');
Route::view('/filiere/ge', 'filieres.ge')->name('filiere.ge');
Route::view('/filiere/etde', 'filieres.etde')->name('filiere.etde');
Route::view('/filiere/bdapa', 'filieres.bdapa')->name('filiere.bdapa');
Route::post('/emploi/generer-auto/{filiere}/{semestre}', [EmploiAutoController::class, 'generer'])
    ->name('emploi.generer-auto');
// routes/web.php
Route::get('/seances/{seance}/edit', [SeanceController::class, 'edit'])->name('seances.edit');
Route::put('/seances/{seance}', [SeanceController::class, 'update'])->name('seances.update');
Route::delete('/seances/{seance}', [SeanceController::class, 'destroy'])->name('seances.destroy');
