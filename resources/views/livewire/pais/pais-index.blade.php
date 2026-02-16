<div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <div class="w-1/3">
            <x-input type="text" wire:model.live="search" placeholder="Buscar país..." class="w-full" />
        </div>
        @can('pais.create')
            <a href="{{ route('ubicaciones.pais.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Crear País
            </a>
        @endcan
    </div>

    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-600 uppercase tracking-wider">
                    ID
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-600 uppercase tracking-wider">
                    Nombre
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-600 uppercase tracking-wider">
                    Acciones
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($paises as $pais)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-green-600">
                        {{ $pais->id }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-green-600">
                        {{ $pais->nombre }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        @can('pais.edit')
                            <a href="{{ route('ubicaciones.pais.edit', $pais) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">Editar</a>
                        @endcan
                        
                        @can('pais.delete')
                            <form action="{{ route('ubicaciones.pais.destroy', $pais) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Está seguro de eliminar este país?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-6 py-4 text-center text-green-600">
                        No se encontraron países.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $paises->links() }}
    </div>
</div>
