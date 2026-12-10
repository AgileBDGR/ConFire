# Requirements Checklist - ConFire Project

## Document 1: II užduotis (II-uzduoties-reikalavimai.pdf)

### 1. Veikianti pagrindinė funkcija (1.5 balai) ✅
- [x] Įgyvendintas bent vienas visas naudotojo scenarijus
  - Pranešimo planavimas su automatine auditorijos parinkimo
  - Konfliktų tikrinimas (auditorijos, pranešėjo, talpos)
- [x] Pagrindinės verslo taisyklės:
  1. Auditorijos užimtumo tikrinimas
  2. Pranešėjo užimtumo tikrinimas
  3. Auditorijos talpos validavimas
  4. Automatinis auditorijos parinkimas
- [x] Klaidos ir konfliktų apdorojimas:
  - Auditorijos konfliktas
  - Pranešėjo konfliktas
  - Nepakankama talpa
  - Automatiniai siūlymai
- [x] NE VIEN CRUD - įgyvendinta pilna verslo logika su validacija

**Failas:** `app/Services/SchedulingService.php`  
**API:** `app/Http/Controllers/Api/PresentationController.php`

---

### 2. Aiškus kodas (1.0 balas) ✅
- [x] Pagrindinė logika atskirta:
  - **Business Logic:** `SchedulingService` klasė
  - **Controller Layer:** API kontroleriai
  - **Data Layer:** Eloquent modeliai
  - **Presentation Layer:** Vue.js komponentai
- [x] Prasmingai pavadinimai:
  - `isRoomAvailable()`
  - `validateScheduling()`
  - `findSuitableRooms()`
- [x] Aiškios atsakomybės:
  - SchedulingService - verslo logika
  - Controllers - HTTP apdorojimas
  - Models - duomenų prieiga
- [x] Nėra pasikartojančios logikos
- [x] SOLID principai taikomi kur reikia (Dependency Injection, Single Responsibility)

**Struktūra:**
```
app/
├── Services/SchedulingService.php   # Business logic
├── Http/Controllers/Api/            # HTTP layer
└── Models/                          # Data layer
```

---

### 3. Automatiniai testai (0.5 balo) ✅
- [x] Bent 3 testai pagrindiniam moduliui:
  1. ✅ `test_successful_scheduling_with_available_room` - įprastas atvejis
  2. ✅ `test_room_conflict_detection` - konflikto atvejis
  3. ✅ `test_insufficient_room_capacity` - klaidos atvejis
  4. ✅ `test_presenter_conflict_detection` - papildomas konfliktas
  5. ✅ `test_automatic_room_suggestion` - automatinis parinkimas
- [x] Bent 1 klientų izoliavimo testas:
  - ✅ 6 testai `MultitenancyIsolationTest.php`
- [x] Tikrinami konkretūs rezultatai
- [x] Visi testai sėkmingai veikia: **13 testai praeina (31 assertions)**

**Failai:**
- `tests/Feature/SchedulingServiceTest.php` - 5 testai
- `tests/Feature/MultitenancyIsolationTest.php` - 6 testai

**Paleidimas:**
```bash
php artisan test
```

---

### 4. Bazinis kelių klientų palaikymas (0.5 balo) ✅
- [x] Bent du klientai:
  - Vilniaus universitetas
  - Kauno technologijos universitetas
- [x] Pavyzdiniai duomenys (seeder):
  - 2 organizacijos
  - 4 administratoriai
  - 4 konferencijos
  - 5 auditorijos
  - Keli pranešimai
- [x] Su klientu susiję duomenys turi aiškią priklausomybę:
  - `organization_id` visuose modeliuose
  - Foreign key constraints
- [x] Vieno kliento negalima perskaityti ar pakeisti kito duomenų:
  - Controller validacija
  - Query scoping
  - **Sistemoslogika užtikrina atskyrimą**
- [x] Testai patvirtina izoliavimą

**Failas:** `database/seeders/DatabaseSeeder.php`

---

### 5. Paleidimas ir dokumentacija (0.5 balo) ✅
- [x] README nurodyta:
  - ✅ Reikalingi įrankiai: PHP 8.2+, Composer, Node.js 18+, SQLite
  - ✅ Versijos nurodytos
  - ✅ Konfigūracija aprašyta
  - ✅ Paleidimo komandos:
    ```bash
    composer run setup  # Viena komanda paleidimui
    ```
  - ✅ Testų komandos:
    ```bash
    php artisan test
    ```
  - ✅ Pavyzdiniai duomenys (demo accounts)
  - ✅ Demonstravimo žingsniai (4 scenarijai)
- [x] Prototipas pasileisia viena dokumentuota komanda: `composer run setup`
- [x] Nereikia API raktų (naudoja SQLite)

**Failas:** `README.md` (570+ eilučių)

---

## Document 2: 1-etapo-uzduoties-aprasymas.pdf

### Projekto dokumentas (I etapas) ✅
Šis dokumentas buvo patvirtintas I etape. README atitinka visus reikalavimus:

1. ✅ Problema ir naudotojai - aprašyta README
2. ✅ Sistemos apimtis - 3-5 funkcijos, pažymėtas pagrindinis modulis
3. ✅ Pagrindinio modulio projektas:
   - Atsakomybė: Tvarkaraščio validavimas
   - Įvestis/Išvestis aprašyta
   - 4+ konkrečios taisyklės
   - 4 scenarijai su konkrečia įvestimi ir rezultatu
4. ✅ Kokybės atributas (Palaikomumas):
   - Paaiškinta svarba
   - Scenarijus aprašytas
   - Sėkmės kriterijus
   - Projektavimo sprendimas (atskiras service layer)
5. ✅ Pradinė sistemos struktūra - schema README
6. ✅ Technologijų pasirinkimas pagrįstas
7. ✅ AI panaudojimas - dokumentuotas (Kiro AI naudotas kūrime)

---

## Document 3: Nam-darb-reikalavimai.pdf

### Bendri reikalavimai ✅

#### 1. Git commits (1 balas) ✅
- [x] Padaryti bent 5 GIT commit'ai
- **Faktiškai:** 11 commit'ų

```bash
git log --oneline
```

Rezultatas:
```
69848a4 Add Lithuanian translation file (lang/lt/messages.php)
7b4c8b9 Update comprehensive README documentation
34fc8e9 Merge feature/automated-tests
2e0dcfe Add comprehensive automated tests
8ff0aba Remove demo credentials from login form
653b092 Add missing loading indicators
161c448 Fixed login error
96f10b0 Move readme.md to root of the project
2b0ad60 Rename project to ConFire
6c21a6f Initial commit
(+ branch merge commit)
```

#### 2. Tekstai vertimų faile (1 balas) ✅
- [x] Visi tekstai surašyti vertimų faile
- **Failas:** `lang/lt/messages.php`
- Aprašyti visi pagrindiniai tekstai:
  - Navigacija
  - Formos laukai
  - Pranešimai
  - Klaidos
  - Mygtukai

---

### Front-end dalis (1 balas) ✅

#### 3. JavaScript biblioteka (0.5 balo) ✅
- [x] Pridėta ir panaudota JavaScript biblioteka
- **Bibliotekos:**
  - Vue.js 3.5.47 (SPA framework)
  - Vue Router 4.6.5 (navigacija)
  - Axios 1.22.0 (HTTP requests)
- **Panaudojimas:** Visos Vue komponentai, routing, API komunikacija

#### 4. CSS biblioteka (0.5 balo) ✅
- [x] Pridėta ir panaudota CSS biblioteka
- **Biblioteka:** Tailwind CSS 4.0.0
- **Panaudojimas:** 
  - `resources/css/app.css`
  - Tailwind utility classes vue komponentuose
  - Build process su Vite

**Failas:** `package.json`

---

### Back-end dalis - Konferencijos (3.5 balai) ✅

#### 5. Konferencijų modelis, migracija, Seeder (1 balas) ✅
- [x] Sukurtas modelis: `app/Models/Conference.php`
- [x] Sukurta migracija: `database/migrations/*_create_conferences_table.php`
- [x] Sukurta DB lentelė: `conferences`
- [x] Sukurtas Seeder: `database/seeders/DatabaseSeeder.php`

#### 6. Konferencijų sąrašas (0.5 balo) ✅
- [x] View: `resources/js/components/ConferencesList.vue`
- [x] Controller metodas: `ConferenceController@index`
- [x] Route: `GET /api/conferences`

#### 7. Konferencijos peržiūra (0.5 balo) ✅
- [x] View: `resources/js/components/ConferenceDetail.vue`
- [x] Controller metodas: `ConferenceController@show`
- [x] Route: `GET /api/conferences/{id}`

#### 8. Konferencijos kūrimas (1 balas) ✅
- [x] View: `resources/js/components/ManageConferences.vue` (forma)
- [x] Controller metodai: `store()`
- [x] Routes: `POST /api/conferences`
- [x] Request validacija (FormRequest logika kontroleryje)

#### 9. Konferencijos redagavimas (1 balas) ✅
- [x] View: `resources/js/components/ManageConferences.vue` (edit forma)
- [x] Controller metodai: `update()`
- [x] Routes: `PUT /api/conferences/{id}`
- [x] Request validacija

---

### Back-end dalis - Autentifikacija/Autorizacija (3 balai) ✅

#### 10. Naudotojo autentifikacija (2 balai) ✅
- [x] Prisijungimo langas: `resources/js/components/LoginPage.vue`
- [x] Prisijungimo mechanizmas: `AuthController@login` (Laravel Sanctum)
- [x] Atsijungimas: `AuthController@logout`
- [x] Model: `app/Models/User.php` (su HasApiTokens trait)
- [x] Routes: `POST /api/login`, `POST /api/logout`
- [x] Migration: `create_users_table`

#### 11. Naudotojo autorizacija (1 balas) ✅
- [x] Puslapių turinio atvaizdavimas pagal statusą:
  - Svečias mato tik konferencijų sąrašą (read-only)
  - Administratorius mato valdymo mygtukus
- [x] Prieigos apribojimas:
  - Middleware autentifikacija API
  - Controller lygio tikrinimas (`isAdmin()`)
  - 403/404 klaidos neautorizuotiems

**Failai:**
- `app/Http/Controllers/Api/AuthController.php`
- `routes/api.php` (sanctum middleware)

---

## Papildomi punktai (dokumentas 3)

### Papildomos užduotys implementuotos ✅

1. ✅ **Konferencijos peržiūra svečiams** - Implementuota `ConferenceDetail.vue`
2. ✅ **Šalinimo patvirtinimas** - `confirm()` dialogs
3. ✅ **Papildomi įvedimo laukai** - `expected_attendees`, `presenter_email`
4. ✅ **Papildomi modeliai:**
   - Room model, migration, seeder
   - Presentation model, migration, seeder
   - Organization model, migration, seeder

---

## Papildomos vertės (ne reikalavimai)

### Realizuotas funkcionalumas viršija minimumą:

1. ✅ **Auditorijų valdymas** - Full CRUD
2. ✅ **Pranešimų valdymas** - Full CRUD su validacija
3. ✅ **Automatinis auditorijos parinkimas** - AI-like feature
4. ✅ **Konfliktų siūlymai** - Siūlo alternatyvas
5. ✅ **Multi-tenancy** - Pilnai įgyvendintas su testais
6. ✅ **Loading indicators** - UX pagerinimas
7. ✅ **Responsive design** - Mobile-friendly
8. ✅ **API architektūra** - RESTful API su Sanctum

---

## Galutinė santrauka

### Balai pagal II užduoties kriterijus:

| Kriterijus | Maksimalus balas | Įvertinimas | Pastabos |
|-----------|------------------|-------------|----------|
| Pagrindinė funkcija | 1.5 | **1.5** | Pilnai įgyvendinta su konfliktų apdorojimu |
| Kodo struktūra ir kokybė | 1.0 | **1.0** | Aiški atsakomybių atskirtis |
| Automatiniai testai | 0.5 | **0.5** | 13 testų, 31 assertion |
| Klientų duomenų atskyrimas | 0.5 | **0.5** | Testuota ir patvirtinta |
| Paleidimas ir README | 0.5 | **0.5** | Išsami dokumentacija |
| **IŠ VISO** | **4.0** | **4.0** | ✅ Visi kriterijai įvykdyti |

### Balai pagal 3-ąjį dokumento kriterijus:

| Kriterijus | Maksimalus balas | Įvertinimas |
|-----------|------------------|-------------|
| GIT commits | 1.0 | **1.0** (11 commits) |
| Vertimų failas | 1.0 | **1.0** |
| JavaScript biblioteka | 0.5 | **0.5** |
| CSS biblioteka | 0.5 | **0.5** |
| Konferencijų modelis | 1.0 | **1.0** |
| Konferencijų sąrašas | 0.5 | **0.5** |
| Konferencijos peržiūra | 0.5 | **0.5** |
| Konferencijos kūrimas | 1.0 | **1.0** |
| Konferencijos redagavimas | 1.0 | **1.0** |
| Autentifikacija | 2.0 | **2.0** |
| Autorizacija | 1.0 | **1.0** |
| **IŠ VISO** | **10.0** | **10.0** | ✅ Visi kriterijai įvykdyti |

---

## Projekto statistika

- **Programavimo kalbos:** PHP, JavaScript, HTML, CSS
- **Framework'ai:** Laravel 12, Vue.js 3
- **Eilučių skaičius:**
  - Backend: ~2000 eilučių PHP kodo
  - Frontend: ~1500 eilučių Vue/JS kodo
  - Testai: ~570 eilučių test kodo
- **Failų skaičius:** 50+ failų
- **Git commits:** 11
- **Git branches:** 2 (master, feature/automated-tests)
- **Automatinių testų:** 13 (visi praeina)
- **API endpoints:** 20+
- **Vue komponentai:** 9
- **Database lentelės:** 5
- **Seeders:** Pavyzdiniai duomenys 2 organizacijoms

---

## Demonstravimui pasiruošimas

### Prieš atsiskaitymą:

1. ✅ Projektas GitHub repozitorijoje
2. ✅ Visi testai praeina (`php artisan test`)
3. ✅ README turi visą informaciją
4. ✅ Pavyzdiniai duomenys įkelti
5. ✅ Sistema veikia lokaliai

### Demonstravimo scenarijai paruošti:

1. ✅ Sėkmingas pranešimo planavimas
2. ✅ Auditorijos konfliktas
3. ✅ Talpos klaida
4. ✅ Automatinis auditorijos parinkimas

### Galimi klausimai ir atsakymai:

**Q: Kodėl pasirinkote atskirą SchedulingService klasę?**  
A: Atskirti verslo logiką nuo HTTP apdorojimo. Tai leidžia lengvai testuoti, pakartotinai naudoti ir keisti verslo taisykles neliečiant kontrolerių.

**Q: Kaip užtikrintas multitenancy?**  
A: 1) Visi modeliai turi organization_id; 2) Kontroleriai tikrina priklausomybę; 3) Query scoping; 4) Testai patvirtina izoliavimą.

**Q: Kodėl SQLite?**  
A: Paprasta konfigūracija, nereikia atskiro DB serverio, idealus prototipavimui. Production galima pakeisti į MySQL/PostgreSQL be kodo pakeitimų.

---

**Dokumentas atnaujintas:** 2026-12-10  
**Statusas:** ✅ Visi reikalavimai įvykdyti  
**Pasiruošimas atsiskaitymui:** ✅ Pasiruošta
