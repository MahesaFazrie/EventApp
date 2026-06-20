<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EventApp') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-['Inter'] text-slate-800 antialiased bg-slate-50">
        
        <!-- Navbar khusus Guest -->
        <nav class="bg-[#0f172a] text-white border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <a href="/" class="flex items-center gap-2">
                        <div class="bg-indigo-600 p-1.5 rounded-lg">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="text-xl font-bold tracking-tight">EventApp</span>
                    </a>
                    
                    <!-- Center: Home -->
                    <div class="hidden sm:flex absolute left-1/2 transform -translate-x-1/2">
                        <a href="/" class="text-slate-300 hover:text-white font-medium text-sm transition">Home</a>
                    </div>
                    
                    <!-- Right Actions -->
                    <div class="flex items-center gap-3 text-sm">
                        @if(request()->routeIs('register'))
                            <span class="text-slate-400 hidden sm:inline">Sudah punya akun?</span>
                            <a href="{{ route('login') }}" class="text-white border border-slate-600 hover:bg-slate-800 px-4 py-1.5 rounded-md transition font-medium">Masuk</a>
                        @else
                            <span class="text-slate-400 hidden sm:inline">Belum punya akun?</span>
                            <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-1.5 rounded-md transition shadow-md shadow-indigo-600/20 font-medium">Daftar</a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <div class="min-h-[calc(100vh-4rem)] flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="w-full sm:max-w-md bg-white shadow-xl shadow-slate-200/50 rounded-2xl p-8 border border-slate-100">
                <!-- Logo inside card -->
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-[#0f172a] p-2 rounded-xl">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-lg font-bold text-slate-900 tracking-tight">EventApp</span>
                </div>
                
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
