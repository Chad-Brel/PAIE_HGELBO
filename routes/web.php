<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\RemunerationController;
use App\Http\Controllers\BaremeController;
use App\Models\Service;

/*
|--------------------------------------------------------------------------
| ROUTE PRINCIPALE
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

Route::get('agents/{agent}/bulletin',
    [AgentController::class, 'bulletin']
)->name('agents.bulletin');

/*
|--------------------------------------------------------------------------
| REMUNERATIONS
|--------------------------------------------------------------------------
*/

Route::get('remunerations/{id}/bulletin', 
    [RemunerationController::class, 'bulletin']
)->name('remunerations.bulletin');

Route::resource('remunerations', RemunerationController::class);

/*
|--------------------------------------------------------------------------
| BAREMES
|--------------------------------------------------------------------------
*/

Route::resource('baremes', BaremeController::class);

/*
|--------------------------------------------------------------------------
| API AJAX - Service → Direction
|--------------------------------------------------------------------------
*/

Route::get('service-direction/{id}', function ($id) {

    $service = Service::with('direction')->find($id);

    if (!$service || !$service->direction) {
        return response()->json(null);
    }

    return response()->json([
        'direction_id'  => $service->direction->id,
        'direction_nom' => $service->direction->nom
    ]);
});

/*
|--------------------------------------------------------------------------
| API AJAX - Direction → Services
|--------------------------------------------------------------------------
*/

Route::get('/services-by-direction/{id}', 
    [AgentController::class, 'servicesByDirection']
);