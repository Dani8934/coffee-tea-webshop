---
title: HTTP kliens és Store-ok
description: Axios interceptor (http.mjs), AuthStore és CartStore.
---

A frontend adatkommunikációjáért és globális állapotáért három kulcsfájl felel:
* `frontend/src/utils/http.mjs`
* `frontend/src/stores/AuthStore.js`
* `frontend/src/stores/CartStore.js`

---

## `http.mjs`

Az alkalmazás központi Axios példánya. Minden komponens és store ezt az `api` objektumot használja a backend hívásához.

```javascript
export const api = axios.create({
    baseURL: import.meta.env.VITE_BACKEND_URL,
    headers: {
        "Accept": "application/json",
        "Content-Type": "application/json"
    }
})

api.interceptors.request.use((config) => {
    const { token } = useAuthStore();
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
})
```

### Működési elv lépésről lépésre:

1. **Alapbeállítások:** a `baseURL` a `VITE_BACKEND_URL` környezeti változóból jön, az `Accept` és `Content-Type` fejléc minden kérésnél `application/json`.
2. **Request interceptor:** mielőtt bármelyik `api.get/post/put/delete` elindul, kiolvassa az `AuthStore`-ból a `token`-t. Ha a felhasználó be van jelentkezve, automatikusan hozzáadja az `Authorization: Bearer <token>` fejlécet.

---

## `AuthStore.js`

A bejelentkezett felhasználó állapotát és a hitelesítési kéréseket kezelő Pinia store (`defineStore('auth', ...)`).

### Változók és computed értékek

* **`token`** (`ref(null)`): a Laravel Sanctum Bearer token.
* **`user`** (`ref(null)`): a bejelentkezett felhasználó objektuma (`{ id, name, email, role }`).
* **`isLoggedIn`** (`computed`): `true`, ha `token.value !== null`.
* **`isAdmin`** (`computed`): `true`, ha `user.value?.role === 'admin'`.

> A `{ persist: { pick: ['token', 'user'] } }` opció (`pinia-plugin-persistedstate`) elmenti a tokent és a felhasználót `localStorage`-ba, így oldalfrissítés (F5) után is megmarad a bejelentkezés.

### Metódusok

#### `login(credentials)`
```javascript
async function login(credentials) {
    const response = await api.post('/api/auth/login', credentials);
    token.value = response.data.token;
    user.value = response.data.user;
}
```
* **Paraméter:** `{ email, password }`
* **Működés:** elküldi a belépési adatokat, majd elmenti a kapott tokent és felhasználót.

#### `register(payload)`
```javascript
async function register(payload) {
    const response = await api.post('/api/auth/register', payload);
    token.value = response.data.token;
    user.value = response.data.user;
}
```
* **Paraméter:** `{ name, email, password, password_confirmation }`
* **Működés:** létrehozza a fiókot és azonnal be is lépteti a felhasználót.

#### `logout()`
```javascript
async function logout() {
    try {
        await api.post('/api/auth/logout');
    } catch {
    } finally {
        token.value = null;
        user.value = null;
    }
}
```
* **Működés:** meghívja a szerver `/api/auth/logout` végpontját (törli a tokent az adatbázisból), a `finally` blokkban pedig akkor is kiüríti a lokális állapotot, ha a token közben már lejárt (`401`).

---

## `CartStore.js`

A kosár tételeit kezelő Pinia store (`defineStore('cart', ...)`), `localStorage` mentéssel.

### Változók és computed értékek

* **`items`** (`ref([])`): a kosárban lévő tételek tömbje (`{ id, quantity, package: { id, size, price, stock }, product: { id, name, image, category } }`).
* **`count`** (`computed`): a kosárban lévő termékek összes darabszáma (ezt mutatja a `BaseHeader.vue`).
* **`subtotal`** (`computed`): a tételek részösszege (`quantity * package.price` összege).

### Metódusok

#### `addItem(product, pack, quantity = 1)`
1. Kiszámolja a felső korlátot (`limit = Math.min(pack.stock, 99)`).
2. Ellenőrzi, hogy a kiszerelés (`pack.id`) benne van-e már a kosárban, és a meglévő + új mennyiség nem lépi-e túl a `limit`-et.
3. Ha túllépné, `{ ok: false, message: '...' }` objektumot ad vissza.
4. Ha belefér, megnöveli a meglévő tétel darabszámát vagy új elemet tesz az `items` tömbbe, és `{ ok: true }` értékkel tér vissza.

#### `setQuantity(itemId, quantity)`
* Módosítja egy meglévő tétel darabszámát, ha `1 <= quantity <= Math.min(item.package.stock, 99)`.

#### `removeItem(itemId)`
* Kiszűri az adott `itemId`-jú elemet az `items` tömbből.

#### `clear()`
* Kiüríti az egész kosarat (`items.value = []`), sikeres rendelés leadása után hívódik meg.

### `afterHydrate` védelem
```javascript
persist: {
    afterHydrate(ctx) {
        if (!Array.isArray(ctx.store.items)) {
            ctx.store.items = [];
            return;
        }
        ctx.store.items = ctx.store.items.filter(
            (item) => item && item.package && item.product
        );
    }
}
```
Induláskor kiszűri az esetleges hibás vagy régi szerkezetű `localStorage` elemeket, hogy ne okozzanak futásidejű hibát a kosár oldalon.
