<?php

use App\Http\Controllers\Api\AssetController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\TicketCategoryController;
use App\Http\Controllers\Api\TicketCommentController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Tickets: every authenticated role can list/view/create/comment;
    // field-level restrictions are enforced inside the controllers.
    Route::apiResource('tickets', TicketController::class);
    Route::post('/tickets/{ticket}/comments', [TicketCommentController::class, 'store']);

    // Ticket categories are readable by everyone, writable by IT staff/admin.
    Route::get('/ticket-categories', [TicketCategoryController::class, 'index']);
    Route::middleware('role:admin,it_staff')->group(function () {
        Route::post('/ticket-categories', [TicketCategoryController::class, 'store']);
        Route::put('/ticket-categories/{ticketCategory}', [TicketCategoryController::class, 'update']);
        Route::delete('/ticket-categories/{ticketCategory}', [TicketCategoryController::class, 'destroy']);
    });

    // Assets: IT staff/admin manage the inventory; employees can view only.
    Route::get('/assets', [AssetController::class, 'index']);
    Route::get('/assets/{asset}', [AssetController::class, 'show']);
    Route::middleware('role:admin,it_staff')->group(function () {
        Route::post('/assets', [AssetController::class, 'store']);
        Route::put('/assets/{asset}', [AssetController::class, 'update']);
        Route::delete('/assets/{asset}', [AssetController::class, 'destroy']);
        Route::post('/assets/{asset}/assign', [AssetController::class, 'assign']);
        Route::post('/assets/{asset}/unassign', [AssetController::class, 'unassign']);
        Route::post('/assets/{asset}/link-ticket', [AssetController::class, 'linkTicket']);
    });

    // Admin-only management.
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('users', UserController::class);
        Route::apiResource('departments', DepartmentController::class)->except(['show', 'index']);
    });
    Route::get('/departments', [DepartmentController::class, 'index']);
});
