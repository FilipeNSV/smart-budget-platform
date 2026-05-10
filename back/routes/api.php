<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Auth\MeController;
use App\Http\Controllers\Api\Budgets\AuditLogController as BudgetsAuditLogController;
use App\Http\Controllers\Api\Budgets\CreateController as BudgetsCreateController;
use App\Http\Controllers\Api\Budgets\DestroyController as BudgetsDestroyController;
use App\Http\Controllers\Api\Budgets\IndexController as BudgetsIndexController;
use App\Http\Controllers\Api\Budgets\ShowController as BudgetsShowController;
use App\Http\Controllers\Api\Budgets\StoreController as BudgetsStoreController;
use App\Http\Controllers\Api\Budgets\UpdateController as BudgetsUpdateController;
use App\Http\Controllers\Api\Customers\CreateController as CustomersCreateController;
use App\Http\Controllers\Api\Customers\DestroyController as CustomersDestroyController;
use App\Http\Controllers\Api\Customers\IndexController as CustomersIndexController;
use App\Http\Controllers\Api\Customers\ShowController as CustomersShowController;
use App\Http\Controllers\Api\Customers\StoreController as CustomersStoreController;
use App\Http\Controllers\Api\Customers\UpdateController as CustomersUpdateController;
use App\Http\Controllers\Api\Dashboard\IndexController as DashboardIndexController;
use App\Http\Controllers\Api\Logs\IndexController as LogsIndexController;
use App\Http\Controllers\Api\Logs\ShowController as LogsShowController;
use App\Http\Controllers\Api\Projects\CreateController as ProjectsCreateController;
use App\Http\Controllers\Api\Projects\DestroyController as ProjectsDestroyController;
use App\Http\Controllers\Api\Projects\IndexController as ProjectsIndexController;
use App\Http\Controllers\Api\Projects\Proposals\CreateController as ProjectProposalsCreateController;
use App\Http\Controllers\Api\Projects\Proposals\DestroyController as ProjectProposalsDestroyController;
use App\Http\Controllers\Api\Projects\Proposals\IndexController as ProjectProposalsIndexController;
use App\Http\Controllers\Api\Projects\Proposals\ShowController as ProjectProposalsShowController;
use App\Http\Controllers\Api\Projects\Proposals\StoreController as ProjectProposalsStoreController;
use App\Http\Controllers\Api\Projects\Proposals\UpdateController as ProjectProposalsUpdateController;
use App\Http\Controllers\Api\Projects\ShowController as ProjectsShowController;
use App\Http\Controllers\Api\Projects\StoreController as ProjectsStoreController;
use App\Http\Controllers\Api\Projects\UpdateController as ProjectsUpdateController;
use App\Http\Controllers\Api\Users\CreateController as UserCreateController;
use App\Http\Controllers\Api\Users\DestroyController as UserDestroyController;
use App\Http\Controllers\Api\Users\IndexController as UserIndexController;
use App\Http\Controllers\Api\Users\ProfileController as UserProfileController;
use App\Http\Controllers\Api\Users\ShowController as UserShowController;
use App\Http\Controllers\Api\Users\StoreController as UserStoreController;
use App\Http\Controllers\Api\Users\UpdateController as UserUpdateController;
use Illuminate\Support\Facades\Route;

Route::post('auth/login', LoginController::class)->name('login');

Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::get('/me', MeController::class)->name('me');
        Route::get('/logout', LogoutController::class)->name('logout');
    });

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', DashboardIndexController::class)->name('index');
    });

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', UserIndexController::class)->name('index');
        Route::get('/create', UserCreateController::class)->name('create');
        Route::get('/profile/{user}', UserProfileController::class)->name('profile');
        Route::get('{user}', UserShowController::class)->name('show');
        Route::post('/', UserStoreController::class)->name('store');
        Route::put('{user}', UserUpdateController::class)->name('update');
        Route::delete('{user}', UserDestroyController::class)->name('destroy');
    });

    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', CustomersIndexController::class)->name('index');
        Route::get('/create', CustomersCreateController::class)->name('create');
        Route::get('{customer}', CustomersShowController::class)->name('show');
        Route::post('/', CustomersStoreController::class)->name('store');
        Route::put('{customer}', CustomersUpdateController::class)->name('update');
        Route::delete('{customer}', CustomersDestroyController::class)->name('destroy');
    });

    Route::prefix('projects')->name('projects.')->group(function () {
        Route::get('/', ProjectsIndexController::class)->name('index');
        Route::get('/create', ProjectsCreateController::class)->name('create');
        Route::get('{project}', ProjectsShowController::class)->name('show');
        Route::post('/', ProjectsStoreController::class)->name('store');
        Route::put('{project}', ProjectsUpdateController::class)->name('update');
        Route::delete('{project}', ProjectsDestroyController::class)->name('destroy');
    });

    Route::prefix('budgets')->name('budgets.')->group(function () {
        Route::get('/', BudgetsIndexController::class)->name('index');
        Route::get('/create', BudgetsCreateController::class)->name('create');
        Route::get('{budget}', BudgetsShowController::class)->name('show');
        Route::get('{budget}/audit-logs', BudgetsAuditLogController::class)->name('audit-logs');
        Route::post('/', BudgetsStoreController::class)->name('store');
        Route::put('{budget}', BudgetsUpdateController::class)->name('update');
        Route::delete('{budget}', BudgetsDestroyController::class)->name('destroy');
    });

    Route::prefix('project-proposals')->name('project_proposals.')->group(function () {
        Route::get('/', ProjectProposalsIndexController::class)->name('index');
        Route::get('/create', ProjectProposalsCreateController::class)->name('create');
        Route::get('{proposal}', ProjectProposalsShowController::class)->name('show');
        Route::post('/', ProjectProposalsStoreController::class)->name('store');
        Route::put('{proposal}', ProjectProposalsUpdateController::class)->name('update');
        Route::delete('{proposal}', ProjectProposalsDestroyController::class)->name('destroy');
    });

    Route::prefix('logs')->name('logs.')->group(function () {
        Route::get('/', LogsIndexController::class)->name('index');
        Route::get('{modelType}/{modelUuid}', LogsShowController::class)->name('show');
    });
});
