<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $role = Auth::user()->role;

        if ($role === 'OWNER') {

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
                    now()->subDays(6)->toDateString(),
                    today()->toDateString()
                ])
                ->whereNull('deleted_at')
                ->groupBy('tanggal')
                ->pluck('total', 'tanggal');

            $labelKunjungan = [];
            $dataKunjungan = [];

            for ($i = 6; $i >= 0; $i--) {
                $tanggal = now()->subDays($i);

                $labelKunjungan[] = $tanggal->translatedFormat('D, d');
                $dataKunjungan[] = (int) ($kunjunganData[$tanggal->toDateString()] ?? 0);
            }


            // ==========================================
            // GRAFIK PENDAPATAN 6 BULAN TERAKHIR
            // ==========================================

            $awalEnamBulan = now()->copy()->subMonths(5)->startOfMonth();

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
                $tanggal = now()->subMonths($i);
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
                ->leftJoin('pembayarans', 'pemeriksaans.id', '=', 'pembayarans.pemeriksaan_id')
                ->where(function ($query) {
                    $query->whereNull('pembayarans.id')
                        ->orWhere('pembayarans.status_pembayaran', 'Belum Lunas');
                })
                ->distinct('pemeriksaans.id')
                ->count('pemeriksaans.id');


            // ==========================================
            // KIRIM DATA KE VIEW
            // ==========================================

            return view('dashboard.owner', compact(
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
            ));
        }

        if ($role === 'RESEPSIONIS') {
            return view('dashboard.resepsionis');
        }

        if ($role === 'DOKTER') {
            return view('dashboard.dokter');
        }

        abort(403);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
