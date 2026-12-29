<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ActivityParticipantController;
use App\Http\Controllers\ActivityReportController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Uses 'web' middleware so session-based authentication and CSRF protection
| work seamlessly with browser fetch() requests, while the 'api/*' prefix
| ensures JSON responses and 401 JSON errors on unauthenticated requests.
*/

Route::middleware('web')->group(function () {
    // Public Activity & Quest API
    Route::get('/activities', [ActivityController::class, 'apiIndex'])
        ->name('api.activities.index');

    Route::get('/activities/{id}', [ActivityController::class, 'apiShow'])
        ->name('api.activities.show');

    Route::get('/quests', [UserController::class, 'apiQuests'])
        ->name('api.quests.index');

    // Authenticated API
    Route::middleware('auth')->group(function () {
        Route::post('/activities', [ActivityController::class, 'store'])
            ->name('api.activities.store');

        Route::post('/activities/{id}/join', [ActivityParticipantController::class, 'join'])
            ->name('api.activities.join');

        Route::delete('/activities/{id}/leave', [ActivityParticipantController::class, 'leave'])
            ->name('api.activities.leave');

        Route::post('/activities/{id}/report', [ActivityReportController::class, 'store'])
            ->name('api.activities.report');

        Route::get('/user', [UserController::class, 'apiProfile'])
            ->name('api.user.profile');

        Route::get('/quests/progress', [UserController::class, 'questProgress'])
            ->name('api.quests.progress');

        Route::post('/quests/apply', [UserController::class, 'applyQuest'])
            ->name('api.quests.apply');

        Route::post('/quests/complete', [UserController::class, 'completeQuest'])
            ->name('api.quests.complete');
    });
});
