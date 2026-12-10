<?php
use App\Models\Note;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'landing.about')->name('about');
Route::view('/services', 'services')->name('services');
Route::view('/contact', 'contact')->name('contact');
Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primera nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();

    return 'Nota creada';
});

Route::get('/eliminar-nota', function () {
    $note = Note::latest()->first();

    if ($note) {
        $note->delete();
        return 'Nota eliminada';
    }

    return 'No hay notas para eliminar';
});