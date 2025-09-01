<?php
?>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Set default theme to dark before CSS loads -->
        <script>
            (function () {
                try {
                    const stored = localStorage.getItem('theme');
                    if (!stored) {
                        localStorage.setItem('theme', 'dark');
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.toggle('dark', stored === 'dark');
                    }
                } catch (e) {}
            })();
        </script>


        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body x-data="{ dark: localStorage.getItem('theme') === 'dark' }" x-init="$watch('dark', val => { document.documentElement.classList.toggle('dark', val); localStorage.setItem('theme', val ? 'dark' : 'light') })" x-bind:class="{ 'dark': dark }" class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            {{-- toast global (top-center, overlaying header) --}}
            <div
                x-data="{
                    showToast:false,
                    toastMessage:'',
                    toastTimer:null,
                    showToastMessage(msg){
                        this.toastMessage = msg;
                        this.showToast = true;
                        if(this.toastTimer) clearTimeout(this.toastTimer);
                        // tampil 1s (+transisi), ubah 1000 jika ingin tepat 1 detik
                        this.toastTimer = setTimeout(()=>{ this.showToast = false }, 1200);
                    }
                }"
                x-init="@if(session('success')) showToastMessage(@js(session('success'))) @endif"
            >
                <div class="fixed top-0 left-1/2 z-50 transform -translate-x-1/2 pointer-events-none">
                    <div
                        x-show="showToast"
                        x-cloak
                        x-transition:enter="transition transform ease-out duration-300"
                        x-transition:enter-start="-translate-y-full opacity-0"
                        x-transition:enter-end="translate-y-0 opacity-80"
                        x-transition:leave="transition transform ease-in duration-300"
                        x-transition:leave-start="translate-y-0 opacity-80"
                        x-transition:leave-end="-translate-y-full opacity-0"
                        class="pointer-events-auto mt-2 bg-primary text-white rounded-md shadow-lg px-4 py-2 max-w-xl w-full"
                    >
                        <div class="text-sm font-medium" x-text="toastMessage"></div>
                    </div>
                </div>
            </div>

             @include('layouts.navigation')
 
             <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    </body>
</html>
