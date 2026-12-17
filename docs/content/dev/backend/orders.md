---
title: Rendelések
description: Order modell, tranzakciós készletkezelés (lockForUpdate) és státuszváltás.
---

A rendeléskezelés logikája az alábbi fájlokban található:
* `backend/app/Models/Order.php` és `OrderItem.php`
* `backend/app/Http/Controllers/OrderController.php`
* `backend/app/Http/Requests/StoreOrderRequest.php` és `UpdateOrderRequest.php`
* `backend/app/Http/Resources/OrderResource.php` és `OrderItemResource.php`

---

## Konstansok (`Order.php`)

```php
public const FREE_SHIPPING_FROM = 15000;
public const SHIPPING_FEE = 1490;

public const STATUS_PROCESSING = 'feldolgozás alatt';
public const STATUS_SHIPPING = 'szállítás alatt';
public const STATUS_DELIVERED = 'kézbesítve';
public const STATUS_CANCELLED = 'lemondva';

public const STATUSES = [
    self::STATUS_PROCESSING,
    self::STATUS_SHIPPING,
    self::STATUS_DELIVERED,
    self::STATUS_CANCELLED,
];
```

* **`FREE_SHIPPING_FROM` / `SHIPPING_FEE`:** 15 000 Ft-tól ingyenes a szállítás, alatta 1 490 Ft.
* **`STATUSES`:** az `UpdateOrderRequest` ezt a listát használja a `Rule::in(Order::STATUSES)` validációhoz.

---

## Metódusok (`OrderController.php`)

### `index(Request $request)`

Lekéri a rendeléseket a bejelentkezett felhasználó szerepköre alapján.

```php
public function index(Request $request)
{
    $query = $request->user()->role === 'admin'
        ? Order::query()
        : $request->user()->orders();

    return OrderResource::collection(
        $query->with(['user', 'items.package.product'])->latest()->get()
    );
}
```

* **Vásárló (`customer`):** csak a saját rendeléseit kapja meg (`$request->user()->orders()`).
* **Admin (`admin`):** az összes felhasználó összes rendelését látja (`Order::query()`).
* **Eager loading:** a `with(['user', 'items.package.product'])` megelőzi az N+1 lekérdezéseket, a `latest()` pedig a legfrissebb rendeléseket teszi előre.

---

### `show(Request $request, Order $order)`

Egy konkrét rendelés adatait adja vissza.

```php
public function show(Request $request, Order $order)
{
    abort_if(
        $request->user()->role !== 'admin' && $order->user_id !== $request->user()->id,
        403
    );

    return new OrderResource($order->load(['user', 'items.package.product']));
}
```

* Ha nem admin és nem saját rendelésről van szó, `403 Forbidden` hibát dob.

---

### `store(StoreOrderRequest $request)`

Új rendelést hoz létre tranzakcióban, sorzárolt készletellenőrzéssel és szerveroldali árszámítással.

```php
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
```

#### Működési elv lépésről lépésre:

1. **Validáció (`StoreOrderRequest`):** ellenőrzi, hogy `shipping_address` megvan-e, `items` nem üres tömb-e, és minden `package_id` létezik-e és egyedi-e (`distinct`, `exists:product_packages,id`).
2. **Tranzakció (`DB::transaction`):** ha bármelyik tételnél kevés a készlet, az egész művelet visszagördül (egyik korábbi tétel készlete sem csökken).
3. **Sor zárolása (`lockForUpdate()`):** megakadályozza, hogy két párhuzamos rendelés egyszerre adja el az utolsó darabot.
4. **Szerveroldali ár és szállítási díj:** a backend kizárólag a `product_packages.price` mezőből számol, és elmenti `unit_price`-ként az `order_items` táblába.
5. **Válasz:** `201 Created` státusszal visszaadja a létrehozott `OrderResource`-t.

---

### `updateStatus(UpdateOrderRequest $request, Order $order)`

Csak admin által hívható (`PUT /api/orders/{order}/status`).

```php
public function updateStatus(UpdateOrderRequest $request, Order $order)
{
    $order->update($request->validated());

    return new OrderResource($order->load(['user', 'items.package.product']));
}
```

* **`UpdateOrderRequest`:** ellenőrzi, hogy a `status` benne van-e az `Order::STATUSES` tömbben.
* **Visszatérési érték:** a frissített `OrderResource`.
