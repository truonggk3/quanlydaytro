<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant;

class TenantDashboardController extends Controller
{
    public function index()
    {
        $tenant = Tenant::with([
            'user',
            'contracts.room',
        ])
        ->where('user_id', auth()->id())
        ->first();

        return view('tenant.dashboard', compact('tenant'));
    }
}