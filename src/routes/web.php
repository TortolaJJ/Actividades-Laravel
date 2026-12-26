
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Employee;

Route::view('/', 'home')->name('home');

Route::view('/services', 'services')->name('services');

Route::view('/contact', 'contact')->name('contact');

Route::get('/crear-empleado', function () {
    Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'Carlos',
        'emp_lastname' => 'Garcia Lopez',
        'emp_birth_date' => '1995-06-15',
        'emp_hire_date' => '2024-01-10',
        'salary' => 2500.50,
    ]);

    return 'Empleado creado correctamente';
});