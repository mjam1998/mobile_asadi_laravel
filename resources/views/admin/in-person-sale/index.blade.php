@extends('admin.layout.master')

@section('content')
    <div class="profile-content">
        <div class="profile-section active">
            <h3 class="section-title mb-4">
                <i class="bi bi-shop"></i> ثبت فروش حضوری
            </h3>

            @if(session()->has('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>خطا در اطلاعات وارد شده:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.in-person-sale.store') }}" id="in-person-sale-form">
                @csrf

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label required">نام مشتری</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">شماره موبایل</label>
                        <input type="text" name="mobile" class="form-control" value="{{ old('mobile') }}" placeholder="09xxxxxxxxx">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label d-block">وضعیت پرداخت</label>
                        <input type="hidden" name="is_paid" value="0">
                        <div class="form-check mt-2">
                            <input type="checkbox" class="form-check-input" id="is_paid" name="is_paid" value="1" {{ old('is_paid', '1') == '1' ? 'checked' : '' }}>
                            <label for="is_paid" class="form-check-label">مبلغ دریافت شد</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="mb-0"><i class="bi bi-box-seam"></i> محصولات</h5>
                    <button type="button" class="btn btn-sm btn-success" id="add-item-btn">
                        <i class="bi bi-plus-lg"></i> افزودن محصول
                    </button>
                </div>

                <div id="items-container"></div>

                <div class="row g-3 mt-3">
                    <div class="col-md-12">
                        <label class="form-label">توضیحات</label>
                        <textarea name="note" class="form-control" rows="2">{{ old('note') }}</textarea>
                    </div>
                </div>

                <div class="alert alert-info mt-3 d-flex flex-wrap justify-content-between gap-2">
                    <span>جمع کل: <strong id="total-amount">0</strong> تومان</span>
                    <span>تخفیف: <strong id="total-discount">0</strong> تومان</span>
                    <span>مبلغ نهایی: <strong id="pay-amount">0</strong> تومان</span>
                </div>

                <button type="submit" class="btn btn-primary mt-2">
                    <i class="bi bi-check2"></i> ثبت فروش حضوری
                </button>
                <a href="{{ route('admin.order.index') }}" class="btn btn-secondary mt-2">
                    لیست سفارشات
                </a>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('items-container');
            const addBtn = document.getElementById('add-item-btn');
            const searchUrl = "{{ route('admin.in-person-sale.product-search') }}";
            let index = 0;
            const searchTimers = {};

            function formatNumber(value) {
                return Number(value || 0).toLocaleString('fa-IR');
            }

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function updateTotals() {
                let total = 0;
                let discountTotal = 0;

                container.querySelectorAll('.in-person-item').forEach(function (row) {
                    const price = parseFloat(row.querySelector('.price-input').value) || 0;
                    const discount = parseFloat(row.querySelector('.discount-input').value) || 0;
                    const quantity = parseInt(row.querySelector('.qty-input').value) || 0;

                    total += price * quantity;
                    discountTotal += discount * quantity;
                });

                document.getElementById('total-amount').textContent = formatNumber(total);
                document.getElementById('total-discount').textContent = formatNumber(discountTotal);
                document.getElementById('pay-amount').textContent = formatNumber(Math.max(0, total - discountTotal));
            }

            function addItem() {
                const i = index++;
                const row = document.createElement('div');
                row.className = 'in-person-item card mb-3 p-3';
                row.dataset.index = i;
                row.innerHTML = `
                    <div class="row g-2 align-items-end">
                        <div class="col-lg-4 col-md-6 position-relative">
                            <label class="form-label required">جستجوی محصول (نام یا کد)</label>
                            <input type="text" class="form-control product-search-input" placeholder="نام یا کد محصول را وارد کنید..." autocomplete="off">
                            <input type="hidden" name="items[${i}][product_id]" class="product-id-input">
                            <div class="list-group product-search-results shadow" style="position:absolute; z-index:2000; width:calc(100% - 24px); max-height:260px; overflow-y:auto; display:none;"></div>
                            <div class="small text-muted mt-1 product-stock-info"></div>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label class="form-label">زیرمحصول</label>
                            <select name="items[${i}][sub_product_id]" class="form-select sub-product-select">
                                <option value="">ندارد</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label required">قیمت (تومان)</label>
                            <input type="number" name="items[${i}][price]" class="form-control price-input" min="0" required>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label">تخفیف (تومان)</label>
                            <input type="number" name="items[${i}][discount]" class="form-control discount-input" min="0" value="0">
                        </div>
                        <div class="col-lg-1 col-md-2">
                            <label class="form-label required">تعداد</label>
                            <input type="number" name="items[${i}][quantity]" class="form-control qty-input" min="1" value="1" required>
                        </div>
                        <div class="col-lg-1 col-md-2">
                            <button type="button" class="btn btn-danger w-100 remove-item-btn" title="حذف">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>`;

                container.appendChild(row);
                updateTotals();
            }

            function selectProduct(row, product) {
                row._product = product;
                row.querySelector('.product-id-input').value = product.id;
                row.querySelector('.product-search-input').value = product.name + (product.code ? ' (' + product.code + ')' : '');

                const subSelect = row.querySelector('.sub-product-select');
                subSelect.innerHTML = '<option value="">ندارد</option>';

                (product.sub_products || []).forEach(function (sub) {
                    const option = document.createElement('option');
                    option.value = sub.id;
                    option.textContent = sub.name + (sub.code ? ' (' + sub.code + ')' : '');
                    option.dataset.price = sub.price;
                    option.dataset.discount = sub.discount || 0;
                    option.dataset.count = sub.count ?? '';
                    subSelect.appendChild(option);
                });

                const firstSub = product.sub_products && product.sub_products.length ? product.sub_products[0] : null;

                if (firstSub) {
                    subSelect.value = firstSub.id;
                    row.querySelector('.price-input').value = firstSub.price;
                    row.querySelector('.discount-input').value = firstSub.discount || 0;
                    row.querySelector('.product-stock-info').textContent = 'موجودی زیرمحصول: ' + (firstSub.count ?? 'ثبت نشده');
                } else {
                    row.querySelector('.price-input').value = product.price;
                    row.querySelector('.discount-input').value = product.discount || 0;
                    row.querySelector('.product-stock-info').textContent = 'موجودی محصول: ' + (product.count ?? 'ثبت نشده');
                }

                updateTotals();
            }

            container.addEventListener('input', function (e) {
                const target = e.target;

                if (target.classList.contains('product-search-input')) {
                    const row = target.closest('.in-person-item');
                    const resultsBox = row.querySelector('.product-search-results');
                    const query = target.value.trim();

                    clearTimeout(searchTimers[row.dataset.index]);

                    if (query.length < 1) {
                        resultsBox.style.display = 'none';
                        resultsBox.innerHTML = '';
                        return;
                    }

                    searchTimers[row.dataset.index] = setTimeout(function () {
                        fetch(searchUrl + '?q=' + encodeURIComponent(query), {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        })
                            .then(function (response) { return response.json(); })
                            .then(function (data) {
                                resultsBox.innerHTML = '';

                                if (!data.length) {
                                    resultsBox.innerHTML = '<div class="list-group-item text-muted">محصولی یافت نشد</div>';
                                    resultsBox.style.display = 'block';
                                    return;
                                }

                                data.forEach(function (product) {
                                    const button = document.createElement('button');
                                    button.type = 'button';
                                    button.className = 'list-group-item list-group-item-action';
                                    button.innerHTML =
                                        '<div class="fw-bold">' + escapeHtml(product.name) + '</div>' +
                                        '<div class="small text-muted">کد: ' + escapeHtml(product.code || '-') +
                                        ' | قیمت: ' + formatNumber(product.price) + ' تومان' +
                                        ' | موجودی: ' + escapeHtml(product.count ?? '-') + '</div>';

                                    button.addEventListener('click', function () {
                                        selectProduct(row, product);
                                        resultsBox.style.display = 'none';
                                    });

                                    resultsBox.appendChild(button);
                                });

                                resultsBox.style.display = 'block';
                            });
                    }, 300);
                }

                if (target.classList.contains('price-input') ||
                    target.classList.contains('discount-input') ||
                    target.classList.contains('qty-input')) {
                    updateTotals();
                }
            });

            container.addEventListener('change', function (e) {
                if (e.target.classList.contains('sub-product-select')) {
                    const row = e.target.closest('.in-person-item');
                    const option = e.target.options[e.target.selectedIndex];

                    if (e.target.value && option) {
                        row.querySelector('.price-input').value = option.dataset.price || 0;
                        row.querySelector('.discount-input').value = option.dataset.discount || 0;
                        row.querySelector('.product-stock-info').textContent = 'موجودی زیرمحصول: ' + (option.dataset.count || 'ثبت نشده');
                    } else if (row._product) {
                        row.querySelector('.price-input').value = row._product.price || 0;
                        row.querySelector('.discount-input').value = row._product.discount || 0;
                        row.querySelector('.product-stock-info').textContent = 'موجودی محصول: ' + (row._product.count ?? 'ثبت نشده');
                    }

                    updateTotals();
                }
            });

            container.addEventListener('click', function (e) {
                const removeBtn = e.target.closest('.remove-item-btn');

                if (removeBtn) {
                    removeBtn.closest('.in-person-item').remove();
                    if (!container.querySelector('.in-person-item')) {
                        addItem();
                    }
                    updateTotals();
                }
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('.in-person-item')) {
                    container.querySelectorAll('.product-search-results').forEach(function (box) {
                        box.style.display = 'none';
                    });
                }
            });

            addBtn.addEventListener('click', addItem);

            addItem();
        });
    </script>
@endpush
