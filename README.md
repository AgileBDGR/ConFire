# Konferencijų Tvarkaraščio ir Auditorijų Planavimo Sistema (ConFire)

Sistema, skirta universitetams, įmonėms ar organizacijoms, kurios organizuoja konferencijas.

## Funkcionalumas

### Pagrindiniai naudotojai
- **Organizacijos administratorius** – valdo savo konferencijas ir tvarkaraščius
- **Svečias** – gali peržiūrėti konferencijas ir jų tvarkaraščius

### Pagrindinis modulis
**Tvarkaraščio tikrinimas ir auditorijų parinkimas** su automatine konfliktų aptikimu ir verslo taisyklių validavimu.

### Verslo logikos taisyklės
1. **Auditorijos užimtumo tikrinimas** - Viena auditorija negali būti rezervuota dviem pranešimams tuo pačiu metu
2. **Pranešėjo užimtumo tikrinimas** - Tas pats pranešėjas negali vienu metu skaityti dviejų pranešimų
3. **Auditorijos talpos validavimas** - Auditorijos talpa negali būti mažesnė už numatomą dalyvių skaičių
4. **Automatinis auditorijos parinkimas** - Sistema gali automatiškai parinkti mažiausią tinkamą laisvą auditoriją

### Konfliktų apdorojimas
Sistema tikrina ir praneša apie:
- Auditorijos užimtumą (dvigubas rezervavimas)
- Pranešėjo užimtumą (du pranešimai vienu metu)
- Nepakankamą auditorijos talpą
- Siūlo alternatyvias laisvas auditorijas

## Technologijos

### Backend
- **PHP 8.2+** - Programavimo kalba
- **Laravel 12** - Backend framework
- **SQLite** - Duomenų bazė (lengvam paleidimui)
- **Laravel Sanctum** - API autentifikacija

### Frontend
- **Vue.js 3** - Frontend framework
- **Vue Router 4** - Navigacija
- **Axios** - HTTP užklausos
- **Vite** - Build įrankis

### Pasirinkimo pagrindimas
- **Laravel** - populiarus, gerai dokumentuotas PHP framework su galingais ORM ir autentifikacijos įrankiais
- **Vue.js** - reaktyvus frontend framework, lengvai integruojamas su Laravel
- **SQLite** - paprasta konfigūracija, nereikia atskiro DB serverio, idealus prototipavimui
- **Sanctum** - paprasta API autentifikacija su token'ais, puikiai tinka SPA aplikacijoms

## Įdiegimas ir paleidimas

### Reikalavimai
- **PHP** 8.2 arba naujesnis
- **Composer** (PHP paketų valdytojas)
- **Node.js** 18+ ir npm
- **SQLite** (paprastai įdiegtas su PHP)

### Automatinis paleidimas (viena komanda)

Po reikalingų įrankių įdiegimo, projektas paleidžiamas viena komanda:

```bash
composer run setup
```

Ši komanda automatiškai:
1. Instaliuoja PHP priklausomybes
2. Sukuria `.env` failą iš pavyzdžio
3. Sugeneruoja aplikacijos raktą
4. Paleidžia migracijas ir įkelia pavyzdinius duomenis
5. Instaliuoja Node.js priklausomybes
6. Sukompiliuoja frontend

### Rankinis paleidimas (žingsnis po žingsnio)

Jei reikia atlikti žingsnius atskirai:

#### 1. Backend konfigūracija

```bash
# Instaliuoti backend priklausomybes
composer install

# Sukurti .env failą
cp .env.example .env

# Sugeneruoti aplikacijos raktą
php artisan key:generate

# Paleisti migracijas ir seed'inimą
php artisan migrate:fresh --seed
```

#### 2. Frontend konfigūracija

```bash
# Instaliuoti frontend priklausomybes
npm install

# Sukompiliuoti frontend (production)
npm run build

# ARBA paleisti development režimu su hot reload
npm run dev
```

#### 3. Serverio paleidimas

```bash
php artisan serve
```

Aplikacija bus prieinama adresu: **http://localhost:8000**

### Testų paleidimas

```bash
# Paleisti visus testus
php artisan test

# Paleisti su code coverage
php artisan test --coverage

# Paleisti tik pagrindinį modulį
php artisan test --filter=SchedulingServiceTest

# Paleisti tik multitenancy testus
php artisan test --filter=MultitenancyIsolationTest
```

## Pavyzdiniai duomenys ir demonstravimas

### Demo prisijungimo duomenys

Sistema automatiškai sukuria dvi organizacijas su administratoriais ir pavyzdiniais duomenimis:

#### Vilniaus universitetas
- **Administratorius**: admin@vu.lt / password
- **Svečias**: guest@vu.lt / password
- 2 konferencijos
- 3 auditorijos
- Keli pranešimai

#### Kauno technologijos universitetas
- **Administratorius**: admin@ktu.lt / password
- **Svečias**: guest@ktu.lt / password
- 2 konferencijos
- 2 auditorijos
- Keli pranešimai

**Pastaba:** Registruojantis galite įvesti bet kokią organizacijos pavadinimą. Sistema automatiškai sukurs naują organizaciją arba priskirs jus esamai, jei toks pavadinimas jau egzistuoja.

### Demonstravimo scenarijai

#### 1. Sėkmingas pranešimo planavimas
**Įvestis:**
- Laisva auditorija: "301 auditorija"
- Laikas: 2026-12-15 10:00-11:00
- Dalyviai: 50
- Auditorijos talpa: 100

**Laukiamas rezultatas:**
- Pranešimas sėkmingai įtraukiamas į tvarkaraštį
- Auditorija pažymėta kaip užimta tuo laiku

**Demonstravimo žingsniai:**
1. Prisijungti kaip admin@vu.lt
2. Eiti į "Pranešimai" > "Naujas pranešimas"
3. Užpildyti formą aukščiau nurodytais duomenimis
4. Paspausti "Išsaugoti"
5. Patvirtinti, kad pranešimas atsirado sąraše

#### 2. Auditorijos konfliktas (ribinis atvejis)
**Įvestis:**
- Auditorija, kuri jau užimta: "301 auditorija"
- Laikas, kuris persidengia: 2026-12-15 10:30-11:30
- Dalyviai: 40

**Laukiamas rezultatas:**
- Sistema neleidžia išsaugoti
- Rodomas klaidos pranešimas: "Auditorija šiuo metu jau užimta"
- Siūlomos alternatyvios laisvos auditorijos

**Demonstravimo žingsniai:**
1. Bandyti sukurti pranešimą persidengiančiu laiku
2. Pamatyti klaidos pranešimą
3. Paspausti "Siūlyti auditorijas"
4. Pasirinkti vieną iš pasiūlytų auditorijų
5. Sėkmingai išsaugoti

#### 3. Talpos klaida
**Įvestis:**
- Auditorija: "201 laboratorija" (talpa: 20)
- Laikas: 2026-12-16 14:00-15:00
- Dalyviai: 50 (viršija talpą)

**Laukiamas rezultatas:**
- Sistema neleidžia išsaugoti
- Rodomas klaidos pranešimas: "Auditorijos talpa nepakankama planuojamam dalyvių skaičiui"

**Demonstravimo žingsniai:**
1. Bandyti sukurti pranešimą su daugiau dalyvių nei telpa
2. Pamatyti validacijos klaidą
3. Paspausti "Siūlyti auditorijas" - sistema pasiūlys didesnes auditorijas

#### 4. Automatinis auditorijos parinkimas
**Įvestis:**
- Nepasirinkta auditorija (palikta tuščia)
- Laikas: 2026-12-17 09:00-10:00
- Dalyviai: 30

**Laukiamas rezultatas:**
- Sistema automatiškai parenka mažiausią tinkamą laisvą auditoriją
- Pranešimas sėkmingai išsaugotas

**Demonstravimo žingsniai:**
1. Sukurti pranešimą nepassirenkant auditorijos
2. Sistema automatiškai priskiria tinkamą auditoriją
3. Patvirtinti, kad priskirta optimali auditorija

## Multi-tenancy (kelių klientų palaikymas)

### Duomenų izoliavimas

Kiekviena organizacija (**klientas**) mato ir valdo **tik savo** duomenis:
- Konferencijas
- Auditorijas
- Pranešimus

**Svečiai** gali matyti **visų** organizacijų konferencijas (read-only), bet negali jų redaguoti.

### Implementacija

Duomenų izoliavimas užtikrinamas **sistemos logikos lygmenyje**:

1. **Modelių scoping** - Kiekvienas CRUD veiksmas tikrina `organization_id`
2. **Controller validacija** - API kontroleriai tikrina prieigą prieš grąžindami duomenis
3. **Foreign key constraints** - DB lygmenyje užtikrinta duomenų integracija

### Testai

Multitenancy izoliavimas testuojamas `MultitenancyIsolationTest` klasėje:
- Organizacija A negali redaguoti Organizacijos B konferencijų
- Organizacija A negali redaguoti Organizacijos B auditorijų
- Organizacija A negali ištrinti Organizacijos B pranešimų
- Auditorijų siūlymai apriboti tik organizacijos auditorijiomis
- Negalima sukurti pranešimo kitos organizacijos konferencijoje

## Automatiniai testai

Projektas turi **15 automatinių testų** (45 assertions):

### Pagrindinio modulio testai (5 testai)

#### `SchedulingServiceTest.php`

1. **test_successful_scheduling_with_available_room** (įprastas atvejis)
   - Tikrina sėkmingą pranešimo planavimą su laisva auditorija
   - Validuoja auditorijos prieinamumą ir talpą

2. **test_room_conflict_detection** (konflikto atvejis)
   - Tikrina auditorijos užimtumo aptikimą
   - Validuoja, kad sistema neleidžia dvigubo rezervavimo

3. **test_insufficient_room_capacity** (klaidos atvejis)
   - Tikrina talpos validavimą
   - Validuoja, kad sistema atsisako per mažos auditorijos

4. **test_presenter_conflict_detection** (papildomas konflikto atvejis)
   - Tikrina pranešėjo užimtumo aptikimą
   - Validuoja, kad tas pats pranešėjas negali turėti 2 pranešimų vienu metu

5. **test_automatic_room_suggestion** (automatinio parinkimo testas)
   - Tikrina automatinį auditorijos parinkimą
   - Validuoja, kad pasiūlomos tik tinkamos ir laisvos auditorijos
   - Tikrina rikiavimą pagal talpą (mažiausia tinkama pirma)

### Multitenancy izoliavimo testai (6 testai)

#### `MultitenancyIsolationTest.php`

1. **test_organization_cannot_access_other_organizations_conferences**
   - Tikrina, kad Org1 negali redaguoti Org2 konferencijų

2. **test_organization_cannot_access_other_organizations_rooms**
   - Tikrina, kad Org1 negali redaguoti Org2 auditorijų

3. **test_organization_cannot_modify_other_organizations_presentations**
   - Tikrina, kad Org1 negali ištrinti Org2 pranešimų

4. **test_organizations_only_see_their_own_data**
   - Tikrina, kad list endpointai grąžina tik organizacijos duomenis

5. **test_room_suggestions_scoped_to_organization**
   - Tikrina, kad auditorijų siūlymai apriboti organizacija

6. **test_cannot_create_presentation_in_other_organizations_conference**
   - Tikrina, kad negalima sukurti pranešimo kitos org. konferencijoje

### Registracijos testai (2 testai)

#### `RegistrationTest.php`

1. **test_user_can_register_with_new_organization**
   - Tikrina, kad vartotojas gali registruotis įvesdamas naują organizacijos pavadinimą
   - Sistema automatiškai sukuria naują organizaciją

2. **test_user_can_register_with_existing_organization**
   - Tikrina, kad vartotojas gali registruotis su egzistuojančios organizacijos pavadinimu
   - Sistema nesukuria duplikato, o priskiria prie esamos organizacijos

### Paleidimas

```bash
# Visi testai (15 testų)
php artisan test

# Konkretus testas su detaliais
php artisan test --filter=test_room_conflict_detection

# Su output
php artisan test --testdox
```

## Projekto struktūra

```
ConFire/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Api/
│   │           ├── AuthController.php          # Autentifikacija
│   │           ├── ConferenceController.php    # Konferencijų valdymas
│   │           ├── OrganizationController.php  # Organizacijų API
│   │           ├── PresentationController.php  # Pranešimų valdymas
│   │           └── RoomController.php          # Auditorijų valdymas
│   ├── Models/
│   │   ├── Conference.php                      # Konferencijos modelis
│   │   ├── Organization.php                    # Organizacijos modelis
│   │   ├── Presentation.php                    # Pranešimo modelis
│   │   ├── Room.php                            # Auditorijos modelis
│   │   └── User.php                            # Naudotojo modelis
│   └── Services/
│       └── SchedulingService.php               # PAGRINDINIS MODULIS - Verslo logika
├── database/
│   ├── migrations/                             # DB struktūra
│   └── seeders/
│       └── DatabaseSeeder.php                  # Pavyzdiniai duomenys
├── resources/
│   ├── css/
│   │   └── app.css                             # Stiliai
│   ├── js/
│   │   ├── components/                         # Vue komponentai
│   │   │   ├── AdminDashboard.vue              # Admin dashboard
│   │   │   ├── ConferenceDetail.vue            # Konferencijos detalės
│   │   │   ├── ConferencesList.vue             # Konferencijų sąrašas
│   │   │   ├── HomePage.vue                    # Pagrindinis puslapis
│   │   │   ├── LoginPage.vue                   # Prisijungimas
│   │   │   ├── ManageConferences.vue           # Konferencijų valdymas
│   │   │   ├── ManagePresentations.vue         # Pranešimų valdymas
│   │   │   ├── ManageRooms.vue                 # Auditorijų valdymas
│   │   │   └── RegisterPage.vue                # Registracija
│   │   ├── App.vue                             # Root komponentas
│   │   └── app.js                              # JS entry point
│   └── views/
│       └── app.blade.php                       # HTML šablonas
├── routes/
│   ├── api.php                                 # API maršrutai
│   └── web.php                                 # Web maršrutai
├── tests/
│   ├── Feature/
│   │   ├── MultitenancyIsolationTest.php       # Izoliavimo testai
│   │   └── SchedulingServiceTest.php           # Pagrindinio modulio testai
│   └── Unit/
└── README.md                                   # Ši dokumentacija
```

### Atsakomybių atskyrimas

#### Presentation Layer (Frontend - Vue.js)
- Naudotojo sąsaja
- Vartotojo įvesties surinkimas
- Duomenų atvaizdavimas

#### Controller Layer (Laravel Controllers)
- HTTP užklausų apdorojimas
- Autorizacijos tikrinimas
- Request validacija
- Response formavimas

#### Business Logic Layer (SchedulingService)
- **PAGRINDINĖ VERSLO LOGIKA**
- Konfliktų tikrinimas
- Auditorijų siūlymai
- Verslo taisyklių validavimas
- Nepriklausomas nuo UI ir duomenų saugojimo

#### Data Layer (Eloquent Models)
- Duomenų bazės prieiga
- Relationships
- Query scoping

## API Endpoints

### Autentifikacija
- `POST /api/register` - Registracija (priima organization_name kaip tekstą)
- `POST /api/login` - Prisijungimas
- `POST /api/logout` - Atsijungimas
- `GET /api/user` - Gauti prisijungusio vartotojo duomenis

### Organizacijos (Public)
- `GET /api/organizations` - Gauti visas organizacijas
- `GET /api/organizations/{id}` - Gauti organizaciją

### Konferencijos
- `GET /api/conferences` - Gauti konferencijas (scoped to organization for admin)
- `GET /api/conferences/{id}` - Gauti konferenciją
- `POST /api/conferences` - Kurti konferenciją (admin only)
- `PUT /api/conferences/{id}` - Redaguoti konferenciją (admin only)
- `DELETE /api/conferences/{id}` - Ištrinti konferenciją (admin only)

### Auditorijos
- `GET /api/rooms` - Gauti auditorijas (scoped to organization for admin)
- `GET /api/rooms/{id}` - Gauti auditoriją
- `POST /api/rooms` - Kurti auditoriją (admin only)
- `PUT /api/rooms/{id}` - Redaguoti auditoriją (admin only)
- `DELETE /api/rooms/{id}` - Ištrinti auditoriją (admin only)

### Pranešimai (Pagrindinis modulis)
- `GET /api/presentations` - Gauti pranešimus
- `GET /api/presentations/{id}` - Gauti pranešimą
- `POST /api/presentations` - **Kurti pranešimą su validacija** (admin only)
- `PUT /api/presentations/{id}` - **Redaguoti pranešimą su validacija** (admin only)
- `DELETE /api/presentations/{id}` - Ištrinti pranešimą (admin only)
- `POST /api/presentations/suggest-rooms` - **Gauti siūlomas auditorijas** (admin only)
- `POST /api/presentations/check-conflicts` - **Patikrinti konfliktus**

## Git commit istorija

Projektas turi bent **9 commit'us** su aiškiomis žinutėmis:

```bash
git log --oneline
```

```
34fc8e9 Merge feature/automated-tests: Add comprehensive test coverage
2e0dcfe Add comprehensive automated tests for scheduling service and multitenancy isolation
8ff0aba Remove demo credentials from login form
653b092 Add missing loading indicators
161c448 Fixed login error
96f10b0 Move readme.md to root of the project
2b0ad60 Rename project to ConFire
6c21a6f Initial commit
```

### Git branch'ai

Projektas turi bent **vieną feature branch**:
- `master` - pagrindinis branch
- `feature/automated-tests` - testų kūrimo branch (sėkmingai sulietas į master)

## Kokybės atributas: Palaikomumas (Maintainability)

### Kodėl svarbu
Konferencijų sistema turi būti lengvai praplečiama:
- Naujos verslo taisyklės (pvz., prioritetiniai rezervavimai)
- Naujų auditorijų tipų palaikymas (virtualios auditorijos)
- Integracijos su išoriniais kalendoriais

### Sprendimas
**Atskiras SchedulingService klasė**, kuri:
- Atskirta nuo UI logikos (Controllers)
- Atskirta nuo duomenų saugojimo (Models)
- Testui be duomenų bazės (dependency injection)
- Leidžia lengvai pridėti naujas taisykles

### Patikrinimas būdas
Pridėti naują verslo taisyklę be esamų taisyklių keitimo:
1. Sukurti naują metodą `SchedulingService` klasėje
2. Pridėti testą naujam metodui
3. Panaudoti kontroleryje
4. Visi ankstesni testai vis dar veikia

**Sėkmės kriterijus:** Galima pridėti naują taisyklę per < 30 min., nepakeičiant esamų metodų.

## Naudotos bibliotekos

### Backend
- **laravel/framework** (12.x) - Pagrindinis backend framework
- **laravel/sanctum** (4.x) - API autentifikacija
- **laravel/tinker** - REPL debugging

### Frontend
- **vue** (3.x) - Frontend framework
- **vue-router** (4.x) - SPA routing
- **axios** (1.x) - HTTP client

### Development
- **vite** (5.x) - Build tool
- **phpunit** (11.x) - Testing framework

## Žinomos problemos ir apribojimai

1. **SQLite apribojimai** - Nėra paralelių transakcijų palaikymo (pakanka prototipui)
2. **Nėra email pranešimų** - Sistema nepraneša pranešėjams apie paskyrimą (numatyta III etape)
3. **Paprasta rolių sistema** - Tik admin/guest (pakanka demonstracijai)
4. **Nėra istorijos** - Neišsaugomi pakeitimai (audit log numatytas vėlesniam etapui)

## Licencija

Šis projektas sukurtas edukaciniais tikslais kaip kursinio darbo dalis.

---

**Projektas parengtas:** 2026 m. gruodis  
**Programų sistemų projektavimas** - II užduotis  
**Sistema:** ConFire - Conference Scheduler
