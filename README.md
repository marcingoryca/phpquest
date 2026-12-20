FULL AI GENERATED PLATFORM at the moment

Use with extreme caution and at own risk

Dostępna w językach polskim i angielskim (przełącznik PL / EN w górnym pasku).

**Polski** | [English](README.en.md)

# PHPQuest

Interaktywna akademia PHP w przeglądarce: **50 lekcji, 10 modułów, prawdziwy edytor kodu i testy, które od razu sprawdzają rozwiązanie**. Bez filmów, bez konta i bez zewnętrznych zależności — całość działa lokalnie na PHP.

## Języki (PL / EN)

- Przełącznik **PL | EN** w górnym pasku zmienia interfejs i treść lekcji bez przeładowania strony.
- Wybrany język zapisuje się w `localStorage` pod kluczem `phpquest-lang`; można też wymusić język parametrem `?lang=en` lub `?lang=pl`.
- Polskie i angielskie zestawy treści (50 lekcji, 10 modułów) są ładowane odpowiednio z `content/modules/` i `content/modules/en/`; backend przełącza język parametrem `lang` w wywołaniach API (`bootstrap`, `run`, `playground`, `solution`, `health`).
- Postęp, osiągnięcia i ustawienia (`phpquest:v1`) są wspólne dla obu języków.
- Wersja angielska obejmuje wszystkie lekcje, zadania, podpowiedzi, komunikaty testów oraz interfejs.

## Co znajdziesz w środku

- **Ścieżka od zera do architektury** — składnia, typy, tablice, funkcje, nowoczesny PHP, HTTP, sesje, OOP, błędy, daty, wyrażenia regularne, PDO/MySQL, testy, bezpieczeństwo i wzorce architektoniczne.
- **Prawdziwe uruchamianie kodu** — każdy test wykonuje się po stronie serwera w izolowanym procesie PHP.
- **Testy zamiast oceniania po oko** — sprawdzanie wyniku, typów, wyjątków, składni i konkretnych fragmentów kodu.
- **Postęp w przeglądarce** — XP, poziomy, serie nauki, statystyki, osiągnięcia i ręcznie zapisywane rozwiązania (`localStorage`).
- **Playground** — swobodne eksperymenty z PHP i gotowe przykłady.
- **Tryb ciemny i jasny**, wyszukiwarka `Ctrl+K`, skróty klawiszowe i pełna obsługa urządzeń mobilnych.
- **Zero CDN** — CodeMirror, fonty i cały interfejs są serwowane lokalnie.

## Wymagania

- **PHP 8.4+** (CLI) z rozszerzeniami: `mbstring`, `pdo_sqlite`, `sqlite3`, `openssl`, `fileinfo`.
- Windows, macOS lub Linux. Nie potrzeba Composera ani Node.js.

Sprawdź środowisko:

```powershell
php -v
php -m
```

## Uruchomienie

W katalogu `phpquest`:

```powershell
# PowerShell
.\start.ps1
```

```bat
:: cmd.exe
start.bat
```

Serwer wystartuje pod adresem **http://127.0.0.1:8123**. Inny port wybierzesz tak:

```powershell
.\start.ps1 -Port 9000
```

```bat
start.bat 9000
```

Ręcznie (bez skryptów):

```powershell
php -S 127.0.0.1:8123 -t public
```

> Otwieraj aplikację przez `http://127.0.0.1:8123/`, a nie przez `file://`. Ćwiczenia wymagają API działającego po stronie serwera.

## Jak to działa

```
phpquest/
├── app/                 logika aplikacji (bez frameworka)
│   ├── bootstrap.php    ścieżki, autoloader, konfiguracja
│   ├── Curriculum.php   ładowanie i porządkowanie treści
│   ├── ExerciseRunner.php  uruchamianie testów deklaratywnych
│   ├── Sandbox.php      izolacja procesu PHP (php.ini, open_basedir)
│   └── harness/         kod pomocniczy wykonywany w piaskownicy
├── content/
│   ├── curriculum.php   manifest ścieżki nauki
│   └── modules/         10 modułów z 50 lekcjami
├── public/
│   ├── index.php        powłoka SPA
│   ├── api.php          endpointy JSON
│   └── assets/          CSS, JS (ES modules), CodeMirror, fonty
├── scripts/
│   └── validate.php     walidacja całego programu nauczania
└── storage/             logi i tymczasowe pliki uruchomień
```

- **Backend** to czysty PHP: brak zależności, prosty autoloader i cztery endpointy API (`bootstrap`, `run`, `playground`, `solution`).
- **Frontend** to waniliowe ES modules: routing po hashu, widoki, edytor CodeMirror i własny system komponentów.
- **Postęp** jest zapisywany wyłącznie lokalnie w przeglądarce. Serwer nie przechowuje danych użytkownika.

### API

| Endpoint | Opis |
| --- | --- |
| `GET api.php?action=bootstrap` | moduły, lekcje, statystyki i definicje osiągnięć (bez rozwiązań) |
| `POST api.php?action=run` | uruchomienie testów lekcji dla przesłanego kodu |
| `POST api.php?action=playground` | swobodne uruchomienie skryptu |
| `POST api.php?action=solution` | rozwiązanie wzorcowe po ukończeniu lekcji |
| `GET api.php?action=health` | diagnostyka środowiska |

## Piaskownica

Kod użytkownika nie jest wykonywany w procesie serwera. Dla każdego uruchomienia powstaje osobny proces PHP z:

- prywatnym `php.ini` i limitem pamięci **128 MB**,
- limitem czasu **3 s** (plus twardy timeout procesu),
- `open_basedir` ograniczonym do katalogu uruchomienia,
- wyłączonymi funkcjami sieciowymi i procesowymi (`exec`, `curl`, `fsockopen`, `mail` itd.),
- limitem rozmiaru kodu i przechwyconego wyjścia.

To wystarcza do bezpiecznej nauki na własnym komputerze, ale **nie traktuj tego jako piaskownicy do publicznego hostingu nieznanych użytkowników**. Przy wdrożeniu produkcyjnym użyj kontenera lub maszyny wirtualnej z dodatkowymi ograniczeniami.

## Dodawanie treści

Lekcje są zwykłymi plikami PHP zwracającymi tablice. Nowy moduł wystarczy dodać do `content/modules/` i wpisać jego identyfikator do `content/curriculum.php`. Każda lekcja zawiera cele, treść teoretyczną, zadanie, kod startowy, podpowiedzi, rozwiązanie i testy (`call`, `output` lub `source`).

Po zmianach uruchom walidator:

```powershell
php scripts/validate.php
```

Wynik powinien kończyć się podsumowaniem `50 OK, 0 FAIL`. Walidator sprawdza strukturę modułów, unikalność identyfikatorów, kompletność pól, poprawność testów oraz to, czy rozwiązania wzorcowe rzeczywiście przechodzą.

## Skróty klawiszowe

| Skrót | Działanie |
| --- | --- |
| `Ctrl+K` / `Cmd+K` | wyszukiwarka lekcji i modułów |
| `Ctrl+Enter` / `Cmd+Enter` | uruchom testy w lekcji lub playgroundzie |
| `Ctrl+Shift+L` | przełącz motyw |
| `Esc` | zamknij okno lub wyszukiwarkę |

## Licencja i uwagi

Projekt edukacyjny. Treść lekcji i kod aplikacji możesz swobodnie rozwijać na własne potrzeby. Postęp trzymany w `localStorage` zniknie po wyczyszczeniu danych witryny — w Ustawieniach możesz go wyeksportować do pliku JSON i zaimportować na innym urządzeniu.
