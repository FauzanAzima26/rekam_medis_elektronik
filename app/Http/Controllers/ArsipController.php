<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ArsipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('arsip.index');
    }

    public function getData()
    {
        $pasien = Pasien::onlyTrashed()
            ->with('deletedBy')
            ->select('pasiens.*');

        return DataTables::of($pasien)
            ->addIndexColumn()
            ->addColumn('pengarsip', function ($row) {
                return $row->deletedBy->name ?? '-';
            })
            ->addColumn('tanggal_arsip', function ($row) {
                return $row->deleted_at
                    ? $row->deleted_at->format('d-m-Y H:i')
                    : '-';
            })
            ->addColumn('aksi', function ($row) {
                return '
                <button class="btn btn-sm btn-success btn-restore"
                    data-id="' . $row->id . '">
                    <i class="ti ti-refresh"></i> Pulihkan
                </button>
            ';
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }

    public function restore(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $pasien = Pasien::onlyTrashed()->findOrFail($id);

                $pasien->restore();

                $pasien->update([
                    'deleted_by' => null,
                ]);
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $pasien = Pasien::onlyTrashed()->findOrFail($id);

            if ($pasien->pendaftaran()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pasien tidak dapat dihapus permanen karena memiliki riwayat pendaftaran.',
                ], 422);
            }

            $pasien->forceDelete();

            return response()->json([
                'success' => true,
                'message' => 'Data pasien berhasil dihapus permanen.',
            ]);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Data pasien gagal dihapus permanen.',
            ], 500);
        }
    }
}
