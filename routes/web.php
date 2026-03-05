<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AgentController;
use App\Http\Controllers\DirectionController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\SpecialiteController;
use App\Http\Controllers\DiplomeController;
use App\Http\Controllers\StatutController;
use App\Http\Controllers\GrilleController;
use App\Http\Controllers\BaremeController;
use App\Http\Controllers\RemunerationController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\SituationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BackupController;

/*
|--------------------------------------------------------------------------
| PAGE PRINCIPALE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('agents.index');
});

/*
|--------------------------------------------------------------------------
| AGENTS
|--------------------------------------------------------------------------
*/

Route::resource('agents', AgentController::class);

/*
|--------------------------------------------------------------------------
| ORGANISATION HOSPITALIÈRE
|--------------------------------------------------------------------------
*/

Route::resource('directions', DirectionController::class);
Route::resource('services', ServiceController::class);
Route::resource('grades', GradeController::class);
Route::resource('specialites', SpecialiteController::class);
Route::resource('diplomes', DiplomeController::class);
Route::resource('statuts', StatutController::class);

/*
|--------------------------------------------------------------------------
| GESTION DE LA PAIE
|--------------------------------------------------------------------------
*/

Route::resource('grilles', GrilleController::class);
Route::resource('baremes', BaremeController::class);
Route::resource('remunerations', RemunerationController::class);

/*
|--------------------------------------------------------------------------
| RAPPORTS
|--------------------------------------------------------------------------
*/

Route::resource('bulletins', BulletinController::class);
Route::resource('situations', SituationController::class);

/*
|--------------------------------------------------------------------------
| ADMINISTRATION
|--------------------------------------------------------------------------
*/

Route::resource('users', UserController::class);
Route::resource('backup', BackupController::class);

/*
|--------------------------------------------------------------------------
| AJAX SERVICES
|--------------------------------------------------------------------------
*/

Route::get('services/direction/{id}', [AgentController::class, 'servicesByDirection']);

/*
|--------------------------------------------------------------------------
| BULLETIN PDF
|--------------------------------------------------------------------------
*/

Route::get('agents/{agent}/bulletin', [AgentController::class, 'bulletin'])
    ->name('agents.bulletin');

/*
|--------------------------------------------------------------------------
| HOME (AdminLTE)
|--------------------------------------------------------------------------
*/

Route::get('/home', function () {
    return redirect()->route('agents.index');
})->name('home');