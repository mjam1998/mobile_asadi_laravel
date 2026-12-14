<div>
    {{-- جستجو --}}
    <div class="row mb-3 g-2">
        <div class="col-12 col-md-8">
            <input type="text"
                   wire:model.defer="searchInput"
                   wire:keydown.enter="applySearch"
                   class="form-control"
                   placeholder="جستجو بر اساس نام">
        </div>
        <div class="col-6 col-md-2">
            <button wire:click="applySearch" class="btn btn-primary w-100">
                جستجو
            </button>
        </div>
        <div class="col-6 col-md-2">
            <a href="{{route('admin.super-category.create',['mega_category'=>$megaCategoryId])}}" class="btn btn-primary w-100" style="background-color: #0e9f6e;color: white;">افزودن</a>
        </div>
    </div>

    {{-- جدول --}}
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead>
            <tr>

                <th class="text-center">نام</th>

                <th class="text-center">وضعیت</th>
                <th class="text-center">عملیات</th>
            </tr>
            </thead>

            <tbody>
            @forelse($superCategories as $superCategory)
                <tr>

                    <td title="{{ $superCategory->name }}">
                        {{ \Illuminate\Support\Str::limit( $superCategory->name, 25) }}
                    </td>

                    <td class="text-center">
                        @if($superCategory->is_active)
                            <span class="badge bg-success">فعال</span>
                        @else
                            <span class="badge bg-secondary">غیرفعال</span>
                        @endif
                    </td>
                    <td class="text">
                        <div class="dropdown position-static">
                            <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" data-bs-boundary="viewport">
                                عملیات  <i class="bi bi-three-dots-vertical"></i>
                            </button>

                            <ul class="dropdown-menu">


                                <li>
                                    <a href="{{route('admin.super-category.edit',['super_category'=>$superCategory])}}" class="dropdown-item" >
                                        <i class="bi bi-pencil me-2"></i> ویرایش
                                    </a>
                                </li>
                                <li>
                                    <a href="{{route('admin.primary-category.index',['super_category'=>$superCategory])}}" class="dropdown-item" >
                                        <i class="bi bi-list-ul"></i>  دسته بندی های زیر شاخه
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item {{ $superCategory->is_active ? 'text-warning' : 'text-success' }}"
                                       href="#"
                                       onclick="toggleActiveStatus('{{ route('admin.super-category.toggle-active', ['super_category'=>$superCategory]) }}', 'toggle-active-form-{{ $superCategory->id }}', {{ $superCategory->is_active ? 'true' : 'false' }})">
                                        <i class="bi {{ $superCategory->is_active ? 'bi-pause-circle' : 'bi-play-circle' }} me-2"></i>
                                        {{ $superCategory->is_active ? 'غیرفعال کردن' : 'فعال کردن' }}
                                    </a>
                                    <form id="toggle-active-form-{{ $superCategory->id }}"
                                          action="{{ route('admin.super-category.toggle-active', ['super_category'=>$superCategory]) }}"
                                          method="POST"
                                          style="display:none;">
                                        @csrf
                                    </form>
                                </li>

                                <li>
                                    <a class="dropdown-item text-danger"
                                       href="#"
                                       onclick="cancelArticle('{{ route('admin.super-category.delete', ['super_category'=>$superCategory]) }}', 'cancel-article-form-{{ $superCategory->id }}')">
                                        <i class="bi bi-trash me-2"></i> حذف
                                    </a>
                                    <form id="cancel-article-form-{{ $superCategory->id }}"
                                          action="{{ route('admin.super-category.delete', ['super_category'=>$superCategory]) }}"
                                          method="POST"
                                          style="display:none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </li>

                            </ul>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        دسته بندی یافت نشد
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- صفحه‌بندی --}}
    <div class="mt-3">
        {{ $superCategories->links() }}
    </div>
</div>

@push('scripts')
    <script>
        function cancelArticle(url, formId) {
            Swal.fire({
                title: 'آیا مطمئن هستید؟',
                text: 'این عملیات قابل بازگشت نیست! با حذف این دسته بندی تمام دسته بندی های زیر شاخه و محصولات مرتبط حذف خواهد شد!!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'بله، حذف شود',
                cancelButtonText: 'خیر'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById(formId);
                    form.action = url;
                    form.submit();
                }
            });
        }

        function toggleActiveStatus(url, formId, isActive) {
            Swal.fire({
                title: isActive ? 'غیرفعال کردن دسته بندی؟' : 'فعال کردن دسته بندی؟',
                text: isActive
                    ? 'با غیرفعال کردن این دسته بندی، تمام دسته بندی‌های زیرمجموعه و محصولات آن نیز غیرفعال می‌شوند.'
                    : 'با فعال کردن این دسته بندی، تمام دسته بندی‌های زیرمجموعه و محصولات آن نیز فعال می‌شوند.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: isActive ? '#d33' : '#0e9f6e',
                cancelButtonColor: '#3085d6',
                confirmButtonText: isActive ? 'بله، غیرفعال شود' : 'بله، فعال شود',
                cancelButtonText: 'خیر'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById(formId);
                    form.action = url;
                    form.submit();
                }
            });
        }
    </script>

@endpush

