---
title: API végpontok
description: Összes REST API végpont, jogosultságok és JSON példák.
---

Alap URL: `http://backend.vm1.test/api`  
Minden kérés JSON választ ad vissza (`Accept: application/json`). A védett végpontokhoz `Authorization: Bearer <token>` fejléc szükséges.

---

## Hitelesítés (`/api/auth/*`)

| Metódus | Végpont | Jogosultság | Leírás |
|---|---|---|---|
| `POST` | `/api/auth/register` | Vendég | Regisztráció → `201` + `user` és `token` |
| `POST` | `/api/auth/login` | Vendég | Bejelentkezés → `200` + `user` és `token` |
| `POST` | `/api/auth/logout` | Bejelentkezett | Aktuális token törlése → `204` |

### Példa válasz (`POST /api/auth/login`)

```json
{
  "user": {
    "id": 1,
    "name": "admin",
    "email": "admin@example.com",
    "role": "admin"
  },
  "token": "1|aBzcCTdKefV0jgu3koMuAPgLPxMdzOmWylBaJNpx..."
}
```

---

## Kategóriák (`/api/categories`)

| Metódus | Végpont | Jogosultság | Leírás |
|---|---|---|---|
| `GET` | `/api/categories` | Nyilvános | Összes kategória `products_count` mezővel |
| `GET` | `/api/categories/{category}` | Nyilvános | Egy kategória adatai |
| `POST` | `/api/categories` | Admin | Új kategória létrehozása (`name`, `slug`) |
| `PUT` / `PATCH` | `/api/categories/{category}` | Admin | Kategória módosítása |
| `DELETE` | `/api/categories/{category}` | Admin | Kategória törlése (`204`) |

---

## Termékek és kiszerelések (`/api/products`, `/api/packages`)

| Metódus | Végpont | Jogosultság | Leírás |
|---|---|---|---|
| `GET` | `/api/products` | Nyilvános | Termékek listája (`category`, `packages`, összkészlet `stock`) |
| `GET` | `/api/products/{product}` | Nyilvános | Egy termék részletes adatai |
| `POST` | `/api/products` | Admin | Új termék létrehozása |
| `PUT` / `PATCH` | `/api/products/{product}` | Admin | Termék módosítása |
| `DELETE` | `/api/products/{product}` | Admin | Termék törlése (`204`) |
| `POST` | `/api/products/{product}/packages` | Admin | Új kiszerelés hozzáadása termékhez |
| `PUT` / `PATCH` | `/api/packages/{package}` | Admin | Kiszerelés árának / készletének módosítása |
| `DELETE` | `/api/packages/{package}` | Admin | Kiszerelés törlése (`204`) |

---

## Rendelések (`/api/orders`)

| Metódus | Végpont | Jogosultság | Leírás |
|---|---|---|---|
| `GET` | `/api/orders` | Bejelentkezett | Vásárlónak a saját rendelései, adminnak az összes |
| `GET` | `/api/orders/{order}` | Bejelentkezett | Egy rendelés részletei (saját vagy admin, különben `403`) |
| `POST` | `/api/orders` | Bejelentkezett | Rendelés leadása készletcsökkentéssel (`201`) |
| `PUT` | `/api/orders/{order}/status` | Admin | Rendelés státuszának módosítása |

### Példa kérés (`POST /api/orders`)

```json
{
  "shipping_address": "Teszt Elek, 1051 Budapest, Példa utca 12.",
  "items": [
    { "package_id": 1, "quantity": 2 },
    { "package_id": 5, "quantity": 1 }
  ]
}
```

---

## HTTP hibakódok

* **`401 Unauthorized`** – Hiányzó vagy érvénytelen Bearer token.
* **`403 Forbidden`** – Be van jelentkezve, de nincs jogosultsága (pl. nem `admin` szerepkör, vagy más rendelését akarja megnézni).
* **`404 Not Found`** – Nem létező rekord ID.
* **`422 Unprocessable Entity`** – Validációs hiba (foglalt e-mail, hiányzó mező, készlethiány).
