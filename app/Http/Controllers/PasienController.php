<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pasien.index');
    }

    public function getData()
    {
        $pasien = Pasien::orderByDesc('created_at');

        return DataTables::of($pasien)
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
        $validated = $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'gender'        => 'required|in:L,P',
            'usia'          => 'required|integer|min:0',
            'no_hp'         => 'required|string|regex:/^[0-9]{10,13}$/',
            'jenis_pasien'  => 'required|string|max:255',
            'alamat'        => 'required|string|max:255',
        ]);

        $lastPasien = Pasien::withTrashed()
            ->orderByDesc('no_rm')
            ->first();

        $nomorUrut = $lastPasien
            ? ((int) substr($lastPasien->no_rm, 3)) + 1
            : 1;

        $noRm = 'RM-' . str_pad($nomorUrut, 6, '0', STR_PAD_LEFT);

        $pasien = Pasien::create([
            'no_rm'         => $noRm,
            'nama_lengkap'  => $validated['nama_lengkap'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'gender'        => $validated['gender'],
            'usia'          => $validated['usia'],
            'no_hp'         => $validated['no_hp'],
            'jenis_pasien'  => $validated['jenis_pasien'],
            'alamat'        => $validated['alamat'],
        ]);

        return response()->json([
            'success' => true,
            'data' => $pasien
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Pasien $pasien)
    {
        return response()->json([
            'success' => true,
            'data' => $pasien
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pasien $pasien)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pasien $pasien)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required',
            'tanggal_lahir' => 'required|date',
            'gender' => 'required',
            'usia' => 'required|integer',
            'no_hp' => 'required',
            'alamat' => 'required',
            'jenis_pasien' => 'required',
        ]);

        // Simpan perubahan
        $pasien->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Pasien berhasil diperbarui',
            'data' => $pasien
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $pasien = Pasien::findOrFail($id);

            $pendaftaranAktif = $pasien->pendaftaran()
                ->whereNull('pendaftarans.deleted_at')
                ->whereIn('status', ['Menunggu', 'Dipanggil'])
                ->exists();

            if ($pendaftaranAktif) {
                return response()->json([
                    'status' => false,
                    'message' => 'Pasien tidak dapat diarsipkan karena masih memiliki pendaftaran aktif.'
                ], 422);
            }

            $tagihanBelumLunas = $pasien->pendaftaran()
                ->whereNull('pendaftarans.deleted_at')
                ->whereHas('pemeriksaan.pembayaran', function ($query) {
                    $query->where('status_pembayaran', 'Belum Lunas');
                })
                ->exists();

            if ($tagihanBelumLunas) {
                return response()->json([
                    'status' => false,
                    'message' => 'Pasien tidak dapat diarsipkan karena masih memiliki tagihan belum lunas.'
                ], 422);
            }

            DB::transaction(function () use ($pasien) {
                $pasien->deleted_by = Auth::user()->id;
                $pasien->save();

                $pasien->delete();
            });

            return response()->json([
                'status' => true,
                'message' => 'Data pasien berhasil diarsipkan.'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Data pasien tidak ditemukan.'
            ], 404);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat mengarsipkan data pasien.'
            ], 500);
        }
    }
}
