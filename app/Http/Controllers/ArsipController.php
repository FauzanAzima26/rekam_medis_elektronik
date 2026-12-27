<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ArsipController extends Controller
{
    public function index()
    {
        return view('arsip.index');
    }

    // DATA PASIEN
    public function getPasienData()
    {
        $pasien = Pasien::onlyTrashed()
            ->with('deletedBy')
            ->select('pasiens.*');

        return DataTables::of($pasien)
            ->addIndexColumn()
            ->addColumn('pengarsip', fn($row) => $row->deletedBy->name ?? '-')
            ->addColumn(
                'tanggal_arsip',
                fn($row) =>
                $row->deleted_at?->format('d-m-Y H:i') ?? '-'
            )
            ->make(true);
    }

    // DATA PENDAFTARAN
    public function getPendaftaranData()
    {
        $pendaftaran = Pendaftaran::onlyTrashed()
            ->with(['pasien', 'deletedBy'])
            ->select('pendaftarans.*');

        return DataTables::of($pendaftaran)
            ->addIndexColumn()
            ->addColumn('no_rm', fn($row) => $row->pasien->no_rm ?? '-')
            ->addColumn('nama_pasien', fn($row) => $row->pasien->nama_lengkap ?? '-')
            ->addColumn('pengarsip', fn($row) => $row->deletedBy->name ?? '-')
            ->addColumn(
                'tanggal_arsip',
                fn($row) =>
                $row->deleted_at?->format('d-m-Y H:i') ?? '-'
            )
            ->make(true);
    }

    // RESTORE PASIEN
    public function restorePasien(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $pasien = Pasien::onlyTrashed()->findOrFail($id);

                $pasien->restore();
                $pasien->deleted_by = null;
                $pasien->save();
            });

            return response()->json([
                'success' => true,
                'message' => 'Data pasien berhasil dipulihkan.',
            ]);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Data pasien gagal dipulihkan.',
            ], 500);
        }
    }

    // RESTORE PENDAFTARAN
    public function restorePendaftaran(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $pendaftaran = Pendaftaran::onlyTrashed()
                    ->with('pasien')
                    ->findOrFail($id);

                if (
                    !$pendaftaran->pasien ||
                    $pendaftaran->pasien->trashed()
                ) {
                    abort(422, 'Pulihkan data pasien terlebih dahulu.');
                }

                $pendaftaran->restore();
                $pendaftaran->deleted_by = null;
                $pendaftaran->save();
            });

            return response()->json([
                'success' => true,
                'message' => 'Data pendaftaran berhasil dipulihkan.',
            ]);
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Data pendaftaran gagal dipulihkan.',
            ], 500);
        }
    }

    // HAPUS PERMANEN PASIEN
    public function destroyPasien(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $pasien = Pasien::onlyTrashed()->findOrFail($id);

                if ($pasien->pendaftaran()->exists()) {
                    abort(422, 'Data pasien tidak dapat dihapus permanen karena masih memiliki riwayat pendaftaran. Riwayat medis harus tetap dipertahankan.');
                }

                $pasien->forceDelete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Data pasien berhasil dihapus permanen.',
            ]);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $e->getStatusCode());
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data pasien.',
            ], 500);
        }
    }

    // HAPUS PERMANEN PENDAFTARAN
    public function destroyPendaftaran(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $pendaftaran = Pendaftaran::onlyTrashed()
                    ->with('pemeriksaan')
                    ->findOrFail($id);

                if ($pendaftaran->pemeriksaan) {
                    abort(422, 'Pendaftaran memiliki riwayat pemeriksaan dan tidak dapat dihapus permanen.');
                }

                $pendaftaran->forceDelete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Data pendaftaran berhasil dihapus permanen.',
            ]);
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Data pendaftaran gagal dihapus permanen.',
            ], 500);
        }
    }
}
