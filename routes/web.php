<?php

use App\Livewire\Roles\RolesIndex;
use App\Livewire\Users\UsersIndex;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');


Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', fn () => view('dashboard'))
        ->name('dashboard');

    Route::middleware('permission:users.view')
        ->get('/users', fn () => view('users.index'))
        ->name('users.index');

    Route::middleware('permission:users.create')
        ->get('/users/create', fn () => view('users.create'))
        ->name('users.create');

    Route::middleware('permission:users.edit')
        ->get('/users/{user}/edit', fn (\App\Models\User $user) => view('users.edit', compact('user')))
        ->name('users.edit');

    Route::middleware('permission:roles.view')
        ->get('/roles', fn () => view('roles.index'))
        ->name('roles.index');

    Route::middleware('permission:roles.create')
        ->get('/roles/create', fn () => view('roles.create'))
        ->name('roles.create');

    Route::middleware('permission:roles.edit')
        ->get('/roles/{role}/edit', fn (\Spatie\Permission\Models\Role $role) => view('roles.edit', compact('role')))
        ->name('roles.edit');

    Route::middleware('permission:roles.view')
        ->get('/settings', fn () => view('settings.index'))
        ->name('settings.index');

    Route::middleware('permission:audit.view')
        ->get('/audit', fn () => view('admin.audit'))
        ->name('audit.index');


    // Personas CRUD
    Route::middleware('permission:personas.view')
        ->get('/personas', [\App\Http\Controllers\PersonaController::class, 'index'])
        ->name('personas.index');

    Route::middleware('permission:personas.create')
        ->get('/personas/create', [\App\Http\Controllers\PersonaController::class, 'create'])
        ->name('personas.create');

    Route::middleware('permission:personas.create')
        ->post('/personas', [\App\Http\Controllers\PersonaController::class, 'store'])
        ->name('personas.store');

    Route::middleware('permission:personas.view')
        ->get('/personas/{persona}', [\App\Http\Controllers\PersonaController::class, 'show'])
        ->name('personas.show');

    Route::middleware('permission:personas.edit')
        ->get('/personas/{persona}/edit', [\App\Http\Controllers\PersonaController::class, 'edit'])
        ->name('personas.edit');

    Route::middleware('permission:personas.edit')
        ->put('/personas/{persona}', [\App\Http\Controllers\PersonaController::class, 'update'])
        ->name('personas.update');

    Route::middleware('permission:personas.delete')
        ->delete('/personas/{persona}', [\App\Http\Controllers\PersonaController::class, 'destroy'])
        ->name('personas.destroy');


    // Ubicaciones Routes
    Route::group(['prefix' => 'ubicaciones', 'as' => 'ubicaciones.'], function () {
        // Departamentos
        Route::middleware('permission:departamentos.index')
            ->get('/departamentos', [\App\Http\Controllers\DepartamentoController::class, 'index'])
            ->name('departamentos.index');

        Route::middleware('permission:departamentos.create')
            ->get('/departamentos/create', [\App\Http\Controllers\DepartamentoController::class, 'create'])
            ->name('departamentos.create');

        Route::middleware('permission:departamentos.create')
            ->post('/departamentos', [\App\Http\Controllers\DepartamentoController::class, 'store'])
            ->name('departamentos.store');

        Route::middleware('permission:departamentos.index')
            ->get('/departamentos/{departamento}', [\App\Http\Controllers\DepartamentoController::class, 'show'])
            ->name('departamentos.show');

        Route::middleware('permission:departamentos.edit')
            ->get('/departamentos/{departamento}/edit', [\App\Http\Controllers\DepartamentoController::class, 'edit'])
            ->name('departamentos.edit');

        Route::middleware('permission:departamentos.edit')
            ->put('/departamentos/{departamento}', [\App\Http\Controllers\DepartamentoController::class, 'update'])
            ->name('departamentos.update');

        Route::middleware('permission:departamentos.delete')
            ->delete('/departamentos/{departamento}', [\App\Http\Controllers\DepartamentoController::class, 'destroy'])
            ->name('departamentos.destroy');
    });


    // Estudiantes CRUD
    Route::middleware('permission:students.view')
        ->get('/students', [\App\Http\Controllers\StudentController::class, 'index'])
        ->name('students.index');

    Route::middleware('permission:students.create')
        ->get('/students/create', [\App\Http\Controllers\StudentController::class, 'create'])
        ->name('students.create');

    Route::middleware('permission:students.create')
        ->post('/students', [\App\Http\Controllers\StudentController::class, 'store'])
        ->name('students.store');

    Route::middleware('permission:students.view')
        ->get('/students/{student}', [\App\Http\Controllers\StudentController::class, 'show'])
        ->name('students.show');

    Route::middleware('permission:students.edit')
        ->get('/students/{student}/edit', [\App\Http\Controllers\StudentController::class, 'edit'])
        ->name('students.edit');

    Route::middleware('permission:students.edit')
        ->put('/students/{student}', [\App\Http\Controllers\StudentController::class, 'update'])
        ->name('students.update');

    Route::middleware('permission:students.delete')
        ->delete('/students/{student}', [\App\Http\Controllers\StudentController::class, 'destroy'])
        ->name('students.destroy');
});

require __DIR__.'/auth.php';


