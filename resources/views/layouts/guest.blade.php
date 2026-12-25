<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <main class="min-h-screen grid lg:grid-cols-2 bg-[#f7f7fb]">
            <section class="hidden lg:flex flex-col justify-between bg-indigo-700 px-12 py-10 text-white xl:px-20">
                <a href="/" class="inline-flex items-center gap-3 w-fit">
                    <img src="{{asset('profile/Logo_Kementrian_Imigrasi_dan_Pemasyarakatan_(2024).png')}}" width="50px" alt="">
                    <span class="text-lg font-bold tracking-wide">SIPATEN</span>
                </a>

                <div class="max-w-lg py-16">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-indigo-200">Panel Administrasi</p>
                    <h1 class="mt-4 text-4xl font-bold leading-tight xl:text-5xl">Kelola kehadiran dengan lebih teratur.</h1>
                    <p class="mt-5 max-w-md text-base leading-7 text-indigo-100">Akses khusus admin untuk mengelola data pegawai dan rekap kehadiran apel.</p>
                </div>

                <p class="text-sm text-indigo-200"></p>
            </section>

            <section class="flex min-h-screen flex-col px-5 py-6 sm:px-10 lg:px-12">
                <a href="/" class="inline-flex items-center gap-2 text-sm font-bold text-indigo-700 lg:hidden">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-700 text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 4h8a2 2 0 0 1 2 2v14H6V6a2 2 0 0 1 2-2Zm2 0V2h4v2m-4 6h4m-4 4h4m-4 4h2" />
                        </svg>
                    </span>
                    Rekap Apel
                </a>

                <div class="flex flex-1 items-center justify-center py-10 lg:py-0">
                    <div class="w-full max-w-md rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-9">
                        {{ $slot }}
                    </div>
                </div>

                <p class="text-center text-xs text-gray-400">Akses ini hanya untuk administrator.</p>
            </section>
        </main>
    </body>
</html>
