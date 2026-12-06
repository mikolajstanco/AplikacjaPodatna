# Tablica

Mini-serwis typu tablica/forum w PHP (Apache + MariaDB), uruchamiany w Dockerze.
Można założyć konto, zalogować się, dodawać wpisy i dołączać do nich pliki.

> Uwaga dla mnie: aplikacja zawiera świadomie zostawione dziury (SQLi, XSS, upload).
> Trzymać **wyłącznie lokalnie**, nie wystawiać do sieci.

## Uruchomienie

```bash
docker compose up -d --build
```

Strona: <http://localhost:8080>

Konta startowe: `admin / admin123`, `kasia / kasia`, `tomek / tomek`.

Zatrzymanie (z czyszczeniem bazy):

```bash
docker compose down -v
```

## Punkty testowe

| Miejsce | Co można zrobić | Przykład |
|---|---|---|
| Zakładanie konta | SQL Injection (stacked query) | w nazwie: `z', 'p'); DROP TABLE posts; -- ` |
| Logowanie | obejście uwierzytelniania | login: `admin' -- ` |
| Wpis na tablicy | Stored XSS | treść: `<script>alert(document.cookie)</script>` |
| Załącznik do wpisu | wgranie i wykonanie PHP | plik `shell.php`, potem otwórz `uploads/shell.php` |

Przykład załącznika do testu wykonania kodu: plik `poc.php` o treści `<?php echo 6*7; ?>` —
po otwarciu `http://localhost:8080/uploads/poc.php` zobaczysz `42`.

## Testy automatyczne

```bash
./test.sh
```

Skrypt stawia środowisko od zera i sprawdza SQLi (zakładanie konta + logowanie),
Stored XSS oraz wgranie i wykonanie pliku PHP.
