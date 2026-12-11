<?php
use App\Models\Note;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;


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

Route::prefix('students')->group(function () {
    Route::get('/by-id', [StudentController::class, 'byId'])->name('students.by-id');
    Route::get('/by-lastname', [StudentController::class, 'byLastName'])->name('students.by-lastname');
    Route::get('/filter-letter', [StudentController::class, 'startsWith'])->name('students.filter-letter');
    Route::get('/filter-lastnames', [StudentController::class, 'inLastNames'])->name('students.filter-lastnames');
});

Route::get('/crear-empleado', function () {

    Employee::create([
        'emp_id' => 3,
        'emp_firstname' => 'Juan',
        'emp_lastname' => 'Pérez',
        'emp_birth_date' => '1995-05-10',
        'emp_hire_date' => '2024-01-15',
        'salary' => 25000.50
    ]);

    return 'Empleado creado correctamente';
});
/* Esto a sido una confusión porque no se leer
Route::get('/students/by/id', function () {

$student = Employee::create([
'stu_id'         => 9,
'stu_firsname'  => 'Elena',
'stu_lastname'   => 'Moreno',
'stu_bith_date' => '2004-02-11',
'stu_enrollment_date'  => '2022-09-15',
'avaregate'         => 7.80,
]);
});

 return 'Estudiante creados correctamente ' ;
 */