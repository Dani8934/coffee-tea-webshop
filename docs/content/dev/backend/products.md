---
title: Termékek és útvonalak
description: routes/api.php, ProductController, ProductPackageController és CategoryController.
---

Érintett fájlok:
* `backend/routes/api.php`
* `backend/app/Http/Controllers/ProductController.php`
* `backend/app/Http/Controllers/ProductPackageController.php`
* `backend/app/Http/Controllers/CategoryController.php`
* `backend/app/Providers/AppServiceProvider.php`

---

## `routes/api.php`

A végpontok `Route::apiResource`-szal vannak definiálva, ahol az olvasási műveletek (`index`, `show`) nyilvánosak, az írási műveletek (`store`, `update`, `destroy`) pedig `['auth:sanctum', 'admin']` middleware-rel védettek:

```php
Route::apiResource('products', ProductController::class)
    ->only(['index', 'show'])
    ->whereNumber('product');

Route::apiResource('products', ProductController::class)
    ->except(['index', 'show'])
    ->whereNumber('product')
    ->middleware(['auth:sanctum', 'admin']);

Route::apiResource('products.packages', ProductPackageController::class)
    ->shallow()
    ->only(['store', 'update', 'destroy'])
    ->whereNumber(['product', 'package'])
    ->middleware(['auth:sanctum', 'admin']);
```

### Mit csinál a `->shallow()`?

Beágyazott resource-nál (`products.packages`) lerövidíti azokat a végpontokat, ahol a `{package}` ID már önmagában egyedi:
* Létrehozás: `POST /api/products/{product}/packages` *(kell a szülő termék ID)*
* Módosítás: `PUT /api/packages/{package}`
* Törlés: `DELETE /api/packages/{package}`

---

## `ProductController.php`

* **`index()`:** lekéri az összes terméket eager-loadolt `category` és `packages` relációval (`Product::with(['category', 'packages'])->get()`), `ProductResource::collection()` formában.
* **`show(Product $product)`:** egy termék részletes adatait adja vissza (`$product->load(['category', 'packages'])`).
* **`store(StoreProductRequest $request)`:** új terméket hoz létre (`Product::create($data)->refresh()`), majd visszaadja a `ProductResource`-t.
* **`update(UpdateProductRequest $request, Product $product)`:** módosítja a termék alapadatait.
* **`destroy(Product $product)`:** törli a terméket (`204 No Content`). Ha a termék kiszerelése már szerepel rendelésben, az adatbázis `restrict` megszorítása megakadályozza a törlést.

---

## `ProductPackageController.php`

* **`store(StoreProductPackageRequest $request, Product $product)`:** `$product->packages()->create($data)` – új kiszerelést ad egy termékhez (`size`, `price`, `stock`).
* **`update(UpdateProductPackageRequest $request, ProductPackage $package)`:** módosítja egy kiszerelés méretét, árát vagy készletét.
* **`destroy(ProductPackage $package)`:** törli a kiszerelést (`204 No Content`).

---

## `CategoryController.php`

* **`index()`:** `Category::withCount('products')->get()` – a kategóriák mellett visszaadja a hozzájuk tartozó termékek darabszámát (`products_count`), amit a főoldali `CategoryTiles.vue` jelenít meg.
* **`store()` / `update()` / `destroy()`:** adminisztrátori kategóriakezelés.

---

## `AppServiceProvider.php`

```php
public function boot(): void
{
    Model::shouldBeStrict();
}
```

A `Model::shouldBeStrict()` három ellenőrzést kapcsol be fejlesztés közben:
1. **Tiltja a lusta betöltést (lazy loading):** kivételt dob, ha egy relációt elfelejtettünk `with()` / `load()` hívással betölteni (N+1 hiba ellen).
2. **Tiltja a csendben eldobott mezőket:** hibát dob, ha nem `#[Fillable]` mezőt próbálunk `create()`/`update()`-tel menteni.
3. **Tiltja a hiányzó attribútumok olvasását:** hibát dob, ha olyan oszlopot olvasunk egy modellből, ami nem lett lekérve az adatbázisból.
