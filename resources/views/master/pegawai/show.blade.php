@extends('layouts.app')

@section('title', 'Kehadiran Pegawai - Rekap Apel')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/3.1.6/css/dataTables.dataTables.css">

@php
    $daftarStatus = \App\Models\Rekap::STATUS;
    $warnaStatus = ['#16a34a', '#dc2626', '#2563eb', '#f59e0b', '#7c3aed', '#6b7280', '#ea580c'];
    $pagiCounts = array_map(fn ($status) => $pegawai->detailRekap->filter(fn ($detail) => $detail->rekap?->jenis_apel === 'Apel Pagi' && $detail->status === $status)->count(), $daftarStatus);
    $siangCounts = array_map(fn ($status) => $pegawai->detailRekap->filter(fn ($detail) => $detail->rekap?->jenis_apel === 'Apel Siang' && $detail->status === $status)->count(), $daftarStatus);
    $pagiTotal = array_sum($pagiCounts);
    $siangTotal = array_sum($siangCounts);
    $ringkasanApel = [
        ['judul' => 'Apel Pagi', 'id' => 'chart-apel-pagi', 'counts' => $pagiCounts, 'total' => $pagiTotal],
        ['judul' => 'Apel Siang', 'id' => 'chart-apel-siang', 'counts' => $siangCounts, 'total' => $siangTotal],
    ];
    $kehadiranPerTanggal = $pegawai->detailRekap
        ->filter(fn ($detail) => $detail->rekap)
        ->groupBy(fn ($detail) => \Carbon\Carbon::parse($detail->rekap->tanggal)->toDateString())
        ->sortKeysDesc();
@endphp

<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl font-bold text-gray-800 tracking-tight">Kehadiran Pegawai</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $pegawai->nama }} - {{ $pegawai->jabatan }}</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('pegawai.index') }}" class="px-4 py-2.5 bg-white border border-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">Kembali</a>
        <a href="{{ route('absen.index', ['pegawai_id' => $pegawai->id]) }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Lihat di Data Absen</a>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-5 mb-6">
    @foreach ($ringkasanApel as $ringkasan)
        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6">
            <h2 class="text-base font-bold text-gray-800 mb-4">{{ $ringkasan['judul'] }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center">
                <div class="max-w-xs w-full mx-auto">
                    @if ($ringkasan['total'])
                        <canvas id="{{ $ringkasan['id'] }}" aria-label="Persentase status {{ $ringkasan['judul'] }}" role="img"></canvas>
                    @else
                        <div class="h-48 flex items-center justify-center text-sm text-gray-400">Belum ada data kehadiran.</div>
                    @endif
                </div>
                <ul class="space-y-2">
                    @foreach ($daftarStatus as $index => $status)
                        @php
                            $jumlahStatus = $ringkasan['counts'][$index];
                            $persenStatus = $ringkasan['total'] ? round($jumlahStatus / $ringkasan['total'] * 100, 1) : 0;
                        @endphp
                        <li class="flex items-center justify-between gap-3 text-sm">
                            <span class="flex items-center gap-2 text-gray-600">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $warnaStatus[$index] }}"></span>
                                {{ $status }}
                            </span>
                            <span class="font-semibold text-gray-800">{{ $persenStatus }}%</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endforeach
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden p-4 sm:p-6">
    <div class="overflow-x-auto">
        <table id="kehadiran-table" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/70 border-b border-gray-100 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    <th class="py-3.5 px-6 text-center">No</th>
                    <th class="py-3.5 px-6">Hari</th>
                    <th class="py-3.5 px-6">Tanggal</th>
                    <th class="py-3.5 px-6">Apel Pagi</th>
                    <th class="py-3.5 px-6">Apel Siang</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
                @foreach ($kehadiranPerTanggal as $tanggal => $details)
                    @php
                        $apelPagi = $details->first(fn ($detail) => $detail->rekap->jenis_apel === 'Apel Pagi');
                        $apelSiang = $details->first(fn ($detail) => $detail->rekap->jenis_apel === 'Apel Siang');
                        $hariTampil = \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('l');
                        $tanggalTampil = \Carbon\Carbon::parse($tanggal)->format('d/m/Y');
                    @endphp
                    <tr class="hover:bg-indigo-50/30 transition-colors">
                        <td class="py-4 px-6 text-center font-medium text-gray-400">{{ $loop->iteration }}</td>
                        <td class="py-4 px-6 whitespace-nowrap">{{ $hariTampil }}</td>
                        <td data-order="{{ $tanggal }}" class="py-4 px-6 font-medium text-gray-900 whitespace-nowrap">{{ $tanggalTampil }}</td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 text-xs font-medium rounded-md border border-indigo-100">{{ $apelPagi->status ?? 'Belum ada data' }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 text-xs font-medium rounded-md border border-indigo-100">{{ $apelSiang->status ?? 'Belum ada data' }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/3.1.6/js/dataTables.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const ringkasanApel = @json($ringkasanApel);
    const labelsStatus = @json($daftarStatus);
    const warnaStatus = @json($warnaStatus);

    ringkasanApel.forEach((ringkasan) => {
        const canvas = document.getElementById(ringkasan.id);
        if (!canvas) return;

        new Chart(canvas, {
            type: 'pie',
            data: {
                labels: labelsStatus,
                datasets: [{ data: ringkasan.counts, backgroundColor: warnaStatus }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (context) => {
                                const percentage = (context.raw / ringkasan.total * 100).toFixed(1);
                                return `${context.label}: ${percentage}% (${context.raw})`;
                            }
                        }
                    }
                }
            }
        });
    });

    new DataTable('#kehadiran-table', {
        order: [[2, 'desc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ tanggal',
            infoEmpty: 'Tidak ada data',
            emptyTable: 'Belum ada catatan kehadiran untuk pegawai ini',
            zeroRecords: 'Data kehadiran tidak ditemukan',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
    });

</script>
@endpush
