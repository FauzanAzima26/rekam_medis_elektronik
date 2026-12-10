<?php

namespace App\Http\Controllers;

use App\Models\Pemeriksaan;
use App\Models\Pendaftaran;
use id;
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
            ]);

            $pemeriksaan->resepObats()->createMany(
                $validated['resep'] ?? []
            );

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
    public function show(string $id)
    {
        $pemeriksaan = Pemeriksaan::with([
            'pendaftaran.pasien',
            'dokter',
            'resepObats',
        ])->findOrFail($id);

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
