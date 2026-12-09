# Konferencijų Tvarkaraščio ir Auditorijų Planavimo Sistema

Sistema, skirta universitetams, įmonėms ar organizacijoms, kurios organizuoja konferencijas.

## Funkcionalumas

### Pagrindiniai naudotojai
- **Organizacijos administratorius** – valdo savo konferencijas ir tvarkaraščius
- **Svečias** – gali peržiūrėti konferencijas ir jų tvarkaraščius

### Pagrindinis modulis
Tvarkaraščio tikrinimas ir auditorijų parinkimas su automatine konfliktų aptikimu.

### Verslo logikos taisyklės
- Viena auditorija negali būti rezervuota dviem pranešimams tuo pačiu metu
- Tas pats pranešėjas negali vienu metu skaityti dviejų pranešimų
- Auditorijos talpa negali būti mažesnė už numatomą dalyvių skaičių
- Sistema gali parinkti mažiausią tinkamą laisvą auditoriją

## Technologijos

### Backend
- **PHP 8.2+** - Programavimo kalba
- **Laravel 12** - Backend framework
- **SQLite** - Duomenų bazė (gali būti pakeista į MySQL/PostgreSQL)
- **Laravel Sanctum** - API autentifikacija

### Frontend
- **Vue.js 3** - Frontend framework
- **Vue Router 4** - Navigacija
- **Axios** - HTTP užklausos
- **Vite** - Build įrankis

## Įdiegimas

### Reikalavimai
- PHP 8.2 arba naujesnis
- Composer
- Node.js 18+ ir npm
- SQLite arba MySQL/PostgreSQL

### Žingsniai

1. Instaliuoti backend priklausomybes:
```bash
composer install
```

2. Instaliuoti frontend priklausomybes:
```bash
npm install
```

3. Sukurti .env failą:
```bash
cp .env.example .env
```

4. Sugeneruoti aplikacijos raktą:
```bash
php artisan key:generate
```

5. Paleisti migracijas ir seed'inimą:
```bash
php artisan migrate:fresh --seed
```

6. Sukompiliuoti frontend:
```bash
npm run build
```

7. Paleisti serverį:
```bash
php artisan serve
```

Aplikacija bus prieinama adresu: http://localhost:8000

## Demo prisijungimo duomenys

### Vilniaus universitetas
- **Administratorius**: admin@vu.lt / password
- **Svečias**: guest@vu.lt / password

### Kauno technologijos universitetas
- **Administratorius**: admin@ktu.lt / password
- **Svečias**: guest@ktu.lt / password

## Funkcionalumo aprašymas

### Administratoriaus funkcijos

1. **Konferencijų valdymas**
   - Kurti naujas konferencijas
   - Redaguoti esamas konferencijas
   - Ištrinti konferencijas
   - Peržiūrėti konferencijų sąrašą

2. **Auditorijų valdymas**
   - Kurti naujas auditorijas su talpa
   - Redaguoti auditorijų informaciją
   - Ištrinti auditorijas
   - Peržiūrėti auditorijų sąrašą

3. **Pranešimų valdymas**
   - Kurti naujus pranešimus
   - Priskirti pranešimus konferencijoms
   - Pasirinkti auditoriją arba leisti sistemai automatiškai parinkti
   - Sistema automatiškai tikrina konfliktus:
     * Ar auditorija laisva tuo metu
     * Ar pranešėjas neturi kito pranešimo tuo pačiu metu
     * Ar auditorijos talpa pakankama
   - Gauti siūlymus tinkamų laisvų auditorijų
   - Redaguoti pranešimus
   - Ištrinti pranešimus

### Svečio funkcijos

1. **Konferencijų peržiūra**
   - Peržiūrėti visų organizacijų konferencijas
   - Peržiūrėti konferencijos detalią informaciją

2. **Tvarkaraščio peržiūra**
   - Peržiūrėti konferencijos pranešimų tvarkaraštį
   - Matyti pranešimo laiką, auditoriją, pranešėją
   - Matyti pranešimo aprašymą ir dalyvių skaičių

## Pavyzdiniai scenarijai

| Scenarijus | Įvestis | Laukiamas rezultatas |
|------------|---------|---------------------|
| Sėkmingas planavimas | Laisva auditorija, 50 dalyvių, talpa 100 | Pranešimas įtraukiamas į tvarkaraštį |
| Auditorijos konfliktas | Auditorija jau užimta tuo pačiu metu | Sistema praneša apie konfliktą ir siūlo kitas auditorijas |
| Talpos klaida | Dalyvių 120, auditorijos talpa 80 | Sistema neleidžia išsaugoti ir prašo parinkti didesnę auditoriją |
| Pranešėjo konfliktas | Pranešėjas turi kitą pranešimą tuo pačiu metu | Sistema praneša apie konfliktą |
| Automatinis auditorijos parinkimas | Neparinkta auditorija, 50 dalyvių | Sistema automatiškai parenka mažiausią tinkamą laisvą auditoriją |

## Multi-tenancy

Kiekviena organizacija (pvz., Vilniaus universitetas, Kauno technologijos universitetas) mato ir valdo tik:
- Savo konferencijas
- Savo auditorijas
- Savo pranešimus

Svečiai gali matyti visų organizacijų konferencijas ir tvarkaraščius, bet negali jų redaguoti.

## API Endpoints

### Autentifikacija
- `POST /api/register` - Registracija
- `POST /api/login` - Prisijungimas
- `POST /api/logout` - Atsijungimas
- `GET /api/user` - Gauti prisijungusio vartotojo duomenis

### Organizacijos (Public)
- `GET /api/organizations` - Gauti visas organizacijas
- `GET /api/organizations/{id}` - Gauti organizaciją

### Konferencijos
- `GET /api/conferences` - Gauti konferencijas
- `GET /api/conferences/{id}` - Gauti konferenciją
- `POST /api/conferences` - Kurti konferenciją (admin)
- `PUT /api/conferences/{id}` - Redaguoti konferenciją (admin)
- `DELETE /api/conferences/{id}` - Ištrinti konferenciją (admin)

### Auditorijos
- `GET /api/rooms` - Gauti auditorijas
- `GET /api/rooms/{id}` - Gauti auditoriją
- `POST /api/rooms` - Kurti auditoriją (admin)
- `PUT /api/rooms/{id}` - Redaguoti auditoriją (admin)
- `DELETE /api/rooms/{id}` - Ištrinti auditoriją (admin)

### Pranešimai
- `GET /api/presentations` - Gauti pranešimus
- `GET /api/presentations/{id}` - Gauti pranešimą
- `POST /api/presentations` - Kurti pranešimą (admin)
- `PUT /api/presentations/{id}` - Redaguoti pranešimą (admin)
- `DELETE /api/presentations/{id}` - Ištrinti pranešimą (admin)
- `POST /api/presentations/suggest-rooms` - Gauti siūlomas auditorijas (admin)
- `POST /api/presentations/check-conflicts` - Patikrinti konfliktus

## Projekto struktūra

```
conference-scheduler/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Api/
│   │           ├── AuthController.php
│   │           ├── ConferenceController.php
│   │           ├── OrganizationController.php
│   │           ├── PresentationController.php
│   │           └── RoomController.php
│   ├── Models/
│   │   ├── Conference.php
│   │   ├── Organization.php
│   │   ├── Presentation.php
│   │   ├── Room.php
│   │   └── User.php
│   └── Services/
│       └── SchedulingService.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── components/
│   │   │   ├── AdminDashboard.vue
│   │   │   ├── ConferenceDetail.vue
│   │   │   ├── ConferencesList.vue
│   │   │   ├── HomePage.vue
│   │   │   ├── LoginPage.vue
│   │   │   ├── ManageConferences.vue
│   │   │   ├── ManagePresentations.vue
│   │   │   ├── ManageRooms.vue
│   │   │   └── RegisterPage.vue
│   │   ├── App.vue
│   │   └── app.js
│   └── views/
│       └── app.blade.php
└── routes/
    ├── api.php
    └── web.php
```

## Licencija

Šis projektas sukurtas edukaciniais tikslais.
