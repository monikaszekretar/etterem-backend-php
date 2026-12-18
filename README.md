# Étterem – PHP MVC vizsgamunka

Egy étterem publikus étlapjának és admin felületének szerveroldali megvalósítása PHP-ban, MVC architektúrával.
A projekt egy full stack fejlesztő képzés **backend vizsgamunkájaként** készült.

> ⚠️ **Oktatási célú vizsgamunka.** Az étterem és az étlap adatai fiktívek. Az admin felület hitelesítés nélküli, csak helyi futtatásra készült.

## Feladat

Két entitás – **Dish** (étel) és **DishType** (ételtípus) – teljes körű adatbázis-kezelése (CRUD), egy kapott statikus sablonra építve.

- Minden ételhez egy ételtípus tartozik, egy ételtípushoz több étel is (one-to-many kapcsolat).
- Publikus felület: az aktív ételek listázása típusonként, név szerinti sorrendben, lapozással.
- Admin felület: ételek és ételtípusok létrehozása, szerkesztése és törlése.

## Funkciók

**Publikus oldal (`/`)**
- Ételtípusok fülekként, alattuk az adott típus aktív ételei ABC-sorrendben
- Lapozás (oldalanként 6 étel)
- Csak az aktívnak jelölt (`isActive`) ételek jelennek meg

**Admin felület**
- Ételek listázása, új étel felvétele, szerkesztése és törlése
- Ételtípusok listázása, új típus felvétele, szerkesztése és törlése
- Az ételeknél legördülő listából választható a típus, jelölőnégyzettel az aktív állapot

## Technológiák

- **PHP 8** – objektumorientált, MVC felépítés
- **MySQL / MariaDB** – `mysqli`, minden lekérdezés prepared statementtel
- **Composer** – függőségkezelés és PSR-4 autoloading
- **[nikic/FastRoute](https://github.com/nikic/FastRoute)** – útvonalválasztás
- **[vlucas/phpdotenv](https://github.com/vlucas/phpdotenv)** – az adatbázis-kapcsolat adatai `.env` fájlban
- **Apache** `mod_rewrite` – minden kérés az `index.php`-ra irányítva (`.htaccess`)

## Mappaszerkezet

```
├── index.php               # Belépési pont: autoload, .env betöltése, router indítása
├── .htaccess               # Átirányítás az index.php-ra
├── composer.json
├── src/
│   ├── Controllers/        # HomeController, DishController, DishTypeController
│   ├── Models/             # Model (adatbázis-kapcsolat), DishModel, DishTypeModel
│   ├── Routes/             # Router (FastRoute)
│   └── Views/              # index.html, admin-food.html, admin-food-type.html, View.php
├── database/
│   └── sql/                # Exportált adatbázis
├── css/, js/, scss/, fonts/, images/   # A sablon statikus fájljai
```

## Útvonalak

| Metódus | Útvonal | Művelet |
|---|---|---|
| GET | `/` | Publikus étlap |
| GET | `/admin/uj-etel` | Ételek listája és új étel űrlapja |
| GET | `/admin/etelek?id={id}` | Étel szerkesztése |
| POST | `/dishes` | Új étel mentése |
| POST | `/dishes/edit?id={id}` | Étel módosítása |
| POST | `/dishes/delete?id={id}` | Étel törlése |
| GET | `/admin/uj-etel-tipus` | Ételtípusok listája és új típus űrlapja |
| GET | `/admin/etel-tipusok?id={id}` | Ételtípus szerkesztése |
| POST | `/dishTypes` | Új ételtípus mentése |
| POST | `/dishTypes/edit?id={id}` | Ételtípus módosítása |
| POST | `/dishTypes/delete?id={id}` | Ételtípus törlése |

## Adatbázis

**`dishes`**: `id`, `name`, `description`, `price` (egész), `isActive` (logikai), `dishTypeId` → `dishtypes.id`

**`dishtypes`**: `id`, `name`, `description`

## Telepítés és futtatás (XAMPP)

Szükséges: PHP 8, MySQL/MariaDB, Apache bekapcsolt `mod_rewrite`-tal, Composer.

1. **Fájlok:** másold a projektet a webszerver **gyökerébe** (pl. `C:\xampp\htdocs\`), vagy állíts be rá egy virtual hostot.
   Az útvonalak a gyökérhez vannak megadva, ezért almappából (pl. `localhost/projekt/`) nem működik.
2. **Függőségek:** a projekt mappájában futtasd:
   ```
   composer install
   ```
3. **Adatbázis:** phpMyAdminban hozz létre egy adatbázist, és importáld a `database/sql/vizsgamunka_v2.sql` fájlt.
4. **Beállítások:** másold le a `.env.example` fájlt `.env` néven, és töltsd ki:
   ```
   DB_server=localhost
   DB_user=root
   DB_password=
   DB_database=adatbazis_neve
   ```
5. **Indítás:** nyisd meg a `http://localhost/` címet. Az admin felület a `http://localhost/admin/uj-etel` címen érhető el.

## Ismert korlátok

A projekt a vizsgafeladat keretein belül készült, ezért néhány, éles környezetben szükséges elem nem része:

- **Nincs hitelesítés:** az admin felület és a módosító kérések belépés nélkül elérhetők.
- **Nincs CSRF-védelem** a POST-űrlapokon.
- **Kimeneti escapelés:** a felhasználói adatok mentéskor kerülnek escapelésre (`htmlspecialchars`), az admin nézetekben kiíráskor nem.
- **Bemeneti ellenőrzés:** az `id` paraméter és az űrlapmezők nincsenek részletesen validálva.
- **Helyben tárolt betűtípusok** (Poppins, Josefin Sans, Great Vibes) – a Google Fonts külső betöltése helyett, adatvédelmi okból

## Felhasznált források

- Frontend sablon: **Coffee – Free Bootstrap 4 Template** – [Colorlib](https://colorlib.com), [CC BY 3.0](https://creativecommons.org/licenses/by/3.0/) licenc alatt. A dizájn a sablon munkája; a backend (MVC, útvonalválasztás, adatbázis-kezelés, dinamikus nézetek) saját fejlesztés.
- [nikic/FastRoute](https://github.com/nikic/FastRoute), [vlucas/phpdotenv](https://github.com/vlucas/phpdotenv)

## Készítette

**Szekretár Mónika** – [GitHub-profil](https://github.com/monikaszekretar)
