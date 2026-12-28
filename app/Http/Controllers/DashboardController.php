<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService) {}

    public function index()
    {
        $role = Auth::user()->role;

        return match ($role) {
            'OWNER' => view(
                'dashboard.owner',
                $this->dashboardService->owner()
            ),

            'RESEPSIONIS' => view(
                'dashboard.resepsionis',
                $this->dashboardService->resepsionis()
            ),

            'DOKTER' => view(
                'dashboard.dokter',
                $this->dashboardService->dokter()
            ),

            default => abort(403),
        };
    }
}
