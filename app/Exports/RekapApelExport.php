<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

/**
 * Ekspor rekap apel ke Excel dengan susunan yang sama seperti template PDF.
 */
class RekapApelExport implements FromArray, WithTitle, WithEvents
{
    private const KOLOM_TETAP_KIRI = 3;
    private const BARIS_HEADER_1 = 4;
    private const BARIS_HEADER_2 = 5;

    private array $data;
    private int $barisAkhirTabel = self::BARIS_HEADER_2;
    private int $barisAwalRingkasan;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function title(): string
    {
        return 'Rekap Apel';
    }

    public function array(): array
    {
        $kolom = $this->data['kolom'];
        $rows = [
            [$this->data['judul_tabel']],
            ['BULAN ' . $this->data['bulan'] . ' TAHUN ' . $this->data['tahun']],
            [''],
        ];

        $header1 = ['NO', 'NIP', 'NAMA'];
        foreach ($this->data['hari'] as $hari) {
            $header1[] = $hari['label'];
            $header1[] = '';
            
        }

        $header1[] ='KET';
        $rows[] = $header1;
        

        $header2 = ['', '', ''];
        foreach ($kolom as $k) {
            $header2[] = $k['sesi'];
        }
        $header2[] = '';
        $rows[] = $header2;

        foreach ($this->data['baris'] as $index => $b) {
            $baris = [$index + 1, $b['nip'], $b['nama']];
            foreach ($kolom as $k) {
                $baris[] = $b['sel'][$k['key']] ?? '';
            }
            $baris[] = '';
            $rows[] = $baris;
        }

        if (empty($this->data['baris'])) {
            $rows[] = array_merge(['Belum ada data pegawai.'], array_fill(0, count($kolom) + 3, ''));
        }

        $this->barisAwalRingkasan = count($rows) + 1;
        foreach ([
            'JUMLAH PEGAWAI' => 'JUMLAH PEGAWAI STAF',
            'HADIR' => 'HADIR',
            'TIDAK HADIR' => 'TIDAK HADIR',
        ] as $key => $label) {
            $baris = [$label, '', ''];
            foreach ($kolom as $k) {
                $baris[] = $this->data['ringkasan'][$key][$k['key']] ?? '';
            }
            $baris[] = '';
            $rows[] = $baris;
        }
        $this->barisAkhirTabel = count($rows);

        $rows[] = [''];
        $rows[] = ['Keterangan'];
       $rows[] = [implode('    ', array_map(
            fn ($kode, $arti) => $kode . ' : ' . $arti,
            array_keys($this->data['legenda_status']),
            array_values($this->data['legenda_status'])
        ))];

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $kolomAkhir = $this->kolomKet();
                $jumlahHari = count($this->data['hari']);

                $sheet->mergeCells("A1:{$kolomAkhir}1");
                $sheet->mergeCells("A2:{$kolomAkhir}2");
                $sheet->getStyle("A1:{$kolomAkhir}2")->getFont()->setBold(true);
                $sheet->getStyle("A1:{$kolomAkhir}2")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells('A4:A5');
                $sheet->mergeCells('B4:B5');
                $sheet->mergeCells('C4:C5');
                $sheet->mergeCells($kolomAkhir . '4:' . $kolomAkhir . '5');

                for ($d = 0; $d < $jumlahHari; $d++) {
                    $mulai = Coordinate::stringFromColumnIndex(self::KOLOM_TETAP_KIRI + 1 + $d * 2);
                    $selesai = Coordinate::stringFromColumnIndex(self::KOLOM_TETAP_KIRI + 2 + $d * 2);
                    $sheet->mergeCells($mulai . '4:' . $selesai . '4');
                }

                $sheet->getStyle("A4:{$kolomAkhir}5")->getFont()->setBold(true);
                $sheet->getStyle("A4:{$kolomAkhir}5")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                for ($d = 0; $d < $jumlahHari; $d++) {
                    $mulai = Coordinate::stringFromColumnIndex(self::KOLOM_TETAP_KIRI + 1 + $d * 2);
                    $selesai = Coordinate::stringFromColumnIndex(self::KOLOM_TETAP_KIRI + 2 + $d * 2);
                    $sheet->getStyle("{$mulai}4:{$selesai}4")->getFill()->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FFE5E7EB');
                }
                $sheet->getStyle('C5:' . Coordinate::stringFromColumnIndex(self::KOLOM_TETAP_KIRI + count($this->data['kolom'])) . '5')
                    ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFACC15');

                $sheet->getStyle("A4:{$kolomAkhir}{$this->barisAkhirTabel}")
                    ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                for ($baris = $this->barisAwalRingkasan; $baris <= $this->barisAkhirTabel; $baris++) {
                    $sheet->mergeCells("A{$baris}:C{$baris}");
                    $sheet->getStyle("A{$baris}:{$kolomAkhir}{$baris}")->getFont()->setBold(true);
                }
                $sheet->getStyle("A6:A{$this->barisAkhirTabel}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A6:A{$this->barisAkhirTabel}")->getFont()->setBold(true);
                $sheet->getStyle("B6:B{$this->barisAkhirTabel}")->getFont()->setBold(true);
                $sheet->getStyle("C6:C{$this->barisAkhirTabel}")->getFont()->setBold(true);
                $sheet->getStyle("C6:C{$this->barisAkhirTabel}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('D6:' . $kolomAkhir . $this->barisAkhirTabel)->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                for ($i = 1; $i <= Coordinate::columnIndexFromString($kolomAkhir); $i++) {
                    $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
                }

                $barisKeterangan = $this->barisAkhirTabel + 2;
                $barisLegenda = $barisKeterangan + 1;
                $sheet->mergeCells("A{$barisKeterangan}:{$kolomAkhir}{$barisKeterangan}");
                $sheet->mergeCells("A{$barisLegenda}:{$kolomAkhir}{$barisLegenda}");
                $sheet->getStyle("A{$barisKeterangan}")->getFont()->setBold(true);
                $sheet->getStyle("A{$barisLegenda}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $sheet->getPageSetup()
                    ->setPaperSize(PageSetup::PAPERSIZE_A4)
                    ->setOrientation(PageSetup::ORIENTATION_PORTRAIT)
                    ->setFitToWidth(1)
                    ->setFitToHeight(0);
                $sheet->getPageSetup()->setFitToPage(true);
                $sheet->getPageMargins()->setTop(0.59)->setRight(0.59)->setBottom(0.59)->setLeft(0.59);

            },
        ];
    }

    private function kolomKet(): string
    {
        return Coordinate::stringFromColumnIndex(self::KOLOM_TETAP_KIRI + count($this->data['kolom']) + 1);
    }
}
