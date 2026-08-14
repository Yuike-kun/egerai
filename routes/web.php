<?php

use App\Http\Controllers\EgeraiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EgeraiController::class, 'home'])->name('home');
Route::get('/login-pegawai', [EgeraiController::class, 'login'])->name('login');
Route::post('/login-pegawai', [EgeraiController::class, 'loginSubmit']);
Route::post('/logout', [EgeraiController::class, 'logout'])->name('logout');
Route::get('/asisten', [EgeraiController::class, 'assistant'])->name('assistant');
Route::post('/api/asisten-chat', [EgeraiController::class, 'chat'])->name('assistant.chat');
Route::get('/history', [EgeraiController::class, 'history'])->name('history');
Route::get('/riwayat-saya', [EgeraiController::class, 'drafts'])->name('drafts');
Route::get('/proposal-manual', [EgeraiController::class, 'manual'])->name('proposal.manual');
Route::post('/proposal-manual/simpan', [EgeraiController::class, 'saveDraft'])->name('proposal.save');
Route::post('/proposal-manual/draft', [EgeraiController::class, 'downloadDraft'])->name('proposal.download-draft');
Route::post('/review', [EgeraiController::class, 'review'])->name('review');
Route::get('/review', [EgeraiController::class, 'review'])->name('review.demo');
Route::post('/finalize', [EgeraiController::class, 'finalize'])->name('finalize');
Route::view('/report', 'report')->name('report');
