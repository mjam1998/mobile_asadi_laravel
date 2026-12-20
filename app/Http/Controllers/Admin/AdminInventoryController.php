<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\SubProduct;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class AdminInventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $products = Product::query()
            ->with(['category', 'subProducts' => fn ($q) => $q->orderBy('name')])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.inventory.index', compact('products', 'search'));
    }

    public function adjust(Request $request, InventoryService $inventory)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'sub_product_id' => 'nullable|exists:sub_products,id',
            'direction' => 'required|in:increase,decrease',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:500',
        ], [
            'product_id.required' => 'محصول الزامی است.',
            'product_id.exists' => 'محصول انتخاب شده معتبر نیست.',
            'sub_product_id.exists' => 'زیرمحصول انتخاب شده معتبر نیست.',
            'direction.required' => 'نوع تغییر موجودی الزامی است.',
            'direction.in' => 'نوع تغییر موجودی نامعتبر است.',
            'quantity.required' => 'مقدار تغییر الزامی است.',
            'quantity.integer' => 'مقدار تغییر باید عدد صحیح باشد.',
            'quantity.min' => 'مقدار تغییر باید حداقل ۱ باشد.',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $subProduct = ! empty($data['sub_product_id'])
            ? SubProduct::findOrFail($data['sub_product_id'])
            : null;

        $inventory->change(
            $product,
            $subProduct,
            $data['direction'],
            (int) $data['quantity'],
            InventoryLog::REASON_MANUAL_ADJUST,
            null,
            $data['note'] ?? null
        );

        return back()->with('success', 'موجودی با موفقیت به‌روزرسانی شد.');
    }

    public function logs(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $type = $request->get('type', '');

        $logs = InventoryLog::query()
            ->with(['product', 'subProduct', 'order', 'user'])
            ->when($search !== '', function ($q) use ($search) {
                $q->whereHas('product', function ($p) use ($search) {
                    $p->withTrashed()->where(function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
                });
            })
            ->when(in_array($type, [InventoryLog::TYPE_INCREASE, InventoryLog::TYPE_DECREASE], true), function ($q) use ($type) {
                $q->where('type', $type);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.inventory.logs', compact('logs', 'search', 'type'));
    }
}
