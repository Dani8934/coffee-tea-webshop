# Aromakert – Fejlesztői dokumentáció

A dokumentáció az **Aromakert** kávé- és teabolt webshop felépítését és kódjának működését mutatja be.  
A célja, hogy a fejlesztők könnyen átlássák, melyik backend és frontend fájl milyen változókat, végpontokat és metódusokat tartalmaz, és hogyan indítható el a projekt.

<img src="/aromakert-dev.jpg" width="600px" alt="Aromakert fejlesztői dokumentáció">

## A projekt röviden

A webalkalmazás egy szétválasztott **Vue 3 SPA** frontendből és **Laravel 13 REST API** backendből áll, MySQL adatbázissal, Docker Compose környezetben. Az alkalmazás:

- megjeleníti és szűrhetővé teszi a kávékat, teákat és kiegészítőket (kategória, származás, keresés),
- több kiszerelést és készletet kezel termékenként,
- Sanctum tokenes hitelesítést és szerepkör alapú (`customer` / `admin`) jogosultságkezelést használ,
- kezeli a kosarat, a szerveroldali árszámítást, a készletcsökkentést tranzakcióban és az adminisztrációs felületet.

## Projekt indítása és teszt admin

```bash
git clone https://github.com/Dani8934/coffee-tea-webshop.git
cd coffee-tea-webshop
just init --seed
```

- **Frontend:** `http://frontend.vm1.test`
- **Backend API:** `http://backend.vm1.test`
- **phpMyAdmin:** `http://pma.vm1.test`
- **Dokumentáció:** `http://docs.vm1.test`
- **Teszt admin fiók** *(a `UserSeeder` hozza létre)*: `admin@example.com` / `admin`

Hasznos `just` parancsok: `just start`, `just stop`, `just down`, `just run-migrations --seed`.

## Navigálás

- **adatok**
  - [Adatbázis](/dev/adatok/adatbazis) – Adatbázis séma, táblák, kapcsolatok és seederek
  - [API végpontok](/dev/adatok/api) – Összes REST API végpont és JSON példák
- **backend**
  - [Hitelesítés és jogosultságok](/dev/backend/auth) – `AuthController.php`, `EnsureUserIsAdmin.php`, `LoginRequest.php`, `RegisterRequest.php`
  - [Rendelések](/dev/backend/orders) – `OrderController.php`, `Order.php`, `StoreOrderRequest.php`, `UpdateOrderRequest.php`
  - [Termékek és kategóriák](/dev/backend/products) – `ProductController.php`, `ProductPackageController.php`, `CategoryController.php`, `routes/api.php`
- **frontend**
  - [HTTP kliens és store-ok](/dev/frontend/stores) – `http.mjs`, `AuthStore.js`, `CartStore.js`
  - [Oldalak és route guard](/dev/frontend/pages) – `AdminGuard.mjs`, `bejelentkezes.vue`, `termekek/`, `kosar.vue`, `admin/termekek.vue`
