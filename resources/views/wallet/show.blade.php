<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $bankAccount->name }} - Datos de Transferencia</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Alpine.js (Already included in Breeze app.js, but just in case we need script tags for custom logic) -->
    </head>
    <body class="font-sans antialiased min-h-screen bg-neu-bg dark:bg-neu-dark flex items-center justify-center p-4 selection:bg-blue-500 selection:text-white transition-colors duration-300">
        
        <div id="wallet-card" class="w-full max-w-md p-8 rounded-[2rem] bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark" x-data="wallet()">
            
            <div class="text-center mb-8">
                <div class="inline-block p-4 rounded-3xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark mb-4">
                    <!-- QR Code -->
                    <div class="bg-white p-2 rounded-xl">
                        @php
                            $qrCodeSvg = SimpleSoftwareIO\QrCode\Facades\QrCode::size(150)->margin(0)->generate(url()->current());
                        @endphp
                        <img src="data:image/svg+xml;base64,{{ base64_encode($qrCodeSvg) }}" alt="QR Code" class="w-[150px] h-[150px]">
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $bankAccount->name }}</h1>
                <p class="text-blue-600 dark:text-blue-400 font-semibold mt-1">{{ $bankAccount->bank }}</p>
            </div>

            <div class="space-y-5">
                <!-- RUT -->
                <div class="relative">
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 ml-2 mb-1 uppercase tracking-wider">RUT</label>
                    <div class="flex items-center">
                        <div class="flex-1 p-4 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark text-gray-800 dark:text-gray-200 font-medium">
                            {{ $bankAccount->rut }}
                        </div>
                        <button @click="copy('{{ $bankAccount->rut }}', 'rut')" :class="copied.rut ? 'text-green-500' : 'text-gray-500 dark:text-gray-400'" class="ml-4 p-4 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                            <svg x-show="!copied.rut" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            <svg x-show="copied.rut" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </button>
                    </div>
                </div>

                <!-- Número de Cuenta -->
                <div class="relative">
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 ml-2 mb-1 uppercase tracking-wider">Nº {{ $bankAccount->type }}</label>
                    <div class="flex items-center">
                        <div class="flex-1 p-4 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark text-gray-800 dark:text-gray-200 font-medium tracking-wide">
                            {{ $bankAccount->number }}
                        </div>
                        <button @click="copy('{{ $bankAccount->number }}', 'number')" :class="copied.number ? 'text-green-500' : 'text-gray-500 dark:text-gray-400'" class="ml-4 p-4 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                            <svg x-show="!copied.number" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            <svg x-show="copied.number" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </button>
                    </div>
                </div>

                <!-- Correo -->
                @if($bankAccount->email)
                <div class="relative">
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 ml-2 mb-1 uppercase tracking-wider">Correo</label>
                    <div class="flex items-center">
                        <div class="flex-1 p-4 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph-inner dark:shadow-neumorph-inner-dark text-gray-800 dark:text-gray-200 font-medium">
                            {{ $bankAccount->email }}
                        </div>
                        <button @click="copy('{{ $bankAccount->email }}', 'email')" :class="copied.email ? 'text-green-500' : 'text-gray-500 dark:text-gray-400'" class="ml-4 p-4 rounded-xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300">
                            <svg x-show="!copied.email" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            <svg x-show="copied.email" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </button>
                    </div>
                </div>
                @endif
            </div>

            <div class="mt-8 text-center space-y-4 print:hidden">
                <button @click="copyAll()" class="w-full py-4 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-blue-600 dark:text-blue-400 font-bold hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300 flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <span x-text="copiedAll ? '¡Datos Copiados!' : 'Copiar Todos los Datos'"></span>
                </button>

                <div class="grid grid-cols-2 gap-4">
                    <button onclick="window.print()" class="py-3 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-gray-700 dark:text-gray-300 font-bold hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Imprimir
                    </button>
                    <button @click="downloadImage()" class="py-3 rounded-2xl bg-neu-bg dark:bg-neu-dark shadow-neumorph dark:shadow-neumorph-dark text-gray-700 dark:text-gray-300 font-bold hover:shadow-neumorph-inner dark:hover:shadow-neumorph-inner-dark transition-all duration-300 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Descargar
                    </button>
                </div>
            </div>
            
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('wallet', () => ({
                    copied: {
                        rut: false,
                        number: false,
                        email: false
                    },
                    copiedAll: false,
                    
                    copy(text, field) {
                        navigator.clipboard.writeText(text).then(() => {
                            this.copied[field] = true;
                            setTimeout(() => { this.copied[field] = false; }, 2000);
                        });
                    },
                    
                    copyAll() {
                        const bank = '{{ $bankAccount->bank }}';
                        const type = '{{ $bankAccount->type }}';
                        const name = '{{ $bankAccount->name }}';
                        const rut = '{{ $bankAccount->rut }}';
                        const number = '{{ $bankAccount->number }}';
                        const email = '{{ $bankAccount->email }}';
                        
                        let textToCopy = `${name}\n${rut}\n${bank}\n${type}\n${number}`;
                        if(email) {
                            textToCopy += `\n${email}`;
                        }

                        navigator.clipboard.writeText(textToCopy).then(() => {
                            this.copiedAll = true;
                            setTimeout(() => { this.copiedAll = false; }, 2000);
                        });
                    },

                    downloadImage() {
                        const card = document.getElementById('wallet-card');
                        // Hide buttons temporarily
                        const buttons = card.querySelector('.print\\:hidden');
                        buttons.style.display = 'none';
                        
                        html2canvas(card, {
                            backgroundColor: document.documentElement.classList.contains('dark') ? '#1e1e1e' : '#e0e0e0',
                            scale: 2,
                            useCORS: true
                        }).then(canvas => {
                            buttons.style.display = 'block';
                            const link = document.createElement('a');
                            link.download = `QR-{{ Str::slug($bankAccount->name) }}.png`;
                            link.href = canvas.toDataURL('image/png');
                            link.click();
                        });
                    }
                }))
            })
        </script>
    </body>
</html>
