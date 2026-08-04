<?php
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;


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
    return view('welcome');
});

use App\Models\Event;
use App\Models\User;

Route::get('/dashboard', function () {
    $totalEvents = Event::count();
    $totalStudents = User::count();
    $totalRegistrations = \DB::table('event_student')->count();

    return view('dashboard', [
        'totalEvents' => $totalEvents,
        'totalStudents' => $totalStudents,
        'totalRegistrations' => $totalRegistrations,
    ]);
})->middleware(['auth'])->name('dashboard');
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/create', [EventController::class, 'create']);
Route::post('/events', [EventController::class, 'store']);
Route::post('/events/{id}/register', [EventController::class, 'register'])->middleware('auth');
Route::get('/events/{id}', [EventController::class, 'show']);
Route::get('/events/{id}/edit', [EventController::class, 'edit']);
Route::put('/events/{id}', [EventController::class, 'update']);
Route::delete('/events/{id}', [EventController::class, 'destroy']);

require __DIR__.'/auth.php';
