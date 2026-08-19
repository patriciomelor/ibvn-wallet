<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center">
            <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-100 leading-tight mb-4 sm:mb-0">
                {{ __('Mis Cuentas Bancarias') }}
            </h2>
            @if(auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('wallet.create') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-blue-600 dark:text-blue-400 font-extrabold text-lg hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Añadir Cuenta
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-8 px-6 py-4 rounded-2xl bg-green-500/10 border-l-4 border-green-500 shadow-neumorph dark:shadow-neumorph-dark text-green-700 dark:text-green-300 font-semibold animate-pulse">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($accounts as $account)
                    <div class="p-8 rounded-[2rem] bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark flex flex-col justify-between transform transition duration-300 hover:scale-[1.02]">
                        <div>
                            <div class="flex justify-between items-start mb-6">
                                <div class="w-12 h-12 rounded-full shadow-neumorph-inner dark:shadow-neumorph-inner-dark flex items-center justify-center text-blue-500 dark:text-blue-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                </div>
                                <span class="px-4 py-1.5 text-xs font-bold uppercase tracking-wider rounded-full shadow-neumorph-inner dark:shadow-neumorph-inner-dark text-gray-500 dark:text-gray-400">
                                    {{ $account->bank }}
                                </span>
                            </div>
                            
                            <h3 class="text-2xl font-black text-gray-800 dark:text-gray-100 mb-1">{{ $account->name }}</h3>
                            <p class="text-gray-500 dark:text-gray-400 font-medium mb-6">{{ $account->type }}</p>

                            <div class="space-y-3 mb-8">
                                <div class="flex justify-between items-center px-4 py-3 rounded-xl shadow-neumorph-inner dark:shadow-neumorph-inner-dark">
                                    <span class="text-xs text-gray-500 dark:text-gray-400 uppercase font-bold">RUT</span>
                                    <span class="font-mono text-gray-800 dark:text-gray-200">{{ $account->rut }}</span>
                                </div>
                                <div class="flex justify-between items-center px-4 py-3 rounded-xl shadow-neumorph-inner dark:shadow-neumorph-inner-dark">
                                    <span class="text-xs text-gray-500 dark:text-gray-400 uppercase font-bold">Cuenta</span>
                                    <span class="font-mono text-gray-800 dark:text-gray-200">{{ $account->number }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Compartir Shortcut -->
                            <button onclick="shareLink('{{ url('/Wallet/' . $account->slug) }}')" class="flex items-center justify-center px-4 py-3 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-blue-600 dark:text-blue-400 font-bold hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                                Compartir
                            </button>
                            
                            <!-- Ver QR -->
                            <a href="{{ route('wallet.show', $account->slug) }}" target="_blank" class="flex items-center justify-center px-4 py-3 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-gray-700 dark:text-gray-300 font-bold hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                QR
                            </a>
                            
                            @if(auth()->check() && auth()->user()->isAdmin())
                                <a href="{{ route('wallet.edit', $account->slug) }}" class="col-span-2 mt-2 flex items-center justify-center px-4 py-3 rounded-xl shadow-neumorph-inner dark:shadow-neumorph-inner-dark text-gray-500 hover:text-gray-800 dark:hover:text-gray-200 font-semibold transition-all duration-300">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    Editar Cuenta
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 flex flex-col items-center justify-center text-center rounded-[3rem] bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark border-4 border-dashed border-gray-300 dark:border-gray-700">
                        <div class="w-24 h-24 mb-6 text-gray-400 dark:text-gray-600">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-700 dark:text-gray-300 mb-2">Sin Cuentas Registradas</h3>
                        <p class="text-gray-500 dark:text-gray-500 max-w-md">Comienza agregando las cuentas bancarias de la iglesia para generar los códigos QR de transferencia.</p>
                        @if(auth()->check() && auth()->user()->isAdmin())
                            <a href="{{ route('wallet.create') }}" class="mt-8 px-8 py-3 rounded-full bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-blue-600 dark:text-blue-400 font-bold hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                                Añadir tu primera cuenta
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Notification Toast (Hidden by default) -->
    <div id="toast" class="fixed bottom-10 left-1/2 transform -translate-x-1/2 px-6 py-3 rounded-full bg-blue-500 text-white font-bold shadow-lg opacity-0 transition-opacity duration-300 pointer-events-none z-50">
        ¡Enlace copiado al portapapeles!
    </div>

    <script>
        function shareLink(url) {
            if (navigator.share) {
                navigator.share({
                    title: 'Transferir a Iglesia Vida Nueva',
                    text: 'Haz tu transferencia de diezmos y ofrendas aquí:',
                    url: url
                }).catch(console.error);
            } else {
                navigator.clipboard.writeText(url).then(() => {
                    const toast = document.getElementById('toast');
                    toast.classList.remove('opacity-0');
                    setTimeout(() => {
                        toast.classList.add('opacity-0');
                    }, 3000);
                });
            }
        }
    </script>
</x-app-layout>
