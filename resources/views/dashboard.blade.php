@extends('layouts.app')

@section('content')

    <div class="bg-indigo-500 rounded-xl p-6 shadow-sm mb-6 text-white">
        <h1 class="text-2xl font-bold mt-1">Selamat datang, {{ auth()->user()->name }}</h1>
        <p class="text-sm text-brand-100 mt-2">Kelola dan pantau rekap kehadiran apel dari dashboard ini.</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm mb-6">
        <p class="text-sm font-medium text-gray-500">Jumlah Pegawai</p>
        <h2 class="text-2xl font-bold text-brand-700 mt-2">{{ $jumlahPegawai }} orang</h2>
    </div>

    {{-- Form filter periode tanggal; kosong berarti seluruh data --}}
    <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm mb-6 ">
    <div class="text-black-300 font-bold mb-3">
        Filter Rentang Data
    </div>

    <form method="GET" action="{{ url()->current() }}" class="flex flex-wrap items-end gap-4">
        <div>
            <label for="mulai" class="block text-sm font-medium text-gray-600 mb-1">Dari Tanggal</label>
            <input type="date" id="mulai" name="mulai" value="{{ $mulai }}"
                class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>
        <div>
            <label for="selesai" class="block text-sm font-medium text-gray-600 mb-1">Sampai Tanggal</label>
            <input type="date" id="selesai" name="selesai" value="{{ $selesai }}"
                class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>
        <button type="submit"
            class="bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">
            Terapkan
        </button>
        <a href="{{ url()->current() }}"
            class="border border-gray-200 hover:bg-gray-50 text-gray-600 text-sm font-semibold px-4 py-2 rounded-lg">
            Reset
        </a>
    </form>
</div>

    {{-- Ringkasan status kehadiran periode --}}
    <div class="mb-6">
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500 mb-3">Persentase Status Kehadiran</p>
            <div class="grid grid-cols-2 gap-3">
                <div class="min-w-0">
                    <h2 class="text-sm font-bold text-gray-800 text-center mb-2">Apel Pagi</h2>
                    @if (array_sum($dataStatusPagi) > 0)
                        <div class="relative h-32"><canvas id="statusPagiChart" aria-label="Persentase status Apel Pagi"></canvas></div>
                    @else
                        <p class="h-32 flex items-center justify-center text-xs text-gray-400">Tidak ada data</p>
                    @endif
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm font-bold text-gray-800 text-center mb-2">Apel Siang</h2>
                    @if (array_sum($dataStatusSiang) > 0)
                        <div class="relative h-32"><canvas id="statusSiangChart" aria-label="Persentase status Apel Siang"></canvas></div>
                    @else
                        <p class="h-32 flex items-center justify-center text-xs text-gray-400">Tidak ada data</p>
                    @endif
                </div>
            </div>
            <div class="border-t border-gray-100 mt-4 pt-3">
                <p class="text-xs font-semibold text-gray-500 mb-2">Keterangan status</p>
                <div class="flex flex-wrap gap-x-3 gap-y-2">
                    @php
                        $warnaStatus = ['#16a34a', '#dc2626', '#2563eb', '#f59e0b', '#7c3aed', '#6b7280', '#ea580c'];
                    @endphp
                    @foreach ($statusLabels as $index => $status)
                        <span class="inline-flex items-center gap-1.5 text-xs text-gray-600">
                            <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $warnaStatus[$index] }}"></span>
                            {{ $status }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik tren kehadiran harian --}}
    <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm mb-6">
        <h3 class="text-base font-bold text-gray-800 mb-4">Tren Kehadiran (%) per Tanggal</h3>
        @if (count($labels) > 0)
            <canvas id="trenChart" height="100"></canvas>
        @else
            <p class="py-10 text-center text-gray-400">Tidak ada data apel pada periode ini.</p>
        @endif
    </div>

    @if (count($labels) > 0 || array_sum($dataStatusPagi) + array_sum($dataStatusSiang) > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            const labelsStatus = @json($statusLabels);
            const warnaStatus = @json($warnaStatus);

            [
                ['statusPagiChart', @json($dataStatusPagi)],
                ['statusSiangChart', @json($dataStatusSiang)],
            ].forEach(([id, data]) => {
                const total = data.reduce((sum, value) => sum + value, 0);
                if (!total) return;

                new Chart(document.getElementById(id), {
                    type: 'pie',
                    data: {
                        labels: labelsStatus,
                        datasets: [{ data, backgroundColor: warnaStatus }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: context => `${context.label}: ${(context.raw / total * 100).toFixed(1)}% (${context.raw})`,
                                },
                            },
                        },
                    },
                });
            });

            // Grafik garis tren kehadiran apel pagi dan siang
            @if (count($labels) > 0)
                new Chart(document.getElementById('trenChart'), {
                    type: 'line',
                    data: {
                        labels: @json($labels),
                        datasets: [
                            {
                                label: 'Apel Pagi',
                                data: @json($dataPagi),
                                borderColor: '#10b981',
                                tension: 0.3,
                                spanGaps: true,
                            },
                            {
                                label: 'Apel Siang',
                                data: @json($dataSiang),
                                borderColor: '#6366f1',
                                tension: 0.3,
                                spanGaps: true,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { min: 0, max: 100, ticks: { callback: v => v + '%' } },
                        },
                    },
                });
            @endif
        </script>
    @endif

@endsection
