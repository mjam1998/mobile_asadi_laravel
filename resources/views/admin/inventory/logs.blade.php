@extends('admin.layout.master')

@section('content')
    <div class="profile-content">
        <div class="profile-section active">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h3 class="section-title mb-0">
                    <i class="bi bi-clock-history"></i> لاگ افزایش و کاهش موجودی
                </h3>
                <a href="{{ route('admin.inventory.index') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-boxes"></i> مدیریت موجودی
                </a>
            </div>

            <form method="GET" action="{{ route('admin.inventory.logs') }}" class="row g-2 mb-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" value="{{ $search }}"
                           placeholder="جستجو بر اساس نام یا کد محصول...">
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select">
                        <option value="">همه تغییرات</option>
                        <option value="increase" {{ $type === 'increase' ? 'selected' : '' }}>افزایش</option>
                        <option value="decrease" {{ $type === 'decrease' ? 'selected' : '' }}>کاهش</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">فیلتر</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead>
                    <tr>
                        <th class="text-center">تاریخ</th>
                        <th class="text-center">محصول</th>
                        <th class="text-center">زیرمحصول</th>
                        <th class="text-center">نوع</th>
                        <th class="text-center">مقدار</th>
                        <th class="text-center">موجودی قبل ← بعد</th>
                        <th class="text-center">دلیل</th>
                        <th class="text-center">سفارش</th>
                        <th class="text-center">کاربر</th>
                        <th class="text-center">توضیحات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-center text-nowrap">
                                {{ \Morilog\Jalali\Jalalian::fromDateTime($log->created_at)->format('Y/m/d H:i') }}
                            </td>
                            <td>
                                {{ $log->product?->name ?? '-' }}
                                <div class="small text-muted">{{ $log->product?->code }}</div>
                            </td>
                            <td class="text-center">{{ $log->subProduct?->name ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $log->typeColor() }}">{{ $log->typeLabel() }}</span>
                            </td>
                            <td class="text-center">{{ number_format($log->quantity) }}</td>
                            <td class="text-center text-nowrap">
                                {{ $log->stock_before ?? '-' }} ← {{ $log->stock_after ?? '-' }}
                            </td>
                            <td class="text-center">{{ $log->reasonLabel() }}</td>
                            <td class="text-center">
                                @if($log->order)
                                    <a href="{{ route('admin.order.show', $log->order->id) }}">{{ $log->order->code }}</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">{{ $log->user?->name ?? '-' }}</td>
                            <td>{{ $log->note ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">لاگی ثبت نشده است</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $logs->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
