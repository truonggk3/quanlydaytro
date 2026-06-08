@extends('tenant.layout')

@section('title', 'Hợp đồng của tôi')
@section('page_title', 'Hợp đồng của tôi')

@section('content')
<style>
    .contract-card {
        animation: slideUp .35s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }
</style>

<div class="max-w-7xl mx-auto px-4 py-8">

    <div class="mb-8">
        <h2 class="text-3xl font-black text-slate-800">
            Hợp đồng của tôi
        </h2>

        <p class="text-slate-500 text-sm mt-2">
            Danh sách hợp đồng thuê phòng đang gắn với tài khoản của bạn.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 px-5 py-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-sm">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 px-5 py-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            <div class="mb-2 font-bold">Vui lòng kiểm tra lại:</div>
            <ul class="list-disc ml-5 space-y-1 font-semibold">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(isset($contracts) && $contracts->count() > 0)

        <div class="bg-white rounded-[2rem] shadow-xl border border-slate-100 overflow-hidden contract-card">

            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px]">
                    <thead>
                        <tr class="bg-slate-900 text-white text-left">
                            <th class="px-5 py-4 text-sm font-black">Mã HĐ</th>
                            <th class="px-5 py-4 text-sm font-black">Phòng</th>
                            <th class="px-5 py-4 text-sm font-black">Ngày bắt đầu</th>
                            <th class="px-5 py-4 text-sm font-black">Ngày kết thúc</th>
                            <th class="px-5 py-4 text-sm font-black">Giá thuê</th>
                            <th class="px-5 py-4 text-sm font-black">Tiền cọc</th>
                            <th class="px-5 py-4 text-sm font-black">Trạng thái</th>
                            <th class="px-5 py-4 text-sm font-black text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($contracts as $contract)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-bold text-slate-700">
                                    #{{ $contract->id }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-black text-slate-800">
                                        {{ optional($contract->room)->room_code ?? 'Chưa có phòng' }}
                                    </div>

                                    @if(optional($contract->room)->name)
                                        <div class="text-xs text-slate-400 font-semibold mt-1">
                                            {{ $contract->room->name }}
                                        </div>
                                    @endif
                                </td>

                                <td class="px-5 py-4 font-semibold text-slate-600">
                                    {{ $contract->start_date ? \Carbon\Carbon::parse($contract->start_date)->format('d/m/Y') : '---' }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-slate-600">
                                    {{ $contract->end_date ? \Carbon\Carbon::parse($contract->end_date)->format('d/m/Y') : '---' }}
                                </td>

                                <td class="px-5 py-4 font-black text-slate-800">
                                    {{ number_format($contract->price ?? 0, 0, ',', '.') }} VNĐ
                                </td>

                                <td class="px-5 py-4 font-black text-slate-800">
                                    {{ number_format($contract->deposit ?? 0, 0, ',', '.') }} VNĐ
                                </td>

                                <td class="px-5 py-4">
                                    @if($contract->status === 'active')
                                        <span class="status-badge bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Đang hiệu lực
                                        </span>
                                    @elseif($contract->status === 'pending')
                                        <span class="status-badge bg-amber-50 text-amber-700 border border-amber-200">
                                            Chờ xử lý
                                        </span>
                                    @elseif($contract->status === 'expired')
                                        <span class="status-badge bg-slate-100 text-slate-600 border border-slate-200">
                                            Hết hạn
                                        </span>
                                    @elseif($contract->status === 'cancelled')
                                        <span class="status-badge bg-rose-50 text-rose-700 border border-rose-200">
                                            Đã hủy
                                        </span>
                                    @else
                                        <span class="status-badge bg-slate-100 text-slate-600 border border-slate-200">
                                            {{ $contract->status ?? 'Không rõ' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex flex-col items-center gap-2">

                                        <a href="{{ route('tenant.contracts.view', $contract->id) }}"
                                           target="_blank"
                                           class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-indigo-600 text-white font-black text-sm hover:bg-indigo-700 transition">
                                            Xem hợp đồng
                                        </a>

                                        @if($contract->status === 'active')
                                            <form action="{{ route('tenant.contracts.renew', $contract->id) }}"
                                                  method="POST"
                                                  class="flex flex-wrap items-center justify-center gap-2">
                                                @csrf

                                                <input type="date"
                                                       name="end_date"
                                                       value="{{ $contract->end_date ? \Carbon\Carbon::parse($contract->end_date)->format('Y-m-d') : '' }}"
                                                       class="px-3 py-2 border-2 border-slate-200 rounded-xl text-sm font-bold outline-none focus:border-indigo-500">

                                                <button type="submit"
                                                        class="px-4 py-2 rounded-xl bg-emerald-600 text-white font-black text-sm hover:bg-emerald-700 transition">
                                                    Gia hạn
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

    @else

        <div class="bg-white rounded-[2rem] shadow-xl border border-slate-100 p-10 text-center contract-card">
            <div class="w-20 h-20 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-4xl mb-5">
                📄
            </div>

            <h3 class="text-2xl font-black text-slate-800">
                Chưa có hợp đồng
            </h3>

            <p class="text-slate-500 mt-3 max-w-md mx-auto">
                Hiện tại tài khoản của bạn chưa được gắn với hợp đồng thuê phòng nào.
            </p>
        </div>

    @endif

</div>
@endsection