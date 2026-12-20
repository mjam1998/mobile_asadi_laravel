<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Http\Controllers\Controller;
use App\Models\InventoryLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SubProduct;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminInPersonSaleController extends Controller
{
    public function index()
    {
        return view('admin.in-person-sale.index');
    }

    public function searchProducts(Request $request)
    {
        $query = trim((string) $request->get('q', ''));

        $products = Product::query()
            ->with(['category', 'subProducts' => fn ($q) => $q->orderBy('name')])
            ->when($query !== '', function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('name', 'like', "%{$query}%")
                        ->orWhere('code', 'like', "%{$query}%")
                        ->orWhereHas('subProducts', function ($s) use ($query) {
                            $s->where('name', 'like', "%{$query}%")
                                ->orWhere('code', 'like', "%{$query}%");
                        });
                });
            })
            ->orderBy('name')
            ->limit(20)
            ->get();

        return response()->json($products->map(function (Product $product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'code' => $product->code,
                'price' => (float) ($product->price ?? 0),
                'discount' => (float) ($product->discount ?? 0),
                'count' => $product->count,
                'has_sub_product' => (bool) $product->has_sub_product,
                'category' => $product->category?->name,
                'sub_products' => $product->subProducts->map(function (SubProduct $sub) {
                    return [
                        'id' => $sub->id,
                        'name' => $sub->name,
                        'code' => $sub->code,
                        'price' => (float) ($sub->price ?? 0),
                        'discount' => (float) ($sub->discount ?? 0),
                        'count' => $sub->count,
                    ];
                })->values(),
            ];
        })->values());
    }

    public function store(Request $request, InventoryService $inventory)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'nullable|string|max:15',
            'note' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.sub_product_id' => 'nullable|exists:sub_products,id',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
            'items.*.quantity' => 'required|integer|min:1',
        ], [
            'name.required' => 'نام مشتری الزامی است.',
            'items.required' => 'حداقل یک محصول باید انتخاب شود.',
            'items.min' => 'حداقل یک محصول باید انتخاب شود.',
            'items.*.product_id.required' => 'انتخاب محصول الزامی است.',
            'items.*.product_id.exists' => 'محصول انتخاب شده معتبر نیست.',
            'items.*.sub_product_id.exists' => 'زیرمحصول انتخاب شده معتبر نیست.',
            'items.*.price.required' => 'قیمت محصول الزامی است.',
            'items.*.price.numeric' => 'قیمت باید عددی باشد.',
            'items.*.price.min' => 'قیمت نمی‌تواند منفی باشد.',
            'items.*.discount.numeric' => 'تخفیف باید عددی باشد.',
            'items.*.discount.min' => 'تخفیف نمی‌تواند منفی باشد.',
            'items.*.quantity.required' => 'تعداد الزامی است.',
            'items.*.quantity.integer' => 'تعداد باید عدد صحیح باشد.',
            'items.*.quantity.min' => 'تعداد باید حداقل ۱ باشد.',
        ]);

        $isPaid = $request->boolean('is_paid');

        $order = DB::transaction(function () use ($data, $isPaid, $inventory) {
            $totalAmount = 0;
            $payAmount = 0;

            foreach ($data['items'] as $item) {
                $discount = (float) ($item['discount'] ?? 0);
                $totalAmount += $item['price'] * $item['quantity'];
                $payAmount += max(0, $item['price'] - $discount) * $item['quantity'];
            }

            do {
                $code = strtoupper(Str::random(8));
            } while (Order::where('code', $code)->exists());

            $order = Order::create([
                'code' => $code,
                'type' => OrderType::InPerson,
                'status' => OrderStatus::Sent,
                'send_method_id' => null,
                'admin_id' => auth()->id(),
                'name' => $data['name'],
                'mobile' => $data['mobile'] ?? '',
                'total_amount' => $totalAmount,
                'pay_amount' => $payAmount,
                'state' => null,
                'city' => null,
                'address' => null,
                'postal_code' => null,
                'note' => $data['note'] ?? null,
                'is_paid' => $isPaid,
                'paid_at' => $isPaid ? now() : null,
            ]);

            foreach ($data['items'] as $item) {
                $product = Product::withTrashed()->find($item['product_id']);
                $subProduct = ! empty($item['sub_product_id'])
                    ? SubProduct::withTrashed()->find($item['sub_product_id'])
                    : null;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'sub_product_id' => $subProduct?->id,
                    'price' => $item['price'],
                    'discount' => $item['discount'] ?? 0,
                    'quantity' => $item['quantity'],
                    'condition' => $product->condition?->value,
                ]);

                $inventory->change(
                    $product,
                    $subProduct,
                    InventoryLog::TYPE_DECREASE,
                    (int) $item['quantity'],
                    InventoryLog::REASON_IN_PERSON_SALE,
                    $order->id,
                    'فروش حضوری - سفارش ' . $order->code
                );
            }

            return $order;
        });

        return redirect()
            ->route('admin.in-person-sale.index')
            ->with('success', 'فروش حضوری با موفقیت ثبت شد. کد سفارش: ' . $order->code);
    }
}
