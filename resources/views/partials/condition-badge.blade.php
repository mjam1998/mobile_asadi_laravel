@php
    $conditionValue = $condition instanceof \App\Enums\ProductCondition
        ? $condition
        : \App\Enums\ProductCondition::tryFrom((string) $condition);
@endphp
@if($conditionValue)
    @if(($variant ?? 'front') === 'admin')
        <span class="badge bg-{{ $conditionValue->adminColor() }}">{{ $conditionValue->label() }}</span>
    @else
        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[10px] font-black leading-none shadow-sm {{ $conditionValue->frontClasses() }}">{{ $conditionValue->label() }}</span>
    @endif
@endif
