<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Cuenta Bancaria') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="p-8 rounded-3xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark">
                
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl shadow-neumorph-inner dark:shadow-neumorph-inner-dark text-red-600 dark:text-red-400">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('wallet.update', $bankAccount->slug) }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 ml-2">Nombre / Titular</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $bankAccount->name) }}" required
                            class="mt-1 block w-full rounded-xl border-transparent bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark focus:border-transparent focus:ring-0 text-gray-800 dark:text-gray-200 px-4 py-3">
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 ml-2">Alias (URL, ej: mi-negocio)</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $bankAccount->slug) }}" required
                            class="mt-1 block w-full rounded-xl border-transparent bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark focus:border-transparent focus:ring-0 text-gray-800 dark:text-gray-200 px-4 py-3">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="bank" class="block text-sm font-medium text-gray-700 dark:text-gray-300 ml-2">Banco</label>
                            <input type="text" name="bank" id="bank" value="{{ old('bank', $bankAccount->bank) }}" required
                                class="mt-1 block w-full rounded-xl border-transparent bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark focus:border-transparent focus:ring-0 text-gray-800 dark:text-gray-200 px-4 py-3">
                        </div>

                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 ml-2">Tipo de Cuenta</label>
                            <select name="type" id="type" required
                                class="mt-1 block w-full rounded-xl border-transparent bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark focus:border-transparent focus:ring-0 text-gray-800 dark:text-gray-200 px-4 py-3">
                                <option value="Cuenta Corriente" @selected(old('type', $bankAccount->type) == 'Cuenta Corriente')>Cuenta Corriente</option>
                                <option value="Cuenta Vista / RUT" @selected(old('type', $bankAccount->type) == 'Cuenta Vista / RUT')>Cuenta Vista / RUT</option>
                                <option value="Cuenta de Ahorro" @selected(old('type', $bankAccount->type) == 'Cuenta de Ahorro')>Cuenta de Ahorro</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 ml-2">Número de Cuenta</label>
                            <input type="text" name="number" id="number" value="{{ old('number', $bankAccount->number) }}" required
                                class="mt-1 block w-full rounded-xl border-transparent bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark focus:border-transparent focus:ring-0 text-gray-800 dark:text-gray-200 px-4 py-3">
                        </div>

                        <div>
                            <label for="rut" class="block text-sm font-medium text-gray-700 dark:text-gray-300 ml-2">RUT</label>
                            <input type="text" name="rut" id="rut" value="{{ old('rut', $bankAccount->rut) }}" required
                                class="mt-1 block w-full rounded-xl border-transparent bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark focus:border-transparent focus:ring-0 text-gray-800 dark:text-gray-200 px-4 py-3">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 ml-2">Correo de Confirmación (Opcional)</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $bankAccount->email) }}"
                            class="mt-1 block w-full rounded-xl border-transparent bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark focus:border-transparent focus:ring-0 text-gray-800 dark:text-gray-200 px-4 py-3">
                    </div>

                    <div class="flex justify-between items-center mt-8">
                        <div>
                            <!-- Placeholder for align -->
                        </div>
                        <div class="flex items-center">
                            <a href="{{ route('wallet.index') }}" class="mr-4 px-6 py-3 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-gray-600 dark:text-gray-400 font-bold hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                                Cancelar
                            </a>
                            <button type="submit" class="px-8 py-3 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-blue-600 dark:text-blue-400 font-bold hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                                Actualizar Cuenta
                            </button>
                        </div>
                    </div>
                </form>

                <form method="POST" action="{{ route('wallet.destroy', $bankAccount->slug) }}" class="mt-8 border-t border-gray-300 dark:border-gray-700 pt-8" onsubmit="return confirm('¿Estás seguro de eliminar esta cuenta?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-8 py-3 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-red-500 font-bold hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                        Eliminar Cuenta Definitivamente
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
