<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pemeriksaan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PemeriksaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('antrean.pemeriksaan');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftarans,id',
        ]);

        $pendaftaran = Pendaftaran::with('pasien')
            ->findOrFail($request->pendaftaran_id);

        if ($pendaftaran->status !== 'Dipanggil') {
            return redirect()
                ->route('antrean-pemeriksaan.index')
                ->with('error', 'Antrean belum siap diperiksa.');
        }

        return view('antrean.pemeriksaan', compact('pendaftaran'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftarans,id',
            'keluhan_utama' => 'required|string',
            'tekanan_darah' => 'nullable|string|max:20',
            'suhu_tubuh' => 'nullable|numeric|min:0',
            'berat_badan' => 'nullable|numeric|min:0',
            'tinggi_badan' => 'nullable|numeric|min:0',
            'diagnosis' => 'required|string',
            'tindakan' => 'nullable|string',
            'catatan' => 'nullable|string',

            'resep' => 'nullable|array',
            'resep.*.nama_obat' => 'required|string',
            'resep.*.dosis' => 'nullable|string',
            'resep.*.jumlah' => 'nullable|string',
            'resep.*.aturan_pakai' => 'nullable|string',
            'resep.*.catatan' => 'nullable|string',

            'biaya_pemeriksaan' => ['required', 'integer', 'min:0'],
            'biaya_tindakan' => ['required', 'integer', 'min:0'],
            'biaya_obat' => ['required', 'integer', 'min:0'],
        ]);

        $pendaftaran = Pendaftaran::findOrFail(
            $validated['pendaftaran_id']
        );

        if ($pendaftaran->status !== 'Dipanggil') {
            return back()->with('error', 'Antrean belum siap diperiksa.');
        }

        if (Pemeriksaan::where('pendaftaran_id', $pendaftaran->id)->exists()) {
            return back()->with('error', 'Pemeriksaan pasien sudah tersimpan.');
        }

        DB::transaction(function () use ($validated) {
            $pemeriksaan = Pemeriksaan::create([
                'pendaftaran_id' => $validated['pendaftaran_id'],
                'dokter_id' => Auth::user()->id,
                'tanggal_pemeriksaan' => now(),
                'keluhan_utama' => $validated['keluhan_utama'],
                'tekanan_darah' => $validated['tekanan_darah'] ?? null,
                'suhu_tubuh' => $validated['suhu_tubuh'] ?? null,
                'berat_badan' => $validated['berat_badan'] ?? null,
                'tinggi_badan' => $validated['tinggi_badan'] ?? null,
                'diagnosis' => $validated['diagnosis'],
                'tindakan' => $validated['tindakan'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
                'biaya_pemeriksaan' => $validated['biaya_pemeriksaan'] ?? 0,
                'biaya_tindakan' => $validated['biaya_tindakan'] ?? 0,
                'biaya_obat' => $validated['biaya_obat'] ?? 0,

                'total_tagihan' => ($validated['biaya_pemeriksaan'] ?? 0) +
                    ($validated['biaya_tindakan'] ?? 0) +
                    ($validated['biaya_obat'] ?? 0),
            ]);

            $pemeriksaan->resepObats()->createMany(
                $validated['resep'] ?? []
            );

            Pembayaran::create([
                'pemeriksaan_id' => $pemeriksaan->id,
                'total_tagihan' => $pemeriksaan->total_tagihan,
                'status_pembayaran' => 'Belum Lunas',
            ]);

            $pendaftaran = Pendaftaran::findOrFail(
                $validated['pendaftaran_id']
            );

            $pendaftaran->update([
                'status' => 'Selesai',
            ]);
        });

        return redirect()
            ->route('antrean-pemeriksaan.index')
            ->with('success', 'Pemeriksaan berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $pemeriksaan = Pemeriksaan::with([
            'pendaftaran.pasien',
            'dokter',
            'resepObats',
        ])->findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json([
                'pasien' => $pemeriksaan->pendaftaran->pasien->nama_lengkap ?? '-',
                'no_antrean' => $pemeriksaan->pendaftaran->no_antrean ?? '-',
                'tanggal' => $pemeriksaan->tanggal_pemeriksaan
                    ? \Carbon\Carbon::parse($pemeriksaan->tanggal_pemeriksaan)->format('d-m-Y H:i')
                    : '-',
                'dokter' => $pemeriksaan->dokter->name ?? '-',

                'keluhan_utama' => $pemeriksaan->keluhan_utama ?? '-',
                'tekanan_darah' => $pemeriksaan->tekanan_darah ?? '-',
                'suhu_tubuh' => $pemeriksaan->suhu_tubuh ?? '-',
                'berat_badan' => $pemeriksaan->berat_badan ?? '-',
                'tinggi_badan' => $pemeriksaan->tinggi_badan ?? '-',
                'diagnosis' => $pemeriksaan->diagnosis ?? '-',
                'tindakan' => $pemeriksaan->tindakan ?? '-',
                'catatan' => $pemeriksaan->catatan ?? '-',

                'biaya_pemeriksaan' => $pemeriksaan->biaya_pemeriksaan ?? 0,
                'biaya_tindakan' => $pemeriksaan->biaya_tindakan ?? 0,
                'biaya_obat' => $pemeriksaan->biaya_obat ?? 0,
                'total_tagihan' => $pemeriksaan->total_tagihan ?? 0,

                'resep' => $pemeriksaan->resepObats->map(function ($resep) {
                    return [
                        'nama_obat' => $resep->nama_obat,
                        'dosis' => $resep->dosis ?? '-',
                        'jumlah' => $resep->jumlah ?? '-',
                        'aturan_pakai' => $resep->aturan_pakai ?? '-',
                        'catatan' => $resep->catatan ?? '-',
                    ];
                }),
            ]);
        }

        // Jika dibuka langsung melalui browser, tetap tampilkan halaman detail
        return view('antrean.show', compact('pemeriksaan'));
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
