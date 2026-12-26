<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" type="image/png" href="{{ asset('profile/icon-sipaten.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <main class="min-h-screen grid lg:grid-cols-2 bg-[#f7f7fb]">
            <section class="hidden lg:flex flex-col justify-between bg-indigo-700 px-12 py-10 text-white xl:px-20">
                <a href="/" class="inline-flex w-fit items-center rounded-xl bg-white px-4 py-3">
                    <img src="{{ asset('profile/logo-sipaten.png') }}" class="h-14 w-auto" alt="SIPATEN">
                </a>

                <div class="max-w-lg py-16">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-indigo-200">Panel Administrasi</p>
                    <h1 class="mt-4 text-4xl font-bold leading-tight xl:text-5xl">Kelola kehadiran dengan lebih teratur.</h1>
                    <p class="mt-5 max-w-md text-base leading-7 text-indigo-100">Akses khusus admin untuk mengelola data pegawai dan rekap kehadiran apel.</p>
                </div>

                <p class="text-sm text-indigo-200"></p>
            </section>

            <section class="flex min-h-screen flex-col px-5 py-6 sm:px-10 lg:px-12">
                <a href="/" class="inline-flex w-fit items-center lg:hidden">
                    <img src="{{ asset('profile/logo-sipaten.png') }}" class="h-12 w-auto" alt="SIPATEN">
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
