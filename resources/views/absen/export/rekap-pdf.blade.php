{{-- Ekspor PDF rekap apel: hanya judul dan tabel, layout portrait A4, tabel memenuhi lebar kertas --}}
@php
    // Lebar kolom dalam persen. Kolom hari dibatasi agar rentang 7 hari tetap muat, sisanya untuk kolom nama
    $lebarNo   = 4;
    $lebarNip  = 18;
    $lebarKet  = 5;
    $lebarHari = min(12, 45 / max(count($hari), 1));
    $lebarNama = 100 - $lebarNo - $lebarNip - $lebarKet - $lebarHari * count($hari);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Apel {{ $periode }}</title>
    <style>
        /* Margin kertas 15mm di setiap sisi */
        @page { margin: 15mm; }
        body { margin: 0; font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #000; }

        .judul-tabel { text-align: center; font-weight: bold; font-size: 11px; line-height: 1.5; margin-bottom: 4px; }

        /* Tabel mengisi lebar penuh dengan lebar kolom tetap, sehingga tidak melewati margin */
        table.rekap { width: 100%; table-layout: fixed; border-collapse: collapse; }
        table.rekap.perhitungan { margin-top: 14px; }
        table.rekap th, table.rekap td {
            border: 1px solid #000;
            padding: 3px 2px;
            text-align: center;
            font-size: 9px;
            vertical-align: middle;
        }
        table.rekap tr { page-break-inside: avoid; }
        table.rekap th { font-weight: bold; }
        table.rekap th.hari { background: #e5e7eb; font-size: 7.5px; }
        table.rekap th.sesi { background: #facc15; font-size: 8.5px; }
        table.rekap td.nomor { font-weight: bold; }
        table.rekap td.nip { font-weight: bold; font-size: 8.5px; white-space: nowrap; }
        table.rekap td.nama { text-align: left; padding-left: 4px; font-weight: bold; }
        table.rekap td.label { text-align: left; font-weight: bold; padding-left: 4px; }

        table.tabel-keterangan { margin-top: 8px; page-break-inside: avoid; }
        table.tabel-keterangan th { text-align: left; }
        table.tabel-keterangan td { padding-right: 12px; white-space: nowrap; }
    </style>
</head>
<body>

    <div class="judul-tabel">
        {{ $judul_tabel }}<br>
        BULAN {{ $bulan }} TAHUN {{ $tahun }}
    </div>

    <table class="rekap">
        <thead>
            <tr>
                <th rowspan="2" style="width: {{ $lebarNo }}%">NO</th>
                <th rowspan="2" style="width: {{ $lebarNip }}%">NIP</th>
                <th rowspan="2" style="width: {{ $lebarNama }}%">NAMA</th>
                @foreach($hari as $h)
                    <th class="hari" colspan="2" style="width: {{ $lebarHari }}%">{{ $h['label'] }}</th>
                @endforeach
                <th rowspan="2" style="width: {{ $lebarKet }}%">KET</th>
            </tr>
            <tr>
                @foreach($kolom as $k)
                    <th class="sesi" style="width: {{ $lebarHari / 2 }}%">{{ $k['sesi'] }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @forelse($baris as $b)
                <tr>
                    <td class="nomor">{{ $b['no'] }}</td>
                    <td class="nip">{{ $b['nip'] }}</td>
                    <td class="nama">{{ $b['nama'] }}</td>
                    @foreach($kolom as $k)
                        <td>{{ $b['sel'][$k['key']] ?? '' }}</td>
                    @endforeach
                    <td></td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($kolom) + 4 }}">Belum ada data pegawai.</td>
                </tr>
            @endforelse
            @foreach(['JUMLAH PEGAWAI' => 'JUMLAH PEGAWAI STAF', 'HADIR' => 'HADIR', 'TIDAK HADIR' => 'TIDAK HADIR'] as $key => $label)
                <tr>
                    <td class="label" colspan="3">{{ $label }}</td>
                    @foreach($kolom as $k)
                        <td><strong>{{ $ringkasan[$key][$k['key']] ?? '' }}</strong></td>
                    @endforeach
                    <td></td>
                </tr>
            @endforeach
        </tbody>

    </table>

    <table class="tabel-keterangan">
        <tr>
            <th colspan="{{ count($legenda_status) }}">Keterangan</th>
        </tr>
        <tr>
            @foreach($legenda_status as $simbol => $status)
                <td><strong>{{ $simbol }}</strong> : {{ $status }}</td>
            @endforeach
        </tr>
    </table>


    
</body>
</html>
