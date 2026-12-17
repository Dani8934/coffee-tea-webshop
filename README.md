# Aromakert – Kávé- és teabolt webshop

## 1. A projekt célja

A projekt célja egy olyan webshop létrehozása, ahol a látogatók kávékat, teákat és kiegészítőket böngészhetnek, kosárba tehetik a kiválasztott termékeket, majd rendelést adhatnak le.

A termékek kategóriákba vannak rendezve (**Szemes kávé**, **Őrölt kávé**, **Tea**, **Kiegészítők**), és származási ország szerint is szűrhetők. A legtöbb termék több kiszerelésben (például `250 g` és `1 kg`) érhető el.

A regisztrált felhasználók megtekinthetik a korábbi rendeléseiket, az adminisztrátorok pedig kezelhetik a termékkínálatot (kiszerelésekkel együtt) és a beérkezett rendelések státuszát.

## 2. A webalkalmazás működése

A webalkalmazás három részből áll: **Vue 3 SPA** frontendből, **Laravel 13 REST API** backendből és **MySQL** relációs adatbázisból. A frontend Axios segítségével kommunikál a backenddel, az adatok JSON formátumban érkeznek meg az oldalakra.

A rendszer a következő műveleteket támogatja:

- **GET** – termékek, kategóriák és rendelések lekérése
- **POST** – regisztráció, bejelentkezés, kijelentkezés, rendelés leadása, új termék, kategória és kiszerelés felvétele
- **PUT** – termékek, kategóriák, kiszerelések adatainak és rendelések státuszának módosítása
- **DELETE** – termékek, kategóriák és kiszerelések törlése

### Szerepkörök

| Szerepkör | Jogosultságok |
|---|---|
| Vendég | Termékek böngészése, szűrése és keresése, kosár használata |
| Regisztrált felhasználó (`customer`) | Rendelés leadása, saját rendelések megtekintése, kijelentkezés |
| Admin (`admin`) | Termékek, kategóriák és kiszerelések kezelése, összes rendelés megtekintése és státuszmódosítása |

### API-végpontok

| Metódus | Végpont | Leírás | Hozzáférés |
|---|---|---|---|
| POST | `/api/auth/register` | Regisztráció (token + felhasználó visszaadása) | Vendég |
| POST | `/api/auth/login` | Bejelentkezés (token + felhasználó visszaadása) | Vendég |
| POST | `/api/auth/logout` | Kijelentkezés (aktuális token visszavonása) | Bejelentkezett |
| GET | `/api/categories` | Kategóriák listázása | Vendég |
| GET | `/api/categories/:id` | Egy kategória lekérése | Vendég |
| POST | `/api/categories` | Új kategória létrehozása | Admin |
| PUT | `/api/categories/:id` | Kategória módosítása | Admin |
| DELETE | `/api/categories/:id` | Kategória törlése | Admin |
| GET | `/api/products` | Termékek listázása kategóriával és kiszerelésekkel | Vendég |
| GET | `/api/products/:id` | Egy termék adatai a kiszerelésekkel együtt | Vendég |
| POST | `/api/products` | Új termék felvétele | Admin |
| PUT | `/api/products/:id` | Termék módosítása | Admin |
| DELETE | `/api/products/:id` | Termék törlése | Admin |
| POST | `/api/products/:id/packages` | Új kiszerelés hozzáadása termékhez | Admin |
| PUT | `/api/packages/:id` | Kiszerelés árának, méretének vagy készletének módosítása | Admin |
| DELETE | `/api/packages/:id` | Kiszerelés törlése | Admin |
| GET | `/api/orders` | Saját rendelések (adminnak az összes rendelés) | Bejelentkezett / Admin |
| GET | `/api/orders/:id` | Egy rendelés részletei (saját vagy admin) | Bejelentkezett / Admin |
| POST | `/api/orders` | Rendelés leadása | Bejelentkezett |
| PUT | `/api/orders/:id/status` | Rendelés státuszának módosítása | Admin |

## 3. Adatbázis

Az adatbázis szerkezete az elkészített [adatbázisterv](https://dbdiagram.io/d/Kave_teabolt-6aeb16bdf1d298b573605365) alapján készült.

A backend adatbázisa **6 üzleti táblából** (valamint a Laravel Sanctum `personal_access_tokens` táblájából) áll:

| Tábla | Tartalma | Kapcsolatok |
|---|---|---|
| `users` | felhasználók adatai, hash-elt jelszó, szerepkör (`customer` / `admin`) | 1:N `orders` |
| `categories` | termékkategóriák (`name`, `slug`) | 1:N `products` |
| `products` | termékek alapadatai (`name`, `origin`, `region`, `type`, `detail`, `description`, `image`) | N:1 `categories`, 1:N `product_packages` |
| `product_packages` | kiszerelések (`size`, `price`, `stock`) | N:1 `products`, 1:N `order_items` |
| `orders` | rendelések fejléce (`status`, `shipping_cost`, `total_price`, `shipping_address`) | N:1 `users`, 1:N `order_items` |
| `order_items` | rendelés tételei (`quantity`, `unit_price`) | N:1 `orders`, N:1 `product_packages` |

Néhány tervezési döntés:

- Az `order_items` tábla teremti meg az N:M kapcsolatot a rendelések és a kiszerelések között (egyedi `(order_id, package_id)` indexszel).
- A vásárláskori egységár (`unit_price`) az `order_items` táblában külön eltárolásra kerül, így egy későbbi áremelés nem módosítja a korábbi rendeléseket.
- A kiegészítőknek (például bögre) nincs származási országuk, ezért a `products.origin` mező üres lehet; ugyanígy a `region`, `detail`, `description` és `image` mezők is opcionálisak.
- A kosár tartalmát a frontend a böngészőben tárolja (`Pinia` + `localStorage`), ezért a futó backend nem használ külön `cart_items` táblát (a táblatervben opcionális bővítésként szerepel).
- A jelszavak kizárólag hash-elve kerülnek tárolásra, a hitelesítési tokeneket a Sanctum `personal_access_tokens` táblája kezeli.

## 4. A webshop fő funkciói

A program egyik fontos feladata, hogy a rendelési folyamat helyesen és biztonságosan működjön.

- **Szűrés és keresés** – a termékek kategória és származási ország szerint szűrhetők, névre és származásra pedig kereshetők a frontend oldalon.
- **Kiszerelések** – egy termékhez több kiszerelés tartozhat, amelyek árát és készletét a rendszer külön tartja nyilván.
- **Kosár** – a vásárló kiválasztja a kiszerelést és a mennyiséget. A kosár tartalma a böngészőben (`localStorage`, `CartStore`) tárolódik a rendelés leadásáig.
- **Készletellenőrzés tranzakcióban** – rendeléskor a backend `DB::transaction`-ön belül, sorzárolással (`lockForUpdate()`) ellenőrzi a készletet, és a sikeres rendelés után csökkenti azt. Készlethiány esetén `422`-es választ és hibaüzenetet ad vissza.
- **Szállítási költség** – `15 000 Ft` rendelési értéktől a szállítás ingyenes (`0 Ft`), ez alatt `1 490 Ft` szállítási díjat ad hozzá a rendszer a végösszeghez.
- **Árszámítás a szerveren** – a tételek egységárát, a szállítási díjat és a végösszeget kizárólag a backend számolja ki az adatbázis aktuális árai alapján, nem a frontendtől kapott adatokból.
- **Rendelési státuszok** – a rendelés a `feldolgozás alatt` → `szállítás alatt` → `kézbesítve` állapotokon halad végig, vagy `lemondva` állapotba állítható. A státuszt az admin módosítja.

## 5. A weboldal

A weboldal felépítése és kinézete a készített [weboldalterv](https://www.figma.com/design/OymmKtXT0JU5Aq7YFH2gnw/Kave-Teabolt?t=zFqqrGb01lv5R0Gm-0) alapján készült.

A felület célja, hogy a termékek egyszerűen és átláthatóan böngészhetők legyenek, a rendelés leadása pedig néhány lépésben megvalósítható legyen. A weboldal reszponzív: telefonon, tableten és asztali számítógépen egyaránt használható.

Az oldalak:

| Oldal | Útvonal | Leírás |
|---|---|---|
| Főoldal | `/` | Kiemelt termékek és kategóriák |
| Termékek | `/termekek` | Terméklista kategória- és származásszűrővel, kereséssel |
| Termékadatlap | `/termekek/:id` | Részletes leírás, kiszerelés kiválasztása, kosárba tétel |
| Kosár és pénztár | `/kosar` | Tételek módosítása, szállítási cím, összegzés, rendelés leadása |
| Bejelentkezés / Regisztráció | `/bejelentkezes` | Bejelentkezés és regisztráció |
| Rendeléseim | `/rendeleseim` | Saját korábbi rendelések és azok státusza |
| Admin – Termékek | `/admin/termekek` | Termékek és kiszerelések létrehozása, szerkesztése, törlése |
| Admin – Rendelések | `/admin/rendelesek` | Összes rendelés megtekintése és státuszának módosítása |

## 6. Használt technológiák

- **Frontend:** Vue 3 (Vite), Vue Router 5, Pinia 4 (`pinia-plugin-persistedstate`), Axios, Tailwind CSS v4, Lucide ikonok
- **Backend:** Laravel 13 (PHP), Laravel Sanctum 4, REST API JSON válaszokkal
- **Adatbázis:** MySQL 9
- **Hitelesítés és jogosultság:** Sanctum Bearer token, hash-elt jelszavak, szerepkör alapú védelem (`EnsureUserIsAdmin` middleware, `AdminGuard`)
- **Futtatás és dokumentáció:** Docker Compose, Traefik proxy (`vm1.test`), `just` parancsok, Docus 4 dokumentáció

## 7. Indítás

```bash
git clone https://github.com/Dani8934/coffee-tea-webshop.git
cd coffee-tea-webshop
just init --seed
```

Elérhető felületek:
- **Frontend:** `http://frontend.vm1.test`
- **Backend API:** `http://backend.vm1.test`
- **phpMyAdmin:** `http://pma.vm1.test`
- **Dokumentáció:** `http://docs.vm1.test`
- **Teszt admin fiók:** `admin@example.com` / `admin`
