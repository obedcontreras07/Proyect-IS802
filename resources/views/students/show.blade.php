@extends('layouts.app')

@section('title', 'Detalles del Estudiante')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-700/50">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Información del Estudiante</h2>
        <a href="{{ route('students.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
            &larr; Volver
        </a>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Student Info -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b pb-2">Datos Académicos</h3>
                <dl class="grid grid-cols-1 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Matrícula</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white font-mono bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded inline-block">
                            {{ $student->matricula }}
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Persona Info -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b pb-2">Datos Personales</h3>
                <dl class="grid grid-cols-1 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Nombre Completo</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white font-medium">{{ $student->persona->nombre_completo }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">DNI</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $student->persona->dni }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Correo Electrónico</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $student->persona->email ?? 'No registrado' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Teléfono</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $student->persona->telefono ?? 'No registrado' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="mt-8 flex justify-end space-x-3 pt-6 border-t border-gray-100 dark:border-gray-700">
            @can('students.edit')
                <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                    Editar
                </a>
            @endcan
        </div>
    </div>
</div>
@endsection
