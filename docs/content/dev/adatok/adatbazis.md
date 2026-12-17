---
title: Adatbázis
description: Táblák, kapcsolatok (ER-diagram), DBML séma és seederek.
---

Az adatbázis MySQL 9 szerveren fut, a táblákat Laravel migrációk (`backend/database/migrations/`) hozzák létre, a mintaadatokat pedig a `DatabaseSeeder.php` tölti fel.

---

## ER-diagram

```mermaid
erDiagram
    users ||--o{ orders : "leadja"
    users ||--o{ cart_items : "kosara"
    categories ||--o{ products : "tartalmaz"
    products ||--o{ product_packages : "kiszerelései"
    orders ||--o{ order_items : "tételei"
    product_packages ||--o{ order_items : "szerepel"
    product_packages ||--o{ cart_items : "kosárban"

    users {
        int id PK
        varchar(100) name
        varchar(150) email UK
        timestamp email_verified_at
        varchar(255) password
        varchar(20) role
        varchar(100) remember_token
        timestamp created_at
        timestamp updated_at
    }
    categories {
        int id PK
        varchar(100) name UK
        varchar(100) slug UK
    }
    products {
        int id PK
        int category_id FK
        varchar(255) name
        varchar(255) origin
        varchar(255) region
        varchar(255) type
        varchar(255) detail
        text description
        varchar(255) image
        timestamp created_at
        timestamp updated_at
    }
    product_packages {
        int id PK
        int product_id FK
        varchar(255) size
        int price
        int stock
        timestamp created_at
        timestamp updated_at
    }
    cart_items {
        int id PK
        int user_id FK
        int package_id FK
        int quantity
        timestamp created_at
        timestamp updated_at
    }
    orders {
        int id PK
        int user_id FK
        varchar(30) status
        int shipping_cost
        int total_price
        varchar(255) shipping_address
        timestamp created_at
        timestamp updated_at
    }
    order_items {
        int id PK
        int order_id FK
        int package_id FK
        int quantity
        int unit_price
    }
```

---

## Táblák részletesen

| Tábla | Oszlopok | Kapcsolatok és szabályok |
|---|---|---|
| `users` | `id`, `name` (`varchar(100)`), `email` (`varchar(150)`, unique), `email_verified_at`, `password` (`varchar(255)`), `role` (`varchar(20)`, default: `'customer'`), `remember_token`, `timestamps` | 1:N `orders`, 1:N `cart_items` |
| `categories` | `id`, `name` (`varchar(100)`, unique), `slug` (`varchar(100)`, unique) | 1:N `products` |
| `products` | `id`, `category_id`, `name`, `origin` (nullable), `region` (nullable), `type`, `detail` (nullable), `description` (nullable), `image` (nullable), `timestamps` | `category_id → categories.id` (`update: cascade`, `delete: restrict`) |
| `product_packages` | `id`, `product_id`, `size`, `price` (Ft, egész), `stock` (default: `0`), `timestamps` | `product_id → products.id` (`update: cascade`, `delete: cascade`) |
| `cart_items` | `id`, `user_id`, `package_id`, `quantity`, `timestamps` | `user_id → users.id` (`cascade`), `package_id → product_packages.id` (`cascade`), `unique(user_id, package_id)` |
| `orders` | `id`, `user_id`, `status` (`varchar(30)`, default: `'feldolgozás alatt'`), `shipping_cost` (default: `0`), `total_price`, `shipping_address`, `timestamps` | `user_id → users.id` (`update: cascade`, `delete: restrict`) |
| `order_items` | `id`, `order_id`, `package_id`, `quantity`, `unit_price` | `order_id → orders.id` (`cascade`), `package_id → product_packages.id` (`restrict`), `unique(order_id, package_id)` |

---

## Tervezési döntések

* **`delete: restrict` (`products.category_id`, `orders.user_id`, `order_items.package_id`):** nem törölhető olyan kategória, felhasználó vagy kiszerelés, amelyre még termék vagy korábbi rendelés hivatkozik.
* **`delete: cascade` (`product_packages.product_id`, `order_items.order_id`, `cart_items.*`):** a szülő törlésekor a hozzá tartozó alrekordok automatikusan törlődnek.
* **`order_items.unit_price`:** külön tárolja a vásárláskori egységárat, így egy későbbi áremelés nem módosítja a régi rendelések összegét.
* **Egyedi indexek:** `cart_items(user_id, package_id)` és `order_items(order_id, package_id)` biztosítja, hogy ugyanaz a kiszerelés ne szerepeljen kétszer ugyanabban a kosárban vagy rendelésben.

---

## Seederek futási sorrendje (`DatabaseSeeder.php`)

```php
$this->call(CategorySeeder::class);
$this->call(ProductSeeder::class);
$this->call(ProductPackageSeeder::class);
$this->call(UserSeeder::class);
```

1. **`CategorySeeder`:** létrehozza a 4 kategóriát (`szemes-kave`, `orolt-kave`, `tea`, `kiegeszitok`).
2. **`ProductSeeder`:** feltölti a kávékat, teákat és kiegészítőket a képfájlnevekkel.
3. **`ProductPackageSeeder`:** létrehozza a kiszereléseket, árakat és induló készleteket.
4. **`UserSeeder`:** létrehozza az alapértelmezett `admin` felhasználót (`$user->role = 'admin'`).
