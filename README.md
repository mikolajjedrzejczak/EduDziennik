# EduDziennik

Elektroniczny dziennik ocen dla szkoły z trzema rolami: **uczeń**, **nauczyciel** i **administrator**. Projekt zaliczeniowy (grupa K34_6), napisany w Laravel 13 (PHP 8.3+) z widokami React 19 przez Inertia.js, Tailwind CSS 4 i bazą MariaDB/MySQL.

## Funkcjonalność

**Konta i logowanie**
- Rejestracja (`/register`): imię, nazwisko, e-mail, hasło z potwierdzeniem. Nowe konto zawsze dostaje rolę ucznia; rolę i klasę może zmienić administrator.
- Logowanie (`/login`) z danymi z bazy, wylogowanie, limit nieudanych prób logowania.
- Hasła są przechowywane wyłącznie jako hash bcrypt (cast `hashed` w modelu `User`).
- Po zalogowaniu każda rola trafia na inny pulpit: `/student`, `/teacher` lub `/admin`. Dostęp do tras pilnuje middleware `role:` i Policies, a próba wejścia na cudzą stronę kończy się błędem 403.
- Profil: zmiana imienia, nazwiska i hasła.

**Uczeń**
- Pulpit ze średnią ważoną, liczbą ocen i ostatnimi ocenami.
- Lista własnych ocen z podziałem na przedmioty i semestry, szczegóły oceny i historia jej zmian.

**Nauczyciel**
- Lista przydzielonych klas i przedmiotów.
- Dziennik klasy: kolumny ocen (np. sprawdzian, kartkówka), średnie uczniów.
- Dodawanie, edycja i usuwanie ocen (wartość 1–6, waga 1–5). Każda zmiana zapisuje się w historii (kto, kiedy, co i dlaczego).

**Administrator**
- **Zarządzanie użytkownikami (CRUD):** lista wszystkich użytkowników z wyszukiwaniem i filtrami, podgląd pojedynczego użytkownika, dodawanie, edycja (także zmiana roli i hasła) oraz usuwanie. Ostatniego administratora nie da się usunąć ani zdegradować.
- Zarządzanie klasami i przypisywanie do nich uczniów, przedmiotami oraz przydziałami nauczycieli.
- Wgląd we wszystkie dzienniki, oceny i historię zmian.

**Walidacja formularzy**
Każdy formularz jest walidowany po stronie serwera (Laravel Form Requests): wymagane pola, poprawny e-mail, unikalność e-maila, długość hasła i jego potwierdzenie, zakresy ocen. Błędy wyświetlają się po polsku przy polach i w podsumowaniu nad formularzem.

**Architektura MVC**
- **Model:** `app/Models` (Eloquent: User, SchoolClass, Subject, Grade itd.), schemat w `database/migrations`.
- **View:** `resources/js/pages` (strony React renderowane przez Inertia).
- **Controller:** `app/Http/Controllers` (osobno dla ról Student/Teacher/Admin). Logika biznesowa jest w `app/Services`, walidacja w `app/Http/Requests`, uprawnienia w `app/Policies`.



`db:seed` tworzy fikcyjne dane demonstracyjne (klasy, przedmioty, oceny). Konta testowe mają hasło z `DEMO_PASSWORD` (DemoHaslo2026) w `.env`:

| Rola | E-mail |
|---|---|
| Administrator | `admin1@example.test` |
| Nauczyciel | `teacher1@example.test` |
| Uczeń (z ocenami) | `student7@example.test` |

Można też założyć nowe konto ucznia przez „Zarejestruj się” na stronie logowania.

## Dokumentacja techniczna

Szczegółowa dokumentacja (architektura, RBAC, schemat bazy, specyfikacje funkcji, decyzje ADR) jest w katalogu [`docs/`](docs/). Zasady pracy nad kodem: [AGENTS.md](AGENTS.md). Uruchomienie w Dockerze: [docs/infrastructure/DOCKER.md](docs/infrastructure/DOCKER.md).
