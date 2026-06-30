<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mi Perfil
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-semibold mb-4">Información del Usuario</h3>

                    <div class="mb-3">
                        <span class="font-medium text-gray-600">Nombre:</span>
                        <span class="ml-2">{{ $user->name }}</span>
                    </div>

                    <div class="mb-3">
                        <span class="font-medium text-gray-600">Correo electrónico:</span>
                        <span class="ml-2">{{ $user->email }}</span>
                    </div>

                    <div class="mb-3">
                        <span class="font-medium text-gray-600">Teléfono:</span>
                        <span class="ml-2">{{ $user->telefono ?? 'No registrado' }}</span>
                    </div>

                    <div class="mb-3">
                        <span class="font-medium text-gray-600">Miembro desde:</span>
                        <span class="ml-2">{{ $user->created_at->format('d/m/Y') }}</span>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('dashboard') }}"
                           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            Volver al Dashboard
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>