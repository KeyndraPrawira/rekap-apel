<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rekap apel - Admin Lapas</title>

    <link rel="icon" type="image/png" href="{{ asset('profile/icon-sipaten.png') }}">
    <link rel="preload" as="image" href="{{ asset('profile/logo-sipaten.png') }}" fetchpriority="high">

    <!-- Tailwind CSS CDN -->
    <script>
        // Diterapkan setelah CDN selesai dimuat, karena CDN menimpa window.tailwind
        window.tailwindConfig = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f4f5fa',
                            100: '#e9ebf5',
                            500: '#5156be',
                            600: '#484cb0',
                            700: '#3c3f93',
                        },
                        sidebar: '#fafbfe',
                        bodybg: '#f8f8fb'
                    }
                }
            }
        };
    </script>
    <script defer src="https://cdn.tailwindcss.com" onload="tailwind.config = window.tailwindConfig"></script>

    <!-- Alpine.js (Standar Laravel Breeze untuk Interaktivitas UI) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- FontAwesome CDN untuk Icon -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    </noscript>

    <!-- SweetAlert2 -->
   <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script defer src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>


    <style>
        /* Smooth transitions untuk collapse sidebar */
        .transition-width {
            transition: width 0.3s ease-in-out, margin-left 0.3s ease-in-out;
        }
        /* Custom scrollbar untuk sidebar */
        ::-webkit-scrollbar {
            width: 5px;
        }
        ::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }

         [x-cloak] { display: none !important; }

        table.dataTable thead th {
            text-align: center !important;
        }

        table.dataTable tbody td {
            text-align: left !important;
        }
    </style>
</head>
<body class="bg-bodybg font-sans text-gray-700 antialiased flex min-h-screen" x-data="{ sidebarOpen: true, mobileSidebarOpen: false }" :class="{ 'overflow-hidden': mobileSidebarOpen }">
    @include('layouts.loading')

    <!-- ========================================== -->
    <!-- OVERLAY UNTUK TAMPILAN MOBILE             -->
    <!-- ========================================== -->
    <div 
        x-show="mobileSidebarOpen" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="mobileSidebarOpen = false"
        class="fixed inset-0 z-40 bg-gray-900/50 backdrop-blur-sm lg:hidden"
        style="display: none;">
    </div>

    <!-- ========================================== -->
    <!-- SIDEBAR UTAMA                             -->
    <!-- ========================================== -->
    <!-- 
      - Pada Layar Desktop (lg): Width 64px (w-20) jika ditutup (sidebarOpen = false), 256px (w-64) jika dibuka (sidebarOpen = true).
      - Pada Layar Mobile: Fixed width 64 (w-64) saat drawer mobile di-toggle (mobileSidebarOpen = true).
    -->
   @include('layouts.sidebar')

    <!-- ========================================== -->
    <!-- MAIN CONTENT AREA                          -->
    <!-- ========================================== -->
    <div 
        class="flex-1 flex flex-col min-w-0 transition-width duration-300"
        :class="{
            'lg:ml-64': sidebarOpen,
            'lg:ml-20': !sidebarOpen
        }"
    >
    
        
        <!-- // NAVBAR TOP BAR -->
        @include('layouts.navigation')

        <!-- // MAIN CONTENT CONTAINER (Halaman Isi Utama) -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @include('sweetalert2::index')
            
            @yield('content')

            @stack('scripts')
            

        </main>
    </div>

   

    <script>
        const initDataTables = () => {
            document.querySelectorAll('.data-table:not([data-dt-initialized])').forEach((table) => {
                new DataTable(table, {
                    pageLength: 10,
                    language: {
                        search: 'Cari:',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                        infoEmpty: 'Tidak ada data',
                        zeroRecords: 'Data tidak ditemukan',
                        emptyTable: 'Belum ada data',
                        paginate: { previous: 'Sebelumnya', next: 'Berikutnya' },
                    },
                });
                table.dataset.dtInitialized = 'true';
            });
        };
        document.addEventListener('DOMContentLoaded', initDataTables);
        document.addEventListener('turbo:load', initDataTables);
    </script>
</body>
</html>
