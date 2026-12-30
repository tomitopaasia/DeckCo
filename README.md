# Deck Co. veebipood

Rula- ja tänavapoe veebileht Laraveliga. Eksami kood: BF746B.

## Miks Laravel? (½ lk)

Valisime oma back-endi, mitte CMS-i. Kasutame Laravelit, sest sellega on koolis juba töötatud ja selle osad katavad selle ülesande vajadused.

**Eelised**
- Turvalisuse põhiosad on olemas: paroolide räsimine, CSRF-kaitse ja parameetritega päringud.
- Andmebaasi tabelid on migratsioonides, nii et sama andmebaasi saab igas arvutis ühe käsuga luua.
- Kood on selgelt jaotatud: mudelid (andmed), kontrollerid (loogika), vaated (HTML).
- Testid saab kirjutada samas projektis.

**Miinused**
- Admini vaated tuleb ise teha. WordPressis oleks need kohe olemas.
- Vaja on PHP-d ja Composerit ning server peab neid toetama.
- Raamistik on suur ja algajal võtab õppimine aega.

WordPress oleks kiirem, kui lehel oleks peamiselt tekst. Siin on oma toodete väljad, filtrid ja tellimused, seega sobib oma back-end paremini.

## Paigaldamine

**Vaja on:** PHP 8.3 või uuem (laiendused `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`), Composer, Node.js 22 või uuem ja Git. Andmebaas on SQLite, eraldi serverit pole vaja.

```powershell
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
```

Ava `.env` ja kirjuta reale `ADMIN_PASSWORD=` enda valitud parool. Siis:

```powershell
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Kui küsitakse, kas luua andmebaasi fail, vasta `yes`.

- Pood: http://localhost:8000
- Admin: http://localhost:8000/admin/login (e-post on `.env` failis real `ADMIN_EMAIL`)

Testid: `php artisan test`

## Kujundus

Välimus tuleb III moodulist: samad SCSS-failid on kaustas `resources/css` ja sama JavaScript failis `resources/js/ui.js`. Vaated on kaustas `resources/views`. Pärast SCSS-i või JavaScripti muutmist käivita `npm run build`.

Logo läheb faili `public/logo.svg` ja saidi ikoon faili `public/favicon.svg`. Kui neid pole, näitab leht nime „Deck Co.”.

Näidistooted ja nende pildid lisab `php artisan migrate --seed` (kaust `database/data`). Muid tooteid saab lisada adminis.

## Kontaktivormi e-kirjad

Sõnum salvestatakse alati andmebaasi ja on näha adminis lehel „Sõnumid”. Lisaks saadetakse e-kiri aadressile `CONTACT_EMAIL`.

Vaikimisi (`MAIL_MAILER=log`) kirjutatakse kiri faili `storage/logs/laravel.log`. Päris saatmiseks täida `.env` failis `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME` ja `MAIL_PASSWORD`.

## Andmebaas

| Tabel | Mis seal on |
|---|---|
| `products` | nimi, kirjeldus, hind, suurused, kas on slaideris |
| `categories`, `brands` | toote kategooria ja bränd |
| `product_images` | toote pildid, ühel tootel võib olla mitu |
| `contact_messages` | kontaktivormi sõnumid |
| `orders`, `order_items` | tellimus ja selle tooted ostuhetke hinnaga |
| `users` | admin |

## Turvalisus

| Nõue | Kuidas on tehtud | Kus |
|---|---|---|
| Parool on räsitud | bcrypt, mudeli `hashed` cast | `app/Models/User.php` |
| SQL-i süsti kaitse | kõik päringud käivad läbi Eloquenti parameetritega | `app/Models/Product.php` |
| Serveripoolne kontroll | iga vorm valideeritakse | `app/Http/Requests`, kontrollerid |
| CSRF-kaitse | `@csrf` igas muutvas vormis | `resources/views` |
| Saladused | `.env`, mida Gitis ei ole | `.gitignore` |
| Parooli äraarvamine | kuni 5 katset minutis | `routes/web.php` |
| Hinna muutmine | hind võetakse andmebaasist, mitte vormist | `app/Support/Cart.php` |

## AI kasutamine

Koodi kirjutamisel kasutati AI-d (Claude) õpetaja loal. Ka tootepildid ja avalehe pildid on tehtud AI-ga (Figma, mudel gpt-image-2.5-flare).
