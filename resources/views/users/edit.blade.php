<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-100 leading-tight">
            Editar Usuario: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-8 sm:p-12 rounded-[3rem] bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark">
                
                <form method="POST" action="{{ route('users.update', $user->id) }}" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-700 dark:text-gray-300 ml-2 mb-2 uppercase tracking-wide">Nombre</label>
                        <input id="name" class="block w-full px-6 py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark border-none text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 transition-shadow" type="text" name="name" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2 ml-2" />
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 dark:text-gray-300 ml-2 mb-2 uppercase tracking-wide">Correo Electrónico</label>
                        <input id="email" class="block w-full px-6 py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark border-none text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 transition-shadow" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 ml-2" />
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-bold text-gray-700 dark:text-gray-300 ml-2 mb-2 uppercase tracking-wide">Rol</label>
                        <select id="role" name="role" class="block w-full px-6 py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark border-none text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 transition-shadow" {{ auth()->id() === $user->id ? 'disabled' : '' }}>
                            <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>Usuario Normal</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrador</option>
                        </select>
                        @if(auth()->id() === $user->id)
                            <input type="hidden" name="role" value="{{ $user->role }}">
                            <p class="text-xs text-gray-500 mt-2 ml-2">No puedes cambiar tu propio rol.</p>
                        @endif
                        <x-input-error :messages="$errors->get('role')" class="mt-2 ml-2" />
                    </div>

                    <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">Cambiar Contraseña (Opcional)</h3>
                        <p class="text-sm text-gray-500 mb-6">Déjalo en blanco si no quieres cambiar la contraseña de este usuario.</p>
                        
                        <div class="space-y-6">
                            <div>
                                <label for="password" class="block text-sm font-bold text-gray-700 dark:text-gray-300 ml-2 mb-2 uppercase tracking-wide">Nueva Contraseña</label>
                                <input id="password" class="block w-full px-6 py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark border-none text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 transition-shadow" type="password" name="password" autocomplete="new-password" />
                                <x-input-error :messages="$errors->get('password')" class="mt-2 ml-2" />
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-bold text-gray-700 dark:text-gray-300 ml-2 mb-2 uppercase tracking-wide">Confirmar Nueva Contraseña</label>
                                <input id="password_confirmation" class="block w-full px-6 py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark border-none text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 transition-shadow" type="password" name="password_confirmation" autocomplete="new-password" />
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 ml-2" />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-12 space-x-6">
                        <a class="text-sm font-bold text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100" href="{{ route('users.index') }}">
                            Cancelar
                        </a>

                        <button type="submit" class="px-8 py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-blue-600 dark:text-blue-400 font-extrabold text-lg hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                            Actualizar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
