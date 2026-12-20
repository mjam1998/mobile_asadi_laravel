@extends('admin.layout.master')

@section('content')
    <div class="profile-content">
        <div class="profile-section active">
            <h3 class="section-title mb-4">
                <i class="bi bi-boxes"></i> مدیریت موجودی محصولات
            </h3>

            @if(session()->has('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="GET" action="{{ route('admin.inventory.index') }}" class="row g-2 mb-3">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control" value="{{ $search }}"
                           placeholder="جستجو بر اساس نام یا کد محصول...">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">جستجو</button>
                </div>
            </form>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted small">تعداد کل: {{ number_format($products->total()) }} محصول</span>
                <a href="{{ route('admin.inventory.logs') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-clock-history"></i> مشاهده لاگ افزایش/کاهش
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead>
                    <tr>
                        <th class="text-center">ردیف</th>
                        <th class="text-center">نام محصول</th>
                        <th class="text-center">کد</th>
                        <th class="text-center">دسته‌بندی</th>
                        <th class="text-center">موجودی</th>
                        <th class="text-center">عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($products as $product)
                        @php
                            $subProductsData = $product->subProducts->map(function ($sub) {
                                return [
                                    'id' => $sub->id,
                                    'name' => $sub->name,
                                    'code' => $sub->code,
                                    'count' => $sub->count,
                                ];
                            })->values();
                        @endphp
                        <tr>
                            <td class="text-center">{{ $products->firstItem() + $loop->index }}</td>
                            <td>{{ $product->name }}</td>
                            <td class="text-center">{{ $product->code }}</td>
                            <td class="text-center">{{ $product->category?->name ?? '-' }}</td>
                            <td class="text-center">
                                @if($product->subProducts->count())
                                    <div class="small text-muted mb-1">زیرمحصول‌ها:</div>
                                    @foreach($product->subProducts as $sub)
                                        <div class="small">
                                            {{ $sub->name }}: <strong>{{ $sub->count ?? 'ثبت نشده' }}</strong>
                                        </div>
                                    @endforeach
                                @else
                                    <strong>{{ $product->count ?? 'ثبت نشده' }}</strong>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button"
                                        class="btn btn-sm btn-primary adjust-btn"
                                        data-product-id="{{ $product->id }}"
                                        data-product-name="{{ $product->name }}"
                                        data-product-count="{{ $product->count }}"
                                        data-sub-products='@json($subProductsData)'>
                                    <i class="bi bi-arrow-left-right"></i> تغییر موجودی
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">محصولی یافت نشد</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <div class="modal fade" id="adjustModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('admin.inventory.adjust') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">تغییر موجودی: <span id="adjust-product-name"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="product_id" id="adjust-product-id">

                    <div class="mb-3" id="adjust-sub-product-wrapper" style="display:none;">
                        <label class="form-label">زیرمحصول</label>
                        <select name="sub_product_id" id="adjust-sub-product" class="form-select">
                            <option value="">خود محصول (بدون زیرمحصول)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">نوع تغییر</label>
                        <select name="direction" class="form-select" required>
                            <option value="increase">افزایش موجودی</option>
                            <option value="decrease">کاهش موجودی</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">مقدار</label>
                        <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">توضیحات</label>
                        <textarea name="note" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">ثبت تغییر</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('adjustModal');
            const modal = new bootstrap.Modal(modalElement);
            const subWrapper = document.getElementById('adjust-sub-product-wrapper');
            const subSelect = document.getElementById('adjust-sub-product');

            document.querySelectorAll('.adjust-btn').forEach(function (button) {
                button.addEventListener('click', function () {
                    document.getElementById('adjust-product-id').value = button.dataset.productId;
                    document.getElementById('adjust-product-name').textContent = button.dataset.productName;

                    const subProducts = JSON.parse(button.dataset.subProducts || '[]');
                    subSelect.innerHTML = '<option value="">خود محصول (بدون زیرمحصول)</option>';

                    subProducts.forEach(function (sub) {
                        const option = document.createElement('option');
                        option.value = sub.id;
                        option.textContent = sub.name + (sub.code ? ' (' + sub.code + ')' : '') +
                            ' - موجودی: ' + (sub.count ?? 'ثبت نشده');
                        subSelect.appendChild(option);
                    });

                    subWrapper.style.display = subProducts.length ? 'block' : 'none';
                    modal.show();
                });
            });
        });
    </script>
@endpush
