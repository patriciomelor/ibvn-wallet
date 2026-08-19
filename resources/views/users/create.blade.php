<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-100 leading-tight">
            Añadir Usuario
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-8 sm:p-12 rounded-[3rem] bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark">
                
                <form method="POST" action="{{ route('users.store') }}" class="space-y-8">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-700 dark:text-gray-300 ml-2 mb-2 uppercase tracking-wide">Nombre</label>
                        <input id="name" class="block w-full px-6 py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark border-none text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 transition-shadow" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2 ml-2" />
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 dark:text-gray-300 ml-2 mb-2 uppercase tracking-wide">Correo Electrónico</label>
                        <input id="email" class="block w-full px-6 py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark border-none text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 transition-shadow" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 ml-2" />
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-bold text-gray-700 dark:text-gray-300 ml-2 mb-2 uppercase tracking-wide">Rol</label>
                        <select id="role" name="role" class="block w-full px-6 py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark border-none text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 transition-shadow">
                            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Usuario Normal</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrador</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2 ml-2" />
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-700 dark:text-gray-300 ml-2 mb-2 uppercase tracking-wide">Contraseña</label>
                        <input id="password" class="block w-full px-6 py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark border-none text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 transition-shadow" type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 ml-2" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-bold text-gray-700 dark:text-gray-300 ml-2 mb-2 uppercase tracking-wide">Confirmar Contraseña</label>
                        <input id="password_confirmation" class="block w-full px-6 py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark border-none text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 transition-shadow" type="password" name="password_confirmation" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 ml-2" />
                    </div>

                    <div class="flex items-center justify-end mt-12 space-x-6">
                        <a class="text-sm font-bold text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100" href="{{ route('users.index') }}">
                            Cancelar
                        </a>

                        <button type="submit" class="px-8 py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-blue-600 dark:text-blue-400 font-extrabold text-lg hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                            Crear Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
