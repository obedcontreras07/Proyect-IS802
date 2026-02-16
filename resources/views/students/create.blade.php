@extends('layouts.app')

@section('title', 'Crear Estudiante')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Nuevo Estudiante</h2>
        <a href="{{ route('students.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
            &larr; Volver
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
            <ul class="list-disc list-inside text-red-600 dark:text-red-400">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 gap-6">
            <!-- Persona Selection -->
            <div>
                <label for="persona_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Persona</label>
                <select name="persona_id" id="persona_id" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:focus:ring-blue-800 transition">
                    <option value="">-- Seleccione una persona --</option>
                    @foreach($personas as $persona)
                        <option value="{{ $persona->id }}" {{ old('persona_id') == $persona->id ? 'selected' : '' }}>
                            {{ $persona->nombre_completo }} ({{ $persona->dni }})
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Solo aparecen personas que no son estudiantes aún.</p>
            </div>

            <!-- Matricula -->
            <div>
                <label for="matricula" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Matrícula</label>
                <input type="text" name="matricula" id="matricula" value="{{ old('matricula') }}" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:focus:ring-blue-800 transition" placeholder="Ej: 2026-0001" required>
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg shadow-sm transition-colors duration-200">
                Guardar Estudiante
            </button>
        </div>
    </form>
</div>
@endsection
