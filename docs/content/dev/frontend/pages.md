---
title: Oldalak és route guard
description: AdminGuard és a főbb Vue 3 oldalak felépítése.
---

A frontend fájlalapú routingot használ (`vue-router/vite`), a `frontend/src/pages/` mappában lévő `.vue` fájlokból automatikusan létrejönnek az útvonalak.

---

## `AdminGuard.mjs` (`frontend/src/router/guards/AdminGuard.mjs`)

Az adminisztrátori oldalak védelmét végző Vue Router navigation guard.

```javascript
import { useAuthStore } from '@stores/AuthStore.js'

export function requireAdmin(to) {
    if (!to.meta.requiresAdmin) return true;

    const auth = useAuthStore();
    if (!auth.isLoggedIn) {
        return '/bejelentkezes';
    }
    if (!auth.isAdmin) {
        return '/';
    }

    return true;
}
```

### Működési elv lépésről lépésre:

1. A `router/index.js` regisztrálja (`router.beforeEach(requireAdmin)`).
2. Ha a céloldal `<route lang="yaml">` blokkjában nincs `requiresAdmin: true`, mindenkit továbbenged.
3. Ha nincs bejelentkezve a felhasználó → átirányítja a `/bejelentkezes` oldalra.
4. Ha be van jelentkezve, de nem `admin` → átirányítja a `/` főoldalra.

---

## `termekek/index.vue` (Terméklista, szűrés és keresés)

### Főbb változók és függvények

* **`products`** (`ref([])`): a `GET /api/products` végpontból betöltött terméklista.
* **`search`** (`ref('')`): keresőmező szövege (`SearchBar.vue`).
* **`filters`** (`ref({ type: [], origin: [] })`): aktív szűrők (`ProductFilters.vue`).
* **`normalize(text)`:** kisbetűssé alakítja és eltávolítja az ékezeteket (`normalize('NFD').replace(/\p{M}/gu, '')`), így az `etiopia` keresés megtalálja az `Etiópia` találatokat is.
* **`filtersFromQuery(query)`:** kiolvassa az URL query paramétereit (`?origin=...`, `?category=tea` vagy tömb esetén `?category=szemes-kave&category=orolt-kave`), és beállítja a megfelelő szűrőket.
* **`filtered`** (`computed`): egyszerre szűri a termékeket névre, típusra és származási országra.

---

## `termekek/[id].vue` (Termékadatlap)

* **`loadProduct()`:** `GET /api/products/${route.params.id}` hívással betölti a terméket, ár szerint növekvő sorrendbe rendezi a kiszereléseket, és alapértelmezetten kiválasztja a legolcsóbbat (`selectedId`).
* **`addToCart(quantity)`:** meghívja a `cart.addItem(product.value, selectedPackage.value, quantity)` metódust, és 3 másodpercre megjelenít egy siker- vagy hibaüzenetet (*„Hozzáadva a kosárhoz. Kosár megtekintése”*).

---

## `kosar.vue` (Kosár és pénztár)

* **`CartItem.vue`** és **`CartSummary.vue`** komponensekkel jeleníti meg a kosár tartalmát, a mennyiség-léptetést és a szállítási díj küszöbét (`15 000 Ft` felett ingyenes).
* **`validate()`:** ellenőrzi a szállítási űrlap mezőit (név, telefonszám, 4 számjegyű irányítószám, város, utca/házszám).
* **`submitOrder()`:** bejelentkezés ellenőrzése után elküldi a rendelést a `POST /api/orders` végpontra, készlethiány esetén megjeleníti a szerver hibaüzenetét, siker esetén kiüríti a kosarat (`cart.clear()`) és visszaigazoló képernyőt mutat.

---

## `bejelentkezes.vue` (`LoginForm.vue`, `RegisterModal.vue`)

* Osztott képernyős oldal (`BaseLayout` nélkül), bal oldalon a sötét `Aromakert` panellel, jobb oldalon a `LoginForm` komponenssel.
* **`handleLogin(credentials)`:** meghívja az `auth.login()` metódust, siker esetén `/` főoldalra navigál, hiba esetén kiírja: *„Hibás email vagy jelszó.”*.
* **`handleRegister(payload)`:** a `RegisterModal` beküldésekor meghívja az `auth.register()` metódust; `422` válasz esetén *„Ez az e-mail cím már foglalt.”* üzenetet jelenít meg.

---

## `admin/termekek.vue` (`AdminLayout`, `ProductTable`, `ProductFormModal`, `ConfirmDialog`)

* **`meta.requiresAdmin: true`** – csak admin érheti el.
* **`fetchAll()`:** lekéri a termékeket (`GET /api/products`) és kategóriákat (`GET /api/categories`).
* **`handleSave({ product, packages, removedPackageIds })`:**
  1. Új terméknél `POST /api/products`, szerkesztésnél `PUT /api/products/:id`.
  2. A törölt kiszerelésekre `DELETE /api/packages/:id`, a meglévőkre `PUT /api/packages/:id`, az újakra `POST /api/products/:id/packages` hívást indít.
  3. Sikeres mentés után bezárja a modalt és újratölti a listát (`fetchAll()`).
* **`handleDelete()`:** a `ConfirmDialog` megerősítése után `DELETE /api/products/:id` kéréssel törli a terméket.
