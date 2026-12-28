<?php

namespace App\Services;

use App\Models\Pasien;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function owner(): array
    {
        // ==========================================
        // KPI UTAMA
        // ==========================================

        $totalPasien = Pasien::count();

        $kunjunganHariIni = DB::table('pendaftarans')
            ->whereDate('tanggal_kunjungan', today())
            ->whereNull('deleted_at')
            ->count();

        $pemeriksaanHariIni = DB::table('pemeriksaans')
            ->whereDate('tanggal_pemeriksaan', today())
            ->count();

        $penggunaAktif = User::where('status', 'Aktif')
            ->whereIn('role', ['DOKTER', 'RESEPSIONIS'])
            ->count();

        // ==========================================
        // GRAFIK KUNJUNGAN 7 HARI TERAKHIR
        // ==========================================

        $kunjunganData = DB::table('pendaftarans')
            ->selectRaw('DATE(tanggal_kunjungan) as tanggal, COUNT(*) as total')
            ->whereBetween('tanggal_kunjungan', [
                today()->subDays(6)->toDateString(),
                today()->toDateString()
            ])
            ->whereNull('deleted_at')
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $labelKunjungan = [];
        $dataKunjungan = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = today()->subDays($i);

            $labelKunjungan[] = $tanggal->translatedFormat('D, d');
            $dataKunjungan[] = (int) ($kunjunganData[$tanggal->toDateString()] ?? 0);
        }

        // ==========================================
        // GRAFIK PENDAPATAN 6 BULAN TERAKHIR
        // ==========================================

        $awalEnamBulan = today()->startOfMonth()->subMonths(5);

        $pendapatanData = DB::table('pembayarans')
            ->selectRaw('
                YEAR(tanggal_pembayaran) as tahun,
                MONTH(tanggal_pembayaran) as bulan,
                SUM(jumlah_dibayar) as total
            ')
            ->where('status_pembayaran', 'Lunas')
            ->whereNotNull('tanggal_pembayaran')
            ->whereBetween('tanggal_pembayaran', [
                $awalEnamBulan,
                now()
            ])
            ->groupBy('tahun', 'bulan')
            ->get()
            ->keyBy(fn($item) => $item->tahun . '-' . $item->bulan);

        $labelPendapatan = [];
        $dataPendapatan = [];

        for ($i = 5; $i >= 0; $i--) {
            $tanggal = today()->startOfMonth()->subMonths($i);
            $key = $tanggal->year . '-' . $tanggal->month;

            $labelPendapatan[] = $tanggal->translatedFormat('M Y');
            $dataPendapatan[] = (float) ($pendapatanData[$key]->total ?? 0);
        }

        // ==========================================
        // DISTRIBUSI STATUS KUNJUNGAN
        // ==========================================

        $statusKunjungan = DB::table('pendaftarans')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->whereNull('deleted_at')
            ->groupBy('status')
            ->get();

        $labelStatus = $statusKunjungan->pluck('status')->values();
        $dataStatus = $statusKunjungan->pluck('total')->values();

        // ==========================================
        // PENDAFTARAN TERBARU
        // ==========================================

        $pendaftaranTerbaru = DB::table('pendaftarans')
            ->join('pasiens', 'pendaftarans.pasien_id', '=', 'pasiens.id')
            ->select(
                'pendaftarans.no_antrean',
                'pendaftarans.tanggal_kunjungan',
                'pendaftarans.status',
                'pasiens.nama_lengkap',
                'pasiens.no_rm'
            )
            ->whereNull('pendaftarans.deleted_at')
            ->orderByDesc('pendaftarans.created_at')
            ->limit(5)
            ->get();

        // ==========================================
        // PEMERIKSAAN TERBARU
        // ==========================================

        $pemeriksaanTerbaru = DB::table('pemeriksaans')
            ->join('pendaftarans', 'pemeriksaans.pendaftaran_id', '=', 'pendaftarans.id')
            ->join('pasiens', 'pendaftarans.pasien_id', '=', 'pasiens.id')
            ->join('users', 'pemeriksaans.dokter_id', '=', 'users.id')
            ->select(
                'pasiens.nama_lengkap',
                'pasiens.no_rm',
                'users.name as nama_dokter',
                'pemeriksaans.diagnosis',
                'pemeriksaans.tanggal_pemeriksaan'
            )
            ->orderByDesc('pemeriksaans.tanggal_pemeriksaan')
            ->limit(5)
            ->get();

        // ==========================================
        // PEMANTAUAN OPERASIONAL
        // ==========================================

        $antreanMenunggu = DB::table('pendaftarans')
            ->where('status', 'Menunggu')
            ->whereNull('deleted_at')
            ->count();

        $tagihanBelumLunas = DB::table('pemeriksaans')
            ->leftJoin(
                'pembayarans',
                'pemeriksaans.id',
                '=',
                'pembayarans.pemeriksaan_id'
            )
            ->where(function ($query) {
                $query->whereNull('pembayarans.id')
                    ->orWhere('pembayarans.status_pembayaran', 'Belum Lunas');
            })
            ->count('pemeriksaans.id');

        // ==========================================
        // KEMBALIKAN DATA KE CONTROLLER
        // ==========================================

        return compact(
            'totalPasien',
            'kunjunganHariIni',
            'pemeriksaanHariIni',
            'penggunaAktif',
            'labelKunjungan',
            'dataKunjungan',
            'labelPendapatan',
            'dataPendapatan',
            'labelStatus',
            'dataStatus',
            'pendaftaranTerbaru',
            'pemeriksaanTerbaru',
            'antreanMenunggu',
            'tagihanBelumLunas'
        );
    }


    /**
     * Mengambil data dashboard RESEPSIONIS.
     */
    public function resepsionis(): array
    {
        // ==========================================
        // KPI UTAMA
        // ==========================================

        $pendaftaranHariIni = DB::table('pendaftarans')
            ->whereDate('tanggal_kunjungan', today())
            ->whereNull('deleted_at')
            ->count();

        $antreanMenunggu = DB::table('pendaftarans')
            ->whereDate('tanggal_kunjungan', today())
            ->where('status', 'Menunggu')
            ->whereNull('deleted_at')
            ->count();

        $sedangDilayani = DB::table('pendaftarans')
            ->whereDate('tanggal_kunjungan', today())
            ->where('status', 'Dipanggil')
            ->whereNull('deleted_at')
            ->count();

        $tagihanBelumLunas = DB::table('pembayarans')
            ->where('status_pembayaran', 'Belum Lunas')
            ->count();

        // ==========================================
        // ANTREAN PASIEN HARI INI
        // ==========================================

        $antreanHariIni = DB::table('pendaftarans')
            ->join('pasiens', 'pendaftarans.pasien_id', '=', 'pasiens.id')
            ->select(
                'pendaftarans.id',
                'pendaftarans.no_antrean',
                'pendaftarans.jenis_kunjungan',
                'pendaftarans.keluhan',
                'pendaftarans.status',
                'pasiens.nama_lengkap',
                'pasiens.no_rm'
            )
            ->whereDate('pendaftarans.tanggal_kunjungan', today())
            ->whereNull('pendaftarans.deleted_at')
            ->orderBy('pendaftarans.created_at')
            ->get();

        // ==========================================
        // PEMBAYARAN MENUNGGU KONFIRMASI
        // ==========================================

        $pembayaranMenungguKonfirmasi = DB::table('pembayarans')
            ->join(
                'pemeriksaans',
                'pembayarans.pemeriksaan_id',
                '=',
                'pemeriksaans.id'
            )
            ->join(
                'pendaftarans',
                'pemeriksaans.pendaftaran_id',
                '=',
                'pendaftarans.id'
            )
            ->join(
                'pasiens',
                'pendaftarans.pasien_id',
                '=',
                'pasiens.id'
            )
            ->select(
                'pembayarans.id',
                'pembayarans.total_tagihan',
                'pembayarans.status_pembayaran',
                'pasiens.nama_lengkap',
                'pasiens.no_rm'
            )
            ->where('pembayarans.status_pembayaran', 'Belum Lunas')
            ->orderBy('pembayarans.created_at')
            ->get();

        // ==========================================
        // PENDAFTARAN TERBARU
        // ==========================================

        $pendaftaranTerbaru = DB::table('pendaftarans')
            ->join('pasiens', 'pendaftarans.pasien_id', '=', 'pasiens.id')
            ->select(
                'pendaftarans.no_antrean',
                'pendaftarans.tanggal_kunjungan',
                'pendaftarans.status',
                'pasiens.nama_lengkap',
                'pasiens.no_rm'
            )
            ->whereNull('pendaftarans.deleted_at')
            ->orderByDesc('pendaftarans.created_at')
            ->limit(5)
            ->get();

        // ==========================================
        // KEMBALIKAN DATA KE CONTROLLER
        // ==========================================

        return compact(
            'pendaftaranHariIni',
            'antreanMenunggu',
            'sedangDilayani',
            'tagihanBelumLunas',
            'antreanHariIni',
            'pembayaranMenungguKonfirmasi',
            'pendaftaranTerbaru'
        );
    }

    /**
     * Mengambil data dashboard DOKTER.
     */
    public function dokter(): array
    {
        return [];
    }
}
