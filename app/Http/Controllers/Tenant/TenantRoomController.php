<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Schema;
use App\Models\Tenant;
use App\Models\Room;

class TenantRoomController extends Controller
{
    public function index()
    {
        $tenant = Tenant::where('user_id', auth()->id())->first();

        if (!Schema::hasTable('rooms')) {
            return view('tenant.rooms.index', [
                'rooms' => collect(),
                'building' => null,
                'tenant' => $tenant,
            ]);
        }

        $rooms = Room::query()
            ->orderBy('building_id')
            ->orderBy('room_code')
            ->get();

        return view('tenant.rooms.index', [
            'rooms' => $rooms,
            'building' => null,
            'tenant' => $tenant,
        ]);
    }
}