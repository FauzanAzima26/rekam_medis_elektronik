<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeuanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('keuangan.index');
    }

    public function getData(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $laporan = $this->queryLaporan($validated)
            ->select([
                'pemeriksaans.id',
                'pemeriksaans.total_tagihan as total_biaya',
                'pasiens.nama_lengkap',
                'pendaftarans.no_antrean',
                'pembayarans.metode_pembayaran as metode',
                'pembayarans.status_pembayaran as status',
            ])
            ->selectRaw("
                COALESCE(
                    pembayarans.tanggal_pembayaran,
                    pemeriksaans.tanggal_pemeriksaan
                ) AS tanggal
            ")
            ->orderByRaw("
                COALESCE(
                    pembayarans.tanggal_pembayaran,
                    pemeriksaans.tanggal_pemeriksaan
                ) DESC
            ");

        return datatables()->of($laporan)
            ->addIndexColumn()
            ->editColumn('tanggal', fn($row) => $row->tanggal
                ? \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y H:i')
                : '-')
            ->editColumn('status', fn($row) => $row->status ?? 'Belum Lunas')
            ->orderColumn('tanggal', function ($query, $order) {
                $query->orderByRaw("
            COALESCE(
                pembayarans.tanggal_pembayaran,
                pemeriksaans.tanggal_pemeriksaan
            ) {$order}
        ");
            })
            ->make(true);
    }

    public function statistik(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $query = $this->queryLaporan($validated);

        $data = $query
            ->selectRaw("
                COALESCE(
                    SUM(
                        CASE
                            WHEN pembayarans.status_pembayaran = 'Lunas'
                            THEN pembayarans.jumlah_dibayar
                            ELSE 0
                        END
                    ), 0
                ) AS total_pendapatan,

                COUNT(pemeriksaans.id) AS total_transaksi,

                SUM(
                    CASE
                        WHEN pembayarans.status_pembayaran = 'Lunas'
                        THEN 1
                        ELSE 0
                    END
                ) AS transaksi_lunas,

                SUM(
                    CASE
                        WHEN pembayarans.id IS NULL
                             OR pembayarans.status_pembayaran != 'Lunas'
                        THEN 1
                        ELSE 0
                    END
                ) AS transaksi_belum_lunas
            ")
            ->first();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    private function queryLaporan(array $filter)
    {
        $query = DB::table('pemeriksaans')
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
            ->leftJoin(
                'pembayarans',
                'pemeriksaans.id',
                '=',
                'pembayarans.pemeriksaan_id'
            );

        // Filter tanggal mulai
        if (!empty($filter['tanggal_mulai'])) {
            $query->whereRaw("
                DATE(
                    COALESCE(
                        pembayarans.tanggal_pembayaran,
                        pemeriksaans.tanggal_pemeriksaan
                    )
                ) >= ?
            ", [$filter['tanggal_mulai']]);
        }

        // Filter tanggal akhir
        if (!empty($filter['tanggal_akhir'])) {
            $query->whereRaw("
                DATE(
                    COALESCE(
                        pembayarans.tanggal_pembayaran,
                        pemeriksaans.tanggal_pemeriksaan
                    )
                ) <= ?
            ", [$filter['tanggal_akhir']]);
        }

        return $query;
    }

    public function show($id)
    {
        $data = DB::table('pemeriksaans')
            ->join('pendaftarans', 'pemeriksaans.pendaftaran_id', '=', 'pendaftarans.id')
            ->join('pasiens', 'pendaftarans.pasien_id', '=', 'pasiens.id')
            ->leftJoin('users as dokter', 'pemeriksaans.dokter_id', '=', 'dokter.id')
            ->leftJoin('pembayarans', 'pemeriksaans.id', '=', 'pembayarans.pemeriksaan_id')
            ->leftJoin('users as resepsionis', 'pembayarans.resepsionis_id', '=', 'resepsionis.id')
            ->where('pemeriksaans.id', $id)
            ->select(
                'pemeriksaans.*',
                'pendaftarans.no_antrean',
                'pasiens.no_rm',
                'pasiens.nama_lengkap',
                'dokter.name as nama_dokter',
                'pembayarans.metode_pembayaran',
                'pembayarans.status_pembayaran',
                'pembayarans.tanggal_pembayaran',
                'resepsionis.name as nama_resepsionis'
            )
            ->first();

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Data transaksi tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function cetak(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $laporan = $this->queryLaporan($validated)
            ->select(
                'pemeriksaans.id',
                'pemeriksaans.total_tagihan as total_biaya',
                'pasiens.no_rm',
                'pasiens.nama_lengkap',
                'pendaftarans.no_antrean',
                'pembayarans.jumlah_dibayar',
                'pembayarans.metode_pembayaran',
                'pembayarans.status_pembayaran'
            )
            ->selectRaw("
            COALESCE(
                pembayarans.tanggal_pembayaran,
                pemeriksaans.tanggal_pemeriksaan
            ) AS tanggal
        ")
            ->orderByRaw("
            COALESCE(
                pembayarans.tanggal_pembayaran,
                pemeriksaans.tanggal_pemeriksaan
            ) DESC
        ")
            ->get();

        $statistik = [
            'total_pendapatan' => $laporan
                ->where('status_pembayaran', 'Lunas')
                ->sum('jumlah_dibayar'),

            'total_transaksi' => $laporan->count(),

            'transaksi_lunas' => $laporan
                ->where('status_pembayaran', 'Lunas')
                ->count(),

            'transaksi_belum_lunas' => $laporan
                ->filter(fn($item) => $item->status_pembayaran !== 'Lunas')
                ->count(),
        ];

        return view('keuangan.cetak-laporan', compact(
            'laporan',
            'statistik',
            'validated'
        ));
    }

    public function cetakStruk($id)
    {
        $data = DB::table('pemeriksaans')
            ->join('pendaftarans', 'pemeriksaans.pendaftaran_id', '=', 'pendaftarans.id')
            ->join('pasiens', 'pendaftarans.pasien_id', '=', 'pasiens.id')
            ->join('pembayarans', 'pemeriksaans.id', '=', 'pembayarans.pemeriksaan_id')
            ->where('pemeriksaans.id', $id)
            ->where('pembayarans.status_pembayaran', 'Lunas')
            ->select(
                'pemeriksaans.id',
                'pemeriksaans.total_tagihan',
                'pendaftarans.no_antrean',
                'pendaftarans.jenis_kunjungan',
                'pasiens.no_rm',
                'pasiens.nama_lengkap',
                'pembayarans.jumlah_dibayar',
                'pembayarans.metode_pembayaran',
                'pembayarans.tanggal_pembayaran'
            )
            ->first();

        if (!$data) {
            abort(404, 'Data pembayaran lunas tidak ditemukan.');
        }

        return view('keuangan.struk', compact('data'));
    }
}
