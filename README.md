# LabratsJobs.pl – oferty pracy w laboratorium i biotechnologii

[![Testy](https://github.com/Rartosz/frameworki-programowania/actions/workflows/tests.yml/badge.svg)](https://github.com/Rartosz/frameworki-programowania/actions/workflows/tests.yml)

Projekt zaliczeniowy z przedmiotu **Frameworki programowania** (Informatyka, sem. VII, 2026/2027).

## Szybki start (Docker) – najprostsze uruchomienie

Wymagany tylko [Docker Desktop](https://www.docker.com/products/docker-desktop/) (uruchomiony).

```bash
git clone https://github.com/Rartosz/frameworki-programowania.git
cd frameworki-programowania
docker compose up --build
```

Po chwili aplikacja działa pod adresem **http://localhost:8090** (wersja produkcyjna: PHP 8.4 + Apache,
`APP_ENV=production`, `APP_DEBUG=false`). Przy pierwszym starcie kontener sam:

1. generuje klucz `APP_KEY` (zapisywany w wolumenie, nie w repozytorium),
2. tworzy bazę SQLite i uruchamia migracje,
3. dodaje 12 przykładowych ofert,
4. włącza cache konfiguracji, tras i widoków (`php artisan optimize`).

Dane są w wolumenie Dockera, więc nie znikają po restarcie. Przydatne polecenia:

```bash
docker compose up -d --build   # uruchomienie w tle
docker compose logs -f         # podgląd logów
docker compose down            # zatrzymanie (dane zostają)
docker compose down -v         # zatrzymanie + usunięcie danych (świeży start)
```

Jeśli port 8090 jest zajęty, zmień `"8090:80"` w `docker-compose.yml` na inny, np. `"9000:80"`.

## Opis projektu

Uproszczona, studencka wersja mojego serwisu [labratsjobs.pl](https://labratsjobs.pl) – portalu z ofertami pracy
dla branży life science (laboratoria, biotechnologia, mikrobiologia, diagnostyka, kontrola jakości).
Logo i nazwa pochodzą z oryginalnego serwisu (należą do autora projektu). Oryginał działa na WordPressie,
a ta wersja jest napisana od zera w Laravelu.

- **Dla kogo:** dla osób szukających pracy w laboratorium oraz dla pracodawców, którzy publikują ogłoszenia.
- **Problem:** oferty z tej niszy giną w ogólnych portalach. LabratsJobs.pl zbiera je w jednym miejscu
  i pozwala filtrować po specjalizacji i mieście.
- **Główny zasób (CRUD):** oferta pracy (tytuł, firma, miasto, kategoria, rodzaj umowy, widełki, opis, data dodania).

Najważniejsze funkcje:

- lista ofert z wyszukiwarką (tytuł/firma), filtrem miasta i kategorii oraz stronicowaniem,
- szczegóły oferty pod adresem `/oferty/{id}`,
- dodawanie, edycja i usuwanie ofert (z potwierdzeniem),
- walidacja danych w formularzu **i** na serwerze, czytelne komunikaty błędów,
- responsywny wygląd (komputer i telefon).

## Wykorzystane frameworki

| Nazwa | Wersja | Kategoria | Rola w projekcie | Wykorzystane elementy |
|---|---|---|---|---|
| **Laravel** | 13.46 | A – framework aplikacji | Backend, API REST, widoki | routing (`routes/api.php`, `routes/web.php`), kontroler API, Eloquent ORM, migracje, seedery, FormRequest (walidacja), obsługa wyjątków, komponenty Blade |
| **Bulma** | 1.0.4 | B – framework UI | Wygląd, układ, responsywność | siatka (`columns`), komponenty: navbar, hero, box, card, form (`field`, `input`, `select`, `textarea`), button, tag, notification, modal, pagination, progress; motyw ustawiony przez zmienne Sass |
| **Pest** | 5.4 | C – framework testowy | Testy automatyczne | testy HTTP API i stron, `RefreshDatabase`, baza SQLite w pamięci |

Narzędzia pomocnicze (nie są liczone jako frameworki):

- **Sass (SCSS)** – preprocesor CSS; w nim konfigurujemy Bulmę i piszemy własne style (`resources/scss`),
- **Alpine.js** – mała biblioteka JS do pobierania danych z API i reagowania na akcje użytkownika,
- **Vite** – kompiluje SCSS i JS,
- **SQLite** – baza danych w jednym pliku.

## Wymagania

- **Docker:** tylko Docker Desktop (patrz „Szybki start” wyżej)
- **Bez Dockera:**
  - PHP **8.3+** z rozszerzeniami: `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`
  - Composer 2
  - Node.js **22+** i npm (testowane na Node 24)

## Instalacja i uruchomienie bez Dockera (tryb deweloperski)

```bash
git clone https://github.com/Rartosz/frameworki-programowania.git
cd frameworki-programowania

composer install                 # zależności PHP
cp .env.example .env             # konfiguracja (Windows PowerShell: copy .env.example .env)
php artisan key:generate         # generuje APP_KEY w .env
php artisan migrate --seed       # tworzy bazę (na pytanie o utworzenie pliku odpowiedz "yes") i dodaje 12 ofert
npm install                      # zależności front-endu
npm run build                    # kompiluje SCSS i JS do public/build
php artisan serve                # aplikacja: http://localhost:8000
```

Podczas pracy nad wyglądem zamiast `npm run build` można w drugim terminalu uruchomić `npm run dev`
(Vite odświeża zmiany w SCSS/JS na bieżąco).

### Wersja produkcyjna bez Dockera

W pliku `.env` ustaw `APP_ENV=production` i `APP_DEBUG=false`, a następnie:

```bash
composer install --no-dev --optimize-autoloader   # bez pakietów deweloperskich
npm run build                                      # zminifikowane CSS i JS
php artisan migrate --force
php artisan optimize                               # cache konfiguracji, tras i widoków
php artisan serve
```

### Zmienne środowiskowe (`.env.example`)

Plik `.env` **nie trafia do repozytorium** (jest w `.gitignore`). Najważniejsze zmienne:

| Zmienna | Opis |
|---|---|
| `APP_NAME` | nazwa aplikacji widoczna w tytule strony (`LabratsJobs.pl`) |
| `APP_ENV` | środowisko: `local` lub `production` |
| `APP_KEY` | klucz szyfrowania – generowany przez `php artisan key:generate`, nigdy nie commitujemy |
| `APP_DEBUG` | `true` lokalnie, `false` na produkcji (ukrywa szczegóły błędów) |
| `APP_URL` | adres aplikacji |
| `APP_LOCALE`, `APP_FAKER_LOCALE` | język aplikacji (`pl`) i danych testowych (`pl_PL`) |
| `DB_CONNECTION` | `sqlite` – baza w pliku `database/database.sqlite` |

## Uruchomienie testów

```bash
php artisan test        # albo: ./vendor/bin/pest
```

Testy działają na osobnej bazie SQLite w pamięci, więc nie zmieniają danych aplikacji.

Testy uruchamiają się też automatycznie po każdym pushu na GitHuba (GitHub Actions,
`.github/workflows/tests.yml`). Ten sam workflow sprawdza `php artisan optimize` i buduje obraz Dockera.
Wynik widać w zakładce **Actions** repozytorium i na znaczku na górze README.

| Plik | Scenariusze |
|---|---|
| `tests/Feature/OfferApiTest.php` | lista ofert, filtrowanie i wyszukiwanie, pojedyncza oferta, **404 dla nieistniejącej oferty**, dodanie (201), **odrzucenie niepoprawnych danych (400)**, edycja (200), usunięcie (204) |
| `tests/Feature/PagesTest.php` | strona główna, formularz dodawania, szczegóły i edycja, 404 dla błędnego adresu |

## API

Bazowy adres: `http://localhost:8000/api`. Żądania i odpowiedzi w formacie JSON.

| Metoda | Endpoint | Opis | Kody odpowiedzi |
|---|---|---|---|
| GET | `/api/offers` | lista ofert (10 na stronę, najnowsze pierwsze) | 200 |
| GET | `/api/offers/{id}` | jedna oferta | 200, 404 |
| POST | `/api/offers` | dodanie oferty | 201, 400 |
| PUT | `/api/offers/{id}` | edycja oferty (wszystkie pola) | 200, 400, 404 |
| DELETE | `/api/offers/{id}` | usunięcie oferty | 204, 404 |

Parametry listy (opcjonalne): `q` – szukana fraza w tytule lub nazwie firmy, `city` – miasto,
`category` – kategoria, `page` – numer strony. Przykład: `/api/offers?q=analityk&city=Warszawa&page=1`.

### Pola oferty i walidacja

| Pole | Typ | Zasady |
|---|---|---|
| `title` | tekst | wymagane, 3–120 znaków |
| `company` | tekst | wymagane, 2–120 znaków |
| `city` | tekst | wymagane, jedna z: Warszawa, Kraków, Poznań, Wrocław, Gdańsk, Łódź, Lublin, Białystok, Kielce, Zdalnie |
| `category` | tekst | wymagane, jedna z: Analityk / Laboratorium, Biotechnolog, Bioinformatyk, Mikrobiolog, Diagnosta laboratoryjny, Chemik, Kontrola jakości |
| `contract_type` | tekst | wymagane, jedna z: Umowa o pracę, B2B, Umowa zlecenie, Staż |
| `salary_min` | liczba | opcjonalne, 0–100 000 |
| `salary_max` | liczba | opcjonalne, 0–100 000, nie mniej niż `salary_min` |
| `description` | tekst | wymagane, 20–5000 znaków |

### Przykład: dodanie oferty

Żądanie:

```http
POST /api/offers
Content-Type: application/json
Accept: application/json

{
  "title": "Analityk laboratoryjny",
  "company": "BioNova Sp. z o.o.",
  "city": "Warszawa",
  "category": "Analityk / Laboratorium",
  "contract_type": "Umowa o pracę",
  "salary_min": 7500,
  "salary_max": 9500,
  "description": "Wykonywanie analiz fizykochemicznych próbek zgodnie z procedurami GLP."
}
```

Odpowiedź `201 Created`:

```json
{
  "id": 13,
  "title": "Analityk laboratoryjny",
  "company": "BioNova Sp. z o.o.",
  "city": "Warszawa",
  "category": "Analityk / Laboratorium",
  "contract_type": "Umowa o pracę",
  "salary_min": 7500,
  "salary_max": 9500,
  "description": "Wykonywanie analiz fizykochemicznych próbek zgodnie z procedurami GLP.",
  "created_at": "2026-12-11T10:00:00.000000Z",
  "updated_at": "2026-12-11T10:00:00.000000Z"
}
```

### Przykład: niepoprawne dane

Żądanie `POST /api/offers` z tytułem `"QC"`, miastem `"Paris"` i za krótkim opisem.
Odpowiedź `400 Bad Request`:

```json
{
  "message": "Przesłane dane są niepoprawne.",
  "errors": {
    "title": ["Tytuł musi mieć co najmniej 3 znaki."],
    "city": ["Wybierz wartość z listy w polu „miasto”."],
    "description": ["Opis musi mieć co najmniej 20 znaków."]
  }
}
```

Nieistniejąca oferta (`GET /api/offers/999`) → `404 Not Found`:

```json
{ "message": "Nie znaleziono zasobu." }
```

## Strony aplikacji

| Adres | Opis |
|---|---|
| `/` | lista ofert: wyszukiwarka, filtr miasta, filtry kategorii, stronicowanie |
| `/oferty/{id}` | szczegóły oferty, przyciski „Edytuj” i „Usuń” (z oknem potwierdzenia) |
| `/oferty/nowa` | formularz dodawania oferty z walidacją przy polach |
| `/oferty/{id}/edycja` | ten sam formularz w trybie edycji |

Strony są renderowane przez Laravel (Blade), a dane pobierają z API przez Alpine.js.
W trakcie ładowania widać pasek postępu, a przy błędzie komunikat zamiast pustego ekranu.

## Bezpieczeństwo

Wynik audytu zależności (11.12.2026):

```
$ npm audit
found 0 vulnerabilities

$ composer audit
No security vulnerability advisories found.
```

Komentarz: żadna z bibliotek PHP ani JS nie ma znanych podatności. Audyt warto powtarzać po każdej aktualizacji zależności.

Zastosowane zabezpieczenia:

- **Walidacja po stronie serwera** (`app/Http/Requests/OfferRequest.php`) – niezależna od walidacji w formularzu, bo API można wywołać z pominięciem interfejsu.
- **Ochrona przed SQL injection** – zapytania przez Eloquent / Query Builder z parametrami (bez sklejania SQL).
- **Ochrona przed XSS** – dane wyświetlane przez `x-text` (Alpine) i `{{ }}` (Blade), które escapują HTML.
- **Mass assignment** – model `Offer` przyjmuje tylko pola z `$fillable`.
- **Limit zapytań** – API przyjmuje maks. 60 zapytań na minutę z jednego IP (`throttle:60,1`).
- **Konfiguracja w `.env`** – plik w `.gitignore`, w repozytorium tylko `.env.example` bez sekretów.
- **Brak sekretów w repozytorium** – także w historii commitów. W Dockerze `APP_KEY` jest generowany przy pierwszym starcie i trzymany w wolumenie, a `.dockerignore` nie wpuszcza pliku `.env` do obrazu.
- **Tryb produkcyjny** – `APP_DEBUG=false` i produkcyjny `php.ini`: użytkownik nie widzi szczegółów błędów ani ścieżek plików.

Możliwe rozszerzenie: logowanie i ograniczenie dodawania/edycji/usuwania do zalogowanych użytkowników
(obecnie zapis jest otwarty, chroni go walidacja i limit zapytań).

## Zrzuty ekranu

Lista ofert:

![Lista ofert](docs/screenshots/lista-ofert.jpg)

Formularz dodawania oferty:

![Formularz](docs/screenshots/formularz.jpg)

Widok na telefonie:

<img src="docs/screenshots/telefon.jpg" alt="Widok na telefonie" width="300">

## Struktura projektu (najważniejsze pliki)

```
app/Http/Controllers/Api/OfferController.php   – API REST (CRUD)
app/Http/Requests/OfferRequest.php             – walidacja danych oferty
app/Models/Offer.php                           – model + dozwolone wartości pól
bootstrap/app.php                              – kody błędów API (400, 404)
database/migrations/…create_offers_table.php   – tabela offers
database/seeders/OfferSeeder.php               – przykładowe oferty
routes/api.php, routes/web.php                 – trasy API i stron
resources/views/offers/                        – strony (lista, szczegóły, formularz)
resources/views/components/                    – komponenty Blade wielokrotnego użytku
resources/js/                                  – logika stron (Alpine.js) i wywołania API
resources/scss/                                – motyw Bulmy i własne style
tests/Feature/                                 – testy Pest
Dockerfile, docker/, docker-compose.yml        – obraz produkcyjny (PHP 8.4 + Apache)
.github/workflows/tests.yml                    – automatyczne testy (GitHub Actions)
```
