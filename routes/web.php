<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiNoteController;
use App\Http\Controllers\OpenRouterNoteController;
Route::get('/', function () {
    return view('welcome');
});




Route::get('/process-note', [OpenRouterNoteController::class, 'showForm']);
Route::post('/process-note', [OpenRouterNoteController::class, 'process']);

use App\Http\Controllers\NoteController;

Route::get('/', [NoteController::class, 'create'])->name('notes.create');
Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
Route::get('/notes/{note}', [NoteController::class, 'show'])->name('notes.show');