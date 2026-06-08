<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Tenant;
use App\Models\Contract;
use App\Models\RoomAsset;
use App\Models\Issue;
use App\Models\User;

class TenantIssueController extends Controller
{
    private function currentTenant()
    {
        return Tenant::where('user_id', auth()->id())->first();
    }

    private function activeContractForTenant(int $tenantId)
    {
        return Contract::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->orderByDesc('id')
            ->first();
    }

    public function index()
    {
        $tenant = $this->currentTenant();

        if (!$tenant) {
            return view('tenant.issues.index', [
                'tenant' => null,
                'roomId' => null,
                'roomAssets' => collect(),
                'issues' => collect(),
            ]);
        }

        $contract = $this->activeContractForTenant($tenant->id);
        $roomId = $contract?->room_id;

        if (!$roomId) {
            return view('tenant.issues.index', [
                'tenant' => $tenant,
                'roomId' => null,
                'roomAssets' => collect(),
                'issues' => collect(),
            ]);
        }

        $roomAssets = Schema::hasTable('room_assets')
            ? RoomAsset::where('room_id', $roomId)->get()
            : collect();

        $issues = Schema::hasTable('issues')
            ? Issue::with('roomAsset')
                ->where('tenant_id', $tenant->id)
                ->where('room_id', $roomId)
                ->orderByDesc('id')
                ->get()
            : collect();

        return view('tenant.issues.index', compact('tenant', 'roomId', 'roomAssets', 'issues'));
    }

    public function store(Request $request)
    {
        $tenant = $this->currentTenant();

        if (!$tenant) {
            abort(403, 'Không tìm thấy thông tin khách thuê.');
        }

        $contract = $this->activeContractForTenant($tenant->id);

        if (!$contract) {
            return back()->withErrors([
                'error' => 'Bạn chưa có hợp đồng thuê phòng đang hoạt động.',
            ]);
        }

        if (!Schema::hasTable('issues')) {
            return back()->withErrors([
                'error' => 'Bảng sự cố chưa tồn tại. Vui lòng chạy migration.',
            ]);
        }

        $data = $request->validate([
            'room_asset_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string|max:2000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề sự cố.',
        ]);

        $roomAssetId = $data['room_asset_id'] ?? null;

        if ($roomAssetId && Schema::hasTable('room_assets')) {
            $asset = RoomAsset::where('id', $roomAssetId)
                ->where('room_id', $contract->room_id)
                ->first();

            if (!$asset) {
                abort(403, 'Đồ dùng này không thuộc phòng của bạn.');
            }
        }

        DB::beginTransaction();

        try {
            $imagePath = null;

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('issues', 'public');
            }

            Issue::create([
                'room_id' => $contract->room_id,
                'tenant_id' => $tenant->id,
                'room_asset_id' => $roomAssetId,
                'title' => $data['title'],
                'content' => $data['content'] ?? null,
                'status' => 'pending',
                'image_path' => $imagePath,
            ]);

            if (Schema::hasTable('notifications')) {
                $adminIds = User::where('role', 'admin')->pluck('id');

                foreach ($adminIds as $adminId) {
                    DB::table('notifications')->insert([
                        'user_id' => $adminId,
                        'title' => 'Báo sự cố mới',
                        'content' => 'Phòng #' . $contract->room_id . ' vừa gửi báo sự cố.',
                        'is_read' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::commit();

            return back()->with('success', 'Đã gửi báo sự cố cho chủ trọ.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors([
                'error' => 'Lỗi gửi sự cố: ' . $e->getMessage(),
            ]);
        }
    }
}