# Projekto Santrauka

## Projekto Pavadinimas
**Konferencijų Tvarkaraščio ir Auditorijų Planavimo Sistema**

## Aprašymas
Sistema, skirta universitetams, įmonėms ar organizacijoms, kurios organizuoja konferencijas. Administratorius sukuria konferenciją, prideda pranešimus, nurodo jų laiką, pranešėjus ir auditorijas. Sistema automatiškai tikrina, ar sudarytas tvarkaraštis neturi konfliktų.

## Realizuotos Funkcijos

### ✅ Autentifikacija ir Autorizacija
- Vartotojų registracija ir prisijungimas
- Dvi vartotojų rolės: Administratorius ir Svečias
- JWT token autentifikacija su Laravel Sanctum
- Kelių organizacijų (multi-tenancy) palaikymas

### ✅ Konferencijų Valdymas
- **CRUD operacijos** konferencijoms
- Konferencijos informacija:
  - Pavadinimas
  - Aprašymas
  - Pradžios ir pabaigos datos
  - Priklausomybė organizacijai
- Konferencijų peržiūra (visiems)
- Konferencijų valdymas (tik administratoriams)

### ✅ Auditorijų Valdymas
- **CRUD operacijos** auditorijoms
- Auditorijos informacija:
  - Pavadinimas
  - Talpa (žmonių)
  - Aprašymas
  - Priklausomybė organizacijai
- Auditorijų sąrašo peržiūra
- Auditorijų valdymas (tik administratoriams)

### ✅ Pranešimų Valdymas
- **CRUD operacijos** pranešimams
- Pranešimo informacija:
  - Pavadinimas
  - Aprašymas
  - Pranešėjas (vardas ir el. paštas)
  - Pradžios ir pabaigos laikas
  - Numatomas dalyvių skaičius
  - Priskirta auditorija
  - Priklausomybė konferencijai

### ✅ Automatinis Konfliktų Tikrinimas
Sistema automatiškai tikrina ir praneša apie:

1. **Auditorijos užimtumas**
   - Viena auditorija negali būti rezervuota dviem pranešimams tuo pačiu metu
   - Tikrinami laiko intervalai (pradžia-pabaiga)

2. **Pranešėjo užimtumas**
   - Tas pats pranešėjas negali vienu metu skaityti dviejų pranešimų
   - Tikrinama pagal pranešėjo vardą

3. **Auditorijos talpa**
   - Auditorijos talpa negali būti mažesnė už numatomą dalyvių skaičių
   - Sistema neleidžia išsaugoti, jei talpa nepakankama

### ✅ Automatinis Auditorijų Parinkimas
- Sistema gali automatiškai parinkti tinkamą auditoriją
- Ieškoma mažiausios tinkamos laisvos auditorijos
- Užtikrinama, kad talpa būtų pakankama

### ✅ Auditorijų Siūlymas
- Sistema gali pasiūlyti tinkamas laisvas auditorijas
- Surūšiuojama pagal talpą (mažiausią pirma)
- Pateikiamas visų tinkamų auditorijų sąrašas

### ✅ Multi-tenancy (Kelių Organizacijų Palaikymas)
- Kiekviena organizacija mato tik savo:
  - Konferencijas
  - Auditorijas
  - Pranešimus
- Administratoriai gali valdyti tik savo organizacijos duomenis
- Svečiai gali peržiūrėti visų organizacijų konferencijas

### ✅ Vartotojo Sąsaja
- **Moderni Vue.js 3 aplikacija**
- **Responsive dizainas** (veikia visuose įrenginiuose)
- **Intuityvus navigacijos meniu**
- **Realaus laiko validacija**
- **Konflikų pranešimai** su aiškiais tekstais
- **Modal langai** forma įvedimui

## Technologijos

### Backend
- **Laravel 12** - PHP framework
- **PHP 8.2** - Programavimo kalba
- **SQLite** - Duomenų bazė
- **Laravel Sanctum** - API autentifikacija
- **Eloquent ORM** - Duomenų bazės abstrakcija

### Frontend
- **Vue.js 3** - JavaScript framework
- **Vue Router 4** - SPA navigacija
- **Axios** - HTTP klientas
- **Vite** - Build įrankis

### Architektūra
- **RESTful API** - Backend API
- **SPA (Single Page Application)** - Frontend
- **MVC Pattern** - Backend struktūra
- **Component-based** - Frontend struktūra
- **Service Layer** - Verslo logikos atskyrimas

## Duomenų Bazės Schema

### Lentelės

1. **organizations**
   - id, name, description, timestamps

2. **users**
   - id, name, email, password, organization_id, role, timestamps

3. **conferences**
   - id, organization_id, name, description, start_date, end_date, timestamps

4. **rooms**
   - id, organization_id, name, capacity, description, timestamps

5. **presentations**
   - id, conference_id, room_id, title, description, presenter_name, presenter_email, start_time, end_time, expected_attendees, timestamps

## API Endpoints

### Autentifikacija
- `POST /api/register` - Registracija
- `POST /api/login` - Prisijungimas
- `POST /api/logout` - Atsijungimas
- `GET /api/user` - Gauti vartotoją

### Konferencijos
- `GET /api/conferences` - Sąrašas
- `GET /api/conferences/{id}` - Detalės
- `POST /api/conferences` - Sukurti (admin)
- `PUT /api/conferences/{id}` - Redaguoti (admin)
- `DELETE /api/conferences/{id}` - Ištrinti (admin)

### Auditorijos
- `GET /api/rooms` - Sąrašas
- `GET /api/rooms/{id}` - Detalės
- `POST /api/rooms` - Sukurti (admin)
- `PUT /api/rooms/{id}` - Redaguoti (admin)
- `DELETE /api/rooms/{id}` - Ištrinti (admin)

### Pranešimai
- `GET /api/presentations` - Sąrašas
- `GET /api/presentations/{id}` - Detalės
- `POST /api/presentations` - Sukurti (admin)
- `PUT /api/presentations/{id}` - Redaguoti (admin)
- `DELETE /api/presentations/{id}` - Ištrinti (admin)
- `POST /api/presentations/suggest-rooms` - Siūlyti auditorijas (admin)
- `POST /api/presentations/check-conflicts` - Tikrinti konfliktus

## Verslo Logika

### SchedulingService
Atsakinga už:
- Auditorijų užimtumo tikrinimą
- Pranešėjų užimtumo tikrinimą
- Auditorijų talpos validaciją
- Tinkamų auditorijų paiešką
- Konfliktų aptikimą ir pranešimą

### Validacijos Taisyklės
1. Auditorija negali būti užimta dviem pranešimams vienu metu
2. Pranešėjas negali skaityti dviejų pranešimų vienu metu
3. Auditorijos talpa turi būti >= dalyvių skaičius
4. Pranešimo pabaigos laikas turi būti po pradžios laiko
5. Konferencija turi priklausyti administratoriaus organizacijai
6. Auditorija turi priklausyti administratoriaus organizacijai

## Demo Duomenys

### Organizacijos
1. **Vilniaus universitetas** (3 auditorijos, 1 konferencija, 3 pranešimai)
2. **Kauno technologijos universitetas** (2 auditorijos, 1 konferencija, 2 pranešimai)

### Vartotojai
- VU Admin: admin@vu.lt / password
- VU Guest: guest@vu.lt / password
- KTU Admin: admin@ktu.lt / password
- KTU Guest: guest@ktu.lt / password

## Projekto Failai

```
conference-scheduler/
├── README.md                     # Pagrindinis aprašymas
├── QUICKSTART.md                 # Greitas paleidimas
├── VALIDATION_SCENARIOS.md       # Validacijos scenarijai
├── PROJECT_SUMMARY.md            # Projekto santrauka
├── app/
│   ├── Http/Controllers/Api/     # API kontroleriai
│   ├── Models/                   # Eloquent modeliai
│   └── Services/                 # Verslo logika
├── database/
│   ├── migrations/               # Duomenų bazės schemos
│   └── seeders/                  # Pradiniai duomenys
├── resources/
│   ├── js/
│   │   ├── components/           # Vue komponentai
│   │   ├── App.vue              # Pagrindinis komponentas
│   │   └── app.js               # Frontend entry point
│   └── views/
│       └── app.blade.php        # HTML šablonas
└── routes/
    ├── api.php                  # API maršrutai
    └── web.php                  # Web maršrutai
```

## Kaip Paleisti

1. **Instaliuoti priklausomybes:**
```bash
composer install
npm install
```

2. **Paruošti duomenų bazę:**
```bash
php artisan migrate:fresh --seed
```

3. **Sukompiliuoti frontend:**
```bash
npm run build
```

4. **Paleisti serverį:**
```bash
php artisan serve
```

5. **Atidaryti naršyklėje:**
```
http://localhost:8000
```

## Testavimo Scenarijai

### Scenarijus 1: Svečio Peržiūra
1. Atidaryti http://localhost:8000
2. Peržiūrėti konferencijas
3. Atidaryti konferencijos detalės
4. Peržiūrėti pranešimų tvarkaraštį

### Scenarijus 2: Administratoriaus Valdymas
1. Prisijungti kaip admin@vu.lt
2. Kurti naują konferenciją
3. Kurti naują auditoriją
4. Kurti naują pranešimą su automatine konfliktų tikrinimo

### Scenarijus 3: Konfliktų Tikrinimas
1. Prisijungti kaip administratorius
2. Pabandyti sukurti pranešimą užimtoje auditorijoje
3. Sistema parodo klaidą
4. Paprašyti sistemos pasiūlyti auditorijas
5. Pasirinkti siūlomą auditoriją

### Scenarijus 4: Multi-tenancy
1. Prisijungti kaip admin@vu.lt
2. Matyti tik VU konferencijas ir auditorijas
3. Atsijungti ir prisijungti kaip admin@ktu.lt
4. Matyti tik KTU konferencijas ir auditorijas

## Išvados

Sistema sėkmingai realizuoja visus pagrindinius reikalavimus:
- ✅ Konferencijų valdymas
- ✅ Auditorijų valdymas
- ✅ Pranešimų valdymas
- ✅ Automatinis konfliktų tikrinimas
- ✅ Automatinis auditorijų parinkimas
- ✅ Multi-tenancy palaikymas
- ✅ Moderna vartotojo sąsaja
- ✅ RESTful API
- ✅ Saugi autentifikacija

Sistema yra pilnai funkcionali ir parengta demonstracijai bei tolimesniam plėtojimui.

## Galimi Patobulinimai

1. **Email pranešimai** pranešėjams apie pasikeitimus
2. **PDF tvarkaraščio** eksportavimas
3. **Kalendoriaus** vaizdinimas (FullCalendar)
4. **Pranešimų kategorijos** ir filtravimas
5. **Pranešimų medžiagos** įkėlimas (PDF, PPT)
6. **QR kodai** dalyvių registracijai
7. **Realaus laiko** pranešimai (WebSockets)
8. **Mobilios aplikacijos** kūrimas
9. **Statistikos** ataskaitos
10. **API dokumentacija** (Swagger/OpenAPI)
