<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Models\Tenant;
use App\Models\Invoice;
use App\Models\Contract;
use App\Models\Payment;

class TenantBillController extends Controller
{
    public function index()
    {
        $tenant = Tenant::where('user_id', auth()->id())->first();

        if (!$tenant) {
            return view('tenant.bills.index', [
                'tenant' => null,
                'invoices' => collect(),
            ]);
        }

        $contractIds = Contract::where('tenant_id', $tenant->id)
            ->pluck('id');

        $query = Invoice::query()
            ->whereIn('contract_id', $contractIds)
            ->orderByDesc('id');

        if (method_exists(Invoice::class, 'with')) {
            $query->with(['contract']);
        }

        $invoices = $query->get();

        if (Schema::hasTable('payments') && class_exists(Payment::class)) {
            $latestPayments = Payment::whereIn('invoice_id', $invoices->pluck('id'))
                ->orderByDesc('id')
                ->get()
                ->groupBy('invoice_id')
                ->map(function ($items) {
                    return $items->first();
                });

            $invoices->transform(function ($invoice) use ($latestPayments) {
                $invoice->latest_payment = $latestPayments[$invoice->id] ?? null;
                return $invoice;
            });
        }

        return view('tenant.bills.index', compact('tenant', 'invoices'));
    }

    public function view(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        if (!$invoice->invoice_file) {
            abort(404, 'Chưa có file hóa đơn.');
        }

        $relative = str_replace('storage/', '', $invoice->invoice_file);

        if (!Storage::disk('public')->exists($relative)) {
            abort(404, 'File hóa đơn không tồn tại.');
        }

        $path = Storage::disk('public')->path($relative);

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
        ]);
    }

    public function download(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        if (!$invoice->invoice_file) {
            abort(404, 'Chưa có file hóa đơn.');
        }

        $relative = str_replace('storage/', '', $invoice->invoice_file);

        if (!Storage::disk('public')->exists($relative)) {
            abort(404, 'File hóa đơn không tồn tại.');
        }

        $path = Storage::disk('public')->path($relative);

        return response()->download($path, basename($path), [
            'Content-Type' => 'application/pdf',
        ]);
    }

    private function authorizeInvoice(Invoice $invoice): void
    {
        $tenant = Tenant::where('user_id', auth()->id())->firstOrFail();

        $invoice->loadMissing('contract');

        if (!$invoice->contract) {
            abort(404, 'Hóa đơn chưa liên kết với hợp đồng.');
        }

        if ((int) $invoice->contract->tenant_id !== (int) $tenant->id) {
            abort(403, 'Bạn không có quyền xem hóa đơn này.');
        }
    }
}