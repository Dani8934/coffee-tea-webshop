<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\ProductPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->role === 'admin'
            ? Order::query()
            : $request->user()->orders();

        return OrderResource::collection(
            $query->with(['user', 'items.package.product'])->latest()->get()
        );
    }

    public function show(Request $request, Order $order)
    {
        abort_if(
            $request->user()->role !== 'admin' && $order->user_id !== $request->user()->id,
            403
        );

        return new OrderResource($order->load(['user', 'items.package.product']));
    }

    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();

        $order = DB::transaction(function () use ($request, $data) {
            $subtotal = 0;
            $orderItems = [];

            foreach ($data['items'] as $item) {
                $package = ProductPackage::with('product')
                    ->lockForUpdate()
                    ->findOrFail($item['package_id']);

                if ($package->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Nincs elég készlet: {$package->product->name} ({$package->size}) – elérhető: {$package->stock} db.",
                    ]);
                }

                $package->decrement('stock', $item['quantity']);
                $subtotal += $package->price * $item['quantity'];

                $orderItems[] = [
                    'package_id' => $package->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $package->price,
                ];
            }

            $shippingCost = $subtotal >= Order::FREE_SHIPPING_FROM ? 0 : Order::SHIPPING_FEE;

            $order = $request->user()->orders()->create([
                'status' => Order::STATUS_PROCESSING,
                'shipping_address' => $data['shipping_address'],
                'shipping_cost' => $shippingCost,
                'total_price' => $subtotal + $shippingCost,
            ]);

            $order->items()->createMany($orderItems);

            return $order;
        });

        return new OrderResource($order->load(['user', 'items.package.product']));
    }

    public function updateStatus(UpdateOrderRequest $request, Order $order)
    {
        $order->update($request->validated());

        return new OrderResource($order->load(['user', 'items.package.product']));
    }
}
