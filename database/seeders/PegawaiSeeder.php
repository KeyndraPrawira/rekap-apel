<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Seeder;

class PegawaiSeeder extends Seeder
{
    /**
     * Isi data pegawai Lapas Kelas IIB Tasikmalaya dari Daftar Urut Kepangkatan.
     * Aman dijalankan berulang: pegawai yang NIP-nya sudah ada tidak diubah.
     */
    public function run(): void
    {
        foreach ($this->daftarPegawai() as $pegawai) {
            Pegawai::firstOrCreate(['nip' => $pegawai['nip']], $pegawai);
        }
    }

    /**
     * @return list<array{nip: string, nama: string, jabatan: string}>
     */
    private function daftarPegawai(): array
    {
        return [
            ['nip' => '197907272001121002', 'nama' => 'ISMET SITORUS, SH., M.Si., MH.', 'jabatan' => 'KEPALA LEMBAGA PEMASYARAKATAN'],
            ['nip' => '197104281992031001', 'nama' => 'UNDANG S MULYANA, S.Pd., M.Si.', 'jabatan' => 'KEPALA SUBSEKSI REGISTRASI DAN BIMBINGAN KEMASYARAKATAN'],
            ['nip' => '197508191999032001', 'nama' => 'RATNA KUMALASARI, S.Psi., M.Si.', 'jabatan' => 'PENATA KELOLA PEMASYARAKATAN'],
            ['nip' => '198101092005011002', 'nama' => 'ASEP JATNIKA, S.H., M.H.', 'jabatan' => 'PENGELOLA ADMINISTRASI PEMASYARAKATAN'],
            ['nip' => '196908081997021001', 'nama' => 'GUN GUN SETIAWAN, S.Sos.', 'jabatan' => 'KEPALA SEKSI ADMINISTRASI DAN KEAMANAN DAN KETERTIBAN'],
            ['nip' => '197203141998032001', 'nama' => 'YATI TURKAYATI, A.K.S.', 'jabatan' => 'PENGOLAH DATA DAN INFORMASI'],
            ['nip' => '197907102000031001', 'nama' => 'AYEP IWAN SURYAWAN, S.H.', 'jabatan' => 'KASUBSI PELAPORAN DAN TATIB'],
            ['nip' => '197005301994031003', 'nama' => 'DEDI SUPRIADI, S.H.', 'jabatan' => 'PENATA KELOLA PEMASYARAKATAN'],
            ['nip' => '197008171992031003', 'nama' => 'AGUS HABIBULOH, S.E.', 'jabatan' => 'KEPALA SUBSEKSI PERAWATAN NAPI/ANAK DIDIK'],
            ['nip' => '198011092003121007', 'nama' => 'ANDRI JAMALUDIN ALI, S.H.', 'jabatan' => 'PENGOLAH DATA DAN INFORMASI'],
            ['nip' => '198108122002121001', 'nama' => 'AGUS HERIANTO, S.H.', 'jabatan' => 'KEPALA SUBSI KEAMANAN'],
            ['nip' => '197207081997031001', 'nama' => 'OMAN ROHMAN', 'jabatan' => 'PENGELOLA LAYANAN OPERASIONAL'],
            ['nip' => '198902082017122001', 'nama' => 'dr. FERRA NURUL HIDAYANI', 'jabatan' => 'DOKTER AHLI MUDA'],
            ['nip' => '198004172008011001', 'nama' => 'ARIEF SETIYO BUDIARTO, S.E.', 'jabatan' => 'KEPALA SUBSI KEGIATAN KERJA'],
            ['nip' => '198010012009011004', 'nama' => 'I R V A N, SH.', 'jabatan' => 'KEPALA URUSAN UMUM'],
            ['nip' => '198807052009121006', 'nama' => 'TRIDO KURNIAWAN, S.H.', 'jabatan' => 'KAUR KEPEGAWAIAN DAN KEUANGAN'],
            ['nip' => '198001142008011001', 'nama' => 'DENY WIJAYA, SE.', 'jabatan' => 'KEPALA SUBBAGIAN TATA USAHA'],
            ['nip' => '197302091995031001', 'nama' => 'ALI KUSWANA, S.T.', 'jabatan' => 'PENGADMINISTRASI PERKANTORAN'],
            ['nip' => '197612262000031001', 'nama' => 'IMAN NURJAMAN, S.T.', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '198805312009121003', 'nama' => 'ANDI WAHYU SUWARDI, A.Md.P., SH., MH.', 'jabatan' => 'KEPALA SEKSI BIMBINGAN NAPI/ANAK DIDIK DAN KEGIATAN KERJA'],
            ['nip' => '199510112018081001', 'nama' => 'DHIMAS ADITYA NARAHARYYA, A.Md.P., S.Tr.Pas., M.M.', 'jabatan' => 'KEPALA KESATUAN PENGAMANAN'],
            ['nip' => '196907031991032001', 'nama' => 'HILDA BACO', 'jabatan' => 'PENGADMINISTRASI PERKANTORAN'],
            ['nip' => '197005041993031001', 'nama' => 'SAHUNDI', 'jabatan' => 'PENGELOLA LAYANAN OPERASIONAL'],
            ['nip' => '197212231994031001', 'nama' => 'RATAM', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '197402221994032002', 'nama' => 'LILIS SURYATI', 'jabatan' => 'PENGELOLA LAYANAN OPERASIONAL'],
            ['nip' => '197406201994031001', 'nama' => 'ARIEF PUSPA HERWANTO', 'jabatan' => 'PENGELOLA LAYANAN OPERASIONAL'],
            ['nip' => '197205071995031001', 'nama' => 'NANANG SUHERLAN', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '197212121995031001', 'nama' => 'ENDANG PRIATNA', 'jabatan' => 'PENGELOLA LAYANAN OPERASIONAL'],
            ['nip' => '198009162006042001', 'nama' => 'TINI SUHAETI, S.Kep.Ners', 'jabatan' => 'PERAWAT AHLI PERTAMA'],
            ['nip' => '197703112000031001', 'nama' => 'DANI MUHAMAD YACHYA', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '197707062000031001', 'nama' => 'CECEP RUSMANA', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '198002102001121001', 'nama' => 'ACENG NASIHIN', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '198112242001121001', 'nama' => 'ASEP SUSANTO', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '198509282009121004', 'nama' => 'LUCKY SEPTIAN DARLIANA, SH.', 'jabatan' => 'PENGELOLA ADMINISTRASI PEMASYARAKATAN'],
            ['nip' => '199308272014021001', 'nama' => 'ADI YUSUP SIDIK, SH.', 'jabatan' => 'PENGADMINISTRASI PERKANTORAN'],
            ['nip' => '198611022007031001', 'nama' => 'WAHYU NURHOLIS MAJID, S.I.P.', 'jabatan' => 'PENGADMINISTRASI PERKANTORAN'],
            ['nip' => '199402222014021002', 'nama' => 'RAMDAN FAUZI, S.Kom.', 'jabatan' => 'PENATA KELOLA PEMASYARAKATAN'],
            ['nip' => '198108172008011001', 'nama' => 'AGUS BUDI SAKTIAWAN', 'jabatan' => 'PENGADMINISTRASI PERKANTORAN'],
            ['nip' => '198812212008011001', 'nama' => 'FARIZ FAISAL FAKHRI', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200110282025021001', 'nama' => 'IGNATIUS LAYOLA, S.Tr.Pas', 'jabatan' => 'PEMBINA KEAMANAN PEMASYARAKATAN AHLI PERTAMA'],
            ['nip' => '198307292009011004', 'nama' => 'IRFAN JULIA DARLIANA, SH.', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199206282014021001', 'nama' => 'REZKO PRA WAHYUNIARTO, SH.', 'jabatan' => 'PENGOLAH DATA DAN INFORMASI'],
            ['nip' => '199611112017121003', 'nama' => 'IHSAN DWI RAHAYU, SH.', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199801102017121002', 'nama' => 'REZA FAJAR RAMADHAN, SH.', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '198610182009011003', 'nama' => 'SANDI PERMANA', 'jabatan' => 'ASISTEN KELOLA OBAT DAN MAKANAN'],
            ['nip' => '198607152009122006', 'nama' => 'YULIANINGSIH, SH.', 'jabatan' => 'OPERATOR LAYANAN OPERASIONAL'],
            ['nip' => '198904132009122002', 'nama' => 'NENENG ARUM RISNAWATI', 'jabatan' => 'OPERATOR LAYANAN OPERASIONAL'],
            ['nip' => '198709022010121003', 'nama' => 'ADHITYA BUDIDHARMAWAN', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199102072014021002', 'nama' => 'MOH IKHSAN FIKRIE FUADY', 'jabatan' => 'PENGADMINISTRASI PERKANTORAN'],
            ['nip' => '199109042017122001', 'nama' => 'DITA PUSPITA KHOIRUNNISA', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199110312017121003', 'nama' => 'YOGA SUKMA KUSMANA', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199204052017121008', 'nama' => 'AGUS HIDAYAT', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199309232017121004', 'nama' => 'RAHMAT DZULFIKAR', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199405152017121004', 'nama' => 'TEGUH IMAN', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199406262017122001', 'nama' => 'RITA YUNIARTI', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199409082017121004', 'nama' => 'AJI RACHMAN YASIN', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199602052017121002', 'nama' => 'HENGKY', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199606202017121001', 'nama' => 'MIFTAH NUGRAHA ABDUL AZIS', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199706032017121002', 'nama' => 'RIDWAN FARIZ MULYADI', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199708102017121001', 'nama' => 'ALFIAN PERMANA', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199709082017121002', 'nama' => 'RUDI SUPRIYATNA', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199711042017121001', 'nama' => 'ALTU MUHAMMAD', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199801192017121001', 'nama' => 'BINTANG M. FAJAR', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199805102017122001', 'nama' => 'DIYAH AYU PITALOKA', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199905042017122002', 'nama' => 'DEVI AMELLIANI PRATAMI', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199212082020121001', 'nama' => 'NUNU NUGRAHA', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199303202020121001', 'nama' => 'MUHAMMAD TAUFIQ GINANJAR', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200110292020121001', 'nama' => 'MUHAMMAD RIZKY ADDAWAMI', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200307182024041001', 'nama' => 'IYAN PARIS', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199206102025062006', 'nama' => 'YUNI ISPRIYANTI', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200012202025061012', 'nama' => 'DENDY HASAN ALRASYID', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200104212025062017', 'nama' => 'SHINTA AMANDA PUSPA KENCANA', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200106032025061007', 'nama' => 'EBENEZER EKLESIO PURBA', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200107112025061009', 'nama' => 'SYAH ZIAS PATRA', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200107302025062013', 'nama' => 'PUTRI NARULITA ARDIATI PANE', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200306112025062005', 'nama' => 'DIFA RAHMA FATMAWATI', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200403242025061003', 'nama' => 'CEP AGUNG IRAWAN', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200506082025061003', 'nama' => 'TIRA RUSTANDI', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200510042025061004', 'nama' => 'HABIB YASIN', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200512142025061004', 'nama' => 'DICKA PUTRA BASHA', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '200606072025061001', 'nama' => 'IQNATIUS RUBEN ALFREDO', 'jabatan' => 'PETUGAS PENGAMANAN PEMASYARAKATAN'],
            ['nip' => '199509292025062009', 'nama' => 'MEGA RIZKITA ISLAMI, A.Md.Kep.', 'jabatan' => 'PERAWAT TERAMPIL'],
        ];
    }
}
