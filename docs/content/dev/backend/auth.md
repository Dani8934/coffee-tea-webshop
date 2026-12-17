---
title: Hitelesítés
description: Laravel Sanctum tokenek, AuthController, EnsureUserIsAdmin middleware és validáció.
---

A hitelesítést a **Laravel Sanctum** token alapú rendszere végzi. Az érintett fájlok:
* `backend/app/Http/Controllers/AuthController.php`
* `backend/app/Http/Middleware/EnsureUserIsAdmin.php`
* `backend/app/Http/Requests/RegisterRequest.php` és `LoginRequest.php`
* `backend/app/Http/Resources/UserResource.php`
* `backend/bootstrap/app.php`

---

## `AuthController.php`

### `register(RegisterRequest $request)`

Új felhasználót hoz létre, majd rögtön kiad hozzá egy Sanctum API tokent.

```php
public function register(RegisterRequest $request)
{
    $user = User::create($request->validated())->refresh();

    return response()->json([
        'user' => new UserResource($user),
        'token' => $user->createToken('main')->plainTextToken,
    ], 201);
}
```

#### Működési elv lépésről lépésre:

1. **Validáció (`RegisterRequest`):** ellenőrzi a `name` (`max:100`), `email` (`email`, `max:150`, `unique:users,email`) és `password` (`min:8`, `confirmed`) mezőket.
2. **Mentés és `refresh()`:** a `User` modell `password => 'hashed'` castja automatikusan hash-eli a jelszót, a `role` mező pedig az adatbázis alapértékét (`customer`) kapja. A `->refresh()` betölti az adatbázisból a `role` értéket, hogy a `Model::shouldBeStrict()` mellett se dobjon hibát a `UserResource`.
3. **Token generálás:** a `HasApiTokens` trait `createToken('main')->plainTextToken` metódusa elmenti a tokent a `personal_access_tokens` táblába.
4. **Válasz:** `201 Created` státusszal visszaadja a `user` objektumot és a tokent.

> A `role` mező szándékosan **nincs** a `User` `#[Fillable(['name', 'email', 'password'])]` listájában, így regisztrációkor senki nem tudja magát adminná állítani.

---

### `login(LoginRequest $request)`

Ellenőrzi a megadott e-mail címet és jelszót, sikeres belépéskor új Sanctum tokent ad vissza.

```php
public function login(LoginRequest $request)
{
    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => 'Hibás email vagy jelszó.',
        ]);
    }

    return response()->json([
        'user' => new UserResource($user),
        'token' => $user->createToken('main')->plainTextToken,
    ]);
}
```

#### Működési elv lépésről lépésre:

1. **Felhasználó keresése:** lekéri a rekordot `email` alapján.
2. **Jelszó ellenőrzés:** a `Hash::check()` összehasonlítja a kapott jelszót a tárolt hash-sel. Hiba esetén `422`-es `ValidationException`-t dob.
3. **Válasz:** `200 OK` státusszal visszaadja a `UserResource`-t és az új tokent.

---

### `logout(Request $request)`

Törli a kéréshez használt aktuális tokent.

```php
public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return response()->noContent();
}
```

* **Middleware:** `auth:sanctum`
* **Visszatérési érték:** `204 No Content`. A törölt token ezután már `401 Unauthorized` választ ad.

---

## `EnsureUserIsAdmin.php`

Egyedi middleware, amely az adminisztrátori végpontokat védi.

```php
public function handle(Request $request, Closure $next): Response
{
    abort_if($request->user()?->role !== 'admin', 403, 'Ehhez admin jogosultság szükséges.');

    return $next($request);
}
```

#### Működési elv:
1. A `bootstrap/app.php` fájlban `'admin'` alias néven van regisztrálva.
2. Mindig az `auth:sanctum` után fut (`->middleware(['auth:sanctum', 'admin'])`).
3. Ha a bejelentkezett felhasználó `role` mezője nem `'admin'`, azonnal megszakítja a kérést `403 Forbidden` JSON válasszal.

---

## `UserResource.php`

Kizárólag a biztonságos, frontend számára szükséges mezőket adja vissza:

```php
return [
    'id' => $this->id,
    'name' => $this->name,
    'email' => $this->email,
    'role' => $this->role,
];
```
