# Prezentacja — Moduł 2: Ochrona

Projekt LaTeX (Beamer) z prezentacją podsumowującą laboratorium: trzy podatności
aplikacji webowej (SQL Injection, XSS, upload → RCE), dowody z działania oraz
mechanizmy ochronne w ujęciu „jak jest / jak powinno być".

## Struktura

```
prezentacja/
├── main.tex            # cała prezentacja
└── figures/            # zrzuty ekranu
    ├── sqli_query.png  # echo zapytania SQL w formularzu logowania
    ├── xss_alert.png   # trwały XSS — alert(1337)
    └── shell_rce.png   # wgrany shell.php wykonuje polecenia
```

## Jak zbudować PDF

### Overleaf (najprościej)
1. Spakuj folder `prezentacja/` do ZIP i wgraj jako nowy projekt (New Project → Upload Project).
2. Ustaw `main.tex` jako plik główny, kompilator **pdfLaTeX**.
3. Kliknij *Recompile*.

### Lokalnie
```bash
cd prezentacja
latexmk -pdf main.tex      # albo: pdflatex main.tex  (dwa razy — przez spis treści)
```
Wymagane pakiety: `beamer`, `babel` (polski), `listings`, `booktabs`, `hyperref`,
oraz **motyw `Simple`** (ten sam, co w Twoim szablonie).

> **Jeśli motyw `Simple` nie jest zainstalowany** — w `main.tex`, linia 2:
> zamień `\usetheme{Simple}` na `\usetheme{default}`. Reszta zadziała bez zmian.

## Zrzuty ekranu

Trzy zrzuty są już w `figures/` (z naszych pokazów). Jeśli chcesz, możesz je
podmienić na własne albo **dołożyć kolejne** — wystarczy wrzucić PNG do `figures/`
i dodać `\includegraphics{nazwa.png}` na slajdzie.

Propozycje dodatkowych zrzutów (łatwe do zrobienia na żywej apce):
- czysta strona logowania / tablicy (stan wyjściowy),
- wynik `UNION SELECT` z naszymi hasłami (`Jamniki15, admin123, …`),
- zrzut bazy przez shell (`php -r '... SELECT ... FROM users'`),
- wariant **zabezpieczony** z tym samym ładunkiem (payload jako zwykły tekst).

Format: tylko **PNG/JPG** (pdfLaTeX nie czyta `.webp` — konwersja: `sips -s format png plik.webp --out plik.png`).

## Uwaga

Nie udało mi się skompilować projektu tutaj (brak LaTeX-a na tej maszynie),
więc PDF-a zbuduj u siebie (Overleaf/local). Kod jest pisany pod pdfLaTeX,
listingi z polskimi znakami mają mapowanie `literate`, a ramki z kodem są `fragile`.
