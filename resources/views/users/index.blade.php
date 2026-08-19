<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center">
            <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-100 leading-tight mb-4 sm:mb-0">
                Gestión de Usuarios
            </h2>
            <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-blue-600 dark:text-blue-400 font-extrabold text-lg hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Añadir Usuario
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-8 px-6 py-4 rounded-2xl bg-green-500/10 border-l-4 border-green-500 shadow-neumorph dark:shadow-neumorph-dark text-green-700 dark:text-green-300 font-semibold animate-pulse">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-8 px-6 py-4 rounded-2xl bg-red-500/10 border-l-4 border-red-500 shadow-neumorph dark:shadow-neumorph-dark text-red-700 dark:text-red-300 font-semibold animate-pulse">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($users as $user)
                    <div class="p-8 rounded-[2rem] bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark flex flex-col justify-between transform transition duration-300 hover:scale-[1.02]">
                        <div>
                            <div class="flex justify-between items-start mb-6">
                                <div class="w-12 h-12 rounded-full shadow-neumorph-inner dark:shadow-neumorph-inner-dark flex items-center justify-center text-blue-500 dark:text-blue-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <span class="px-4 py-1.5 text-xs font-bold uppercase tracking-wider rounded-full shadow-neumorph-inner dark:shadow-neumorph-inner-dark {{ $user->isAdmin() ? 'text-blue-500 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400' }}">
                                    {{ $user->role ?? 'User' }}
                                </span>
                            </div>
                            
                            <h3 class="text-2xl font-black text-gray-800 dark:text-gray-100 mb-1">{{ $user->name }}</h3>
                            <p class="text-gray-500 dark:text-gray-400 font-medium mb-6">{{ $user->email }}</p>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <a href="{{ route('users.edit', $user->id) }}" class="flex items-center justify-center px-4 py-3 rounded-xl shadow-neumorph-inner dark:shadow-neumorph-inner-dark text-gray-500 hover:text-gray-800 dark:hover:text-gray-200 font-semibold transition-all duration-300">
                                Editar
                            </a>
                            
                            @if(auth()->id() !== $user->id)
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este usuario?');" class="flex">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full flex items-center justify-center px-4 py-3 rounded-xl shadow-neumorph-inner dark:shadow-neumorph-inner-dark text-red-500 hover:text-red-700 font-semibold transition-all duration-300">
                                    Eliminar
                                </button>
                            </form>
                            @else
                            <div class="flex items-center justify-center px-4 py-3 rounded-xl shadow-neumorph-inner dark:shadow-neumorph-inner-dark text-gray-400 font-semibold cursor-not-allowed">
                                (Tú)
                            </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 flex flex-col items-center justify-center text-center rounded-[3rem] bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark border-4 border-dashed border-gray-300 dark:border-gray-700">
                        <h3 class="text-2xl font-bold text-gray-700 dark:text-gray-300 mb-2">No hay usuarios</h3>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
