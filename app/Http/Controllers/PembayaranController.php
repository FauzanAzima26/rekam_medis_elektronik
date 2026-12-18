<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pemeriksaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pembayaran.index');
    }

    public function getData(Request $request)
    {
        $pembayaran = DB::table('pemeriksaans')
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
            )
            ->select([
                'pemeriksaans.id',
                'pemeriksaans.total_tagihan as total',
                'pasiens.no_rm',
                'pasiens.nama_lengkap',
                DB::raw("
                    COALESCE(
                        pembayarans.status_pembayaran,
                        'Belum Lunas'
                    ) as status
                "),
            ])
            ->orderBy('pemeriksaans.created_at', 'desc');

        return datatables()->of($pembayaran)
            ->addIndexColumn()
            ->make(true);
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
        $data = DB::table('pemeriksaans')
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
            ->where('pemeriksaans.id', $id)
            ->select([
                'pemeriksaans.id',
                'pasiens.no_rm',
                'pasiens.nama_lengkap',
                'pemeriksaans.biaya_pemeriksaan',
                'pemeriksaans.biaya_tindakan',
                'pemeriksaans.biaya_obat',
                'pemeriksaans.total_tagihan',
            ])
            ->first();

        if (!$data) {
            return response()->json([
                'message' => 'Data pemeriksaan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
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

    public function konfirmasi(Request $request)
    {
        $validated = $request->validate([
            'pemeriksaan_id' => 'required|uuid|exists:pemeriksaans,id',
            'metode_pembayaran' => 'required|in:Tunai,Transfer',
            'catatan' => 'nullable|string',
        ]);

        $pembayaran = DB::transaction(function () use ($validated) {

            $pemeriksaan = Pemeriksaan::where(
                'id',
                $validated['pemeriksaan_id']
            )->lockForUpdate()->firstOrFail();

            // Cegah pembayaran ganda
            if (Pembayaran::where(
                'pemeriksaan_id',
                $pemeriksaan->id
            )->exists()) {
                abort(409, 'Tagihan ini sudah dikonfirmasi pembayarannya.');
            }

            return Pembayaran::create([
                'pemeriksaan_id' => $pemeriksaan->id,
                'total_tagihan' => $pemeriksaan->total_tagihan,
                'jumlah_dibayar' => $pemeriksaan->total_tagihan,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status_pembayaran' => 'Lunas',
                'tanggal_pembayaran' => now(),
                'resepsionis_id' => Auth::id(),
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dikonfirmasi.',
            'data' => $pembayaran,
        ]);
    }
}
