<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Tenant;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Contract;

class TenantPaymentController extends Controller
{
    public function store(Request $request, Invoice $invoice)
    {
        $this->authorizeInvoiceRoom($invoice);

        if (!Schema::hasTable('payments')) {
            return back()->withErrors([
                'error' => 'Bảng thanh toán chưa tồn tại. Vui lòng chạy migration.',
            ]);
        }

        if ($invoice->status === 'paid') {
            return back()->withErrors([
                'error' => 'Hóa đơn này đã được thanh toán.',
            ]);
        }

        $existing = Payment::where('invoice_id', $invoice->id)
            ->whereIn('status', ['pending', 'approved'])
            ->latest('id')
            ->first();

        if ($existing) {
            return back()->withErrors([
                'error' => 'Hóa đơn này đã có chứng từ thanh toán đang chờ duyệt hoặc đã duyệt.',
            ]);
        }

        $data = $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'note' => 'nullable|string|max:255',
        ], [
            'image.required' => 'Vui lòng tải ảnh chứng từ thanh toán.',
            'image.image' => 'File tải lên phải là hình ảnh.',
            'image.mimes' => 'Ảnh phải có định dạng jpg, jpeg, png hoặc webp.',
            'image.max' => 'Ảnh không được vượt quá 4MB.',
        ]);

        DB::beginTransaction();

        try {
            $path = $request->file('image')->store('payments', 'public');

            Payment::create([
                'invoice_id' => $invoice->id,
                'image_path' => $path,
                'note' => $data['note'] ?? null,
                'status' => 'pending',
                'approved_at' => null,
            ]);

            DB::commit();

            return back()->with('success', 'Đã gửi chứng từ thanh toán. Vui lòng chờ chủ trọ xác nhận.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors([
                'error' => 'Lỗi upload: ' . $e->getMessage(),
            ]);
        }
    }

    private function authorizeInvoiceRoom(Invoice $invoice): void
    {
        $tenant = Tenant::where('user_id', auth()->id())->firstOrFail();

        $invoice->loadMissing('contract');

        if (!$invoice->contract) {
            abort(404, 'Hóa đơn không có hợp đồng liên kết.');
        }

        $roomId = (int) $invoice->contract->room_id;

        $hasAccess = Contract::where('tenant_id', $tenant->id)
            ->where('room_id', $roomId)
            ->whereIn('status', ['active', 'expired'])
            ->exists();

        if (!$hasAccess) {
            abort(403, 'Bạn không có quyền upload chứng từ cho hóa đơn này.');
        }
    }
}