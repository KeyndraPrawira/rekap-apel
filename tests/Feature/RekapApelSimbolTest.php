<?php

namespace Tests\Feature;

use App\Models\DetailRekap;
use App\Models\Pegawai;
use App\Models\Rekap;
use App\Services\RekapApelService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RekapApelSimbolTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('simbolStatus')]
    public function test_status_kehadiran_ditulis_dengan_simbol_yang_sesuai(string $status, string $simbol): void
    {
        $pegawai = Pegawai::create(['nip' => '1', 'nama' => 'Pegawai', 'jabatan' => 'Staf']);
        $rekap = Rekap::create(['jenis_apel' => 'Apel Pagi', 'tanggal' => '2026-12-21']);
        DetailRekap::create(['rekap_id' => $rekap->id, 'pegawai_id' => $pegawai->id, 'status' => $status]);

        $tanggal = Carbon::parse('2026-12-21');
        $data = app(RekapApelService::class)->buatRekapRentang($tanggal, $tanggal);

        $this->assertSame($simbol, $data['baris'][0]['sel']['2026-12-21|P']);
        $this->view('absen.export.rekap-pdf', $data)
            ->assertSee("<td>{$simbol}</td>", false)
            ->assertSee("<strong>{$simbol}</strong> : {$status}", false);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function simbolStatus(): array
    {
        return [
            'hadir' => ['Hadir', '✓'],
            'tidak hadir' => ['Tidak Hadir', '✗'],
            'terlambat' => ['Terlambat', 'T'],
        ];
    }
}
