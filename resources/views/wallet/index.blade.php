<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Mis Cuentas Bancarias') }}
            </h2>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('wallet.create') }}" class="px-6 py-2 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-gray-700 dark:text-gray-300 font-bold hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                    + Nueva Cuenta
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-8 px-6 py-4 rounded-xl bg-green-100 dark:bg-green-900 shadow-neumorph-inner dark:shadow-neumorph-inner-dark text-green-800 dark:text-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($accounts as $account)
                    <div class="p-6 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100">{{ $account->name }}</h3>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full shadow-neumorph-inner dark:shadow-neumorph-inner-dark text-gray-600 dark:text-gray-400">
                                    {{ $account->bank }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-1"><strong>RUT:</strong> {{ $account->rut }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-1"><strong>Nº:</strong> {{ $account->number }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4"><strong>Tipo:</strong> {{ $account->type }}</p>
                        </div>
                        
                        <div class="flex space-x-4 mt-4">
                            <a href="{{ route('wallet.show', $account->slug) }}" target="_blank" class="flex-1 text-center px-4 py-2 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-blue-600 dark:text-blue-400 font-semibold hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                                Ver QR / Link
                            </a>
                            
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('wallet.edit', $account->slug) }}" class="px-4 py-2 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-gray-600 dark:text-gray-400 hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                                    Editar
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-12 text-center rounded-3xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark">
                        <p class="text-gray-500 dark:text-gray-400">No hay cuentas bancarias registradas aún.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
