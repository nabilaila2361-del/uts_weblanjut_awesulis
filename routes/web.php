<?php

use App\Http\Controllers\TeamMemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TeamMemberController::class, 'index'])->name('home');
Route::post('/members', [TeamMemberController::class, 'store'])->name('members.store');
Route::put('/members/{member}', [TeamMemberController::class, 'update'])->name('members.update');
Route::delete('/members/{member}', [TeamMemberController::class, 'destroy'])->name('members.destroy');
Route::put('/master', [TeamMemberController::class, 'updateMaster'])->name('master.update');
