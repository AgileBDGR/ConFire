# Greitas Paleidimas

## 1. Paleisti serverį

```bash
php artisan serve
```

Aplikacija bus prieinama: http://localhost:8000

## 2. Demo prisijungimo duomenys

### Vilniaus universitetas
- **Admin**: admin@vu.lt / password
- **Svečias**: guest@vu.lt / password

### Kauno technologijos universitetas
- **Admin**: admin@ktu.lt / password
- **Svečias**: guest@ktu.lt / password

## 3. Kaip išbandyti sistemą

### Peržiūra (Svečias)
1. Atidaryti http://localhost:8000
2. Spausti "Konferencijos"
3. Pasirinkti bet kurią konferenciją
4. Peržiūrėti pranešimų tvarkaraštį

### Valdymas (Administratorius)
1. Prisijungti kaip administratorius (pvz., admin@vu.lt / password)
2. Eiti į "Administravimas"
3. Pasirinkti:
   - **Konferencijos** - kurti/redaguoti konferencijas
   - **Auditorijos** - valdyti auditorijas
   - **Pranešimai** - kurti pranešimus su automatine konfliktų tikrinimu

## 4. Konfliktų tikrinimo demonstracija

### Pavyzdys 1: Auditorijos konfliktas
1. Eiti į Pranešimų valdymą
2. Pasirinkti esamą pranešimą
3. Pabandyti pakeisti laiką ir auditoriją į jau užimtą laiką
4. Sistema parodys klaidą

### Pavyzdys 2: Automatinis auditorijos parinkimas
1. Eiti į Pranešimų valdymą
2. Sukurti naują pranešimą
3. Neparinkti auditorijos (palikti "Automatiškai parinkti")
4. Užpildyti laiką ir dalyvių skaičių
5. Sistema automatiškai parinks tinkamą auditoriją

### Pavyzdys 3: Siūlomų auditorijų gavimas
1. Eiti į Pranešimų valdymą
2. Sukurti naują pranešimą
3. Užpildyti laiką ir dalyvių skaičių
4. Spausti "Siūlyti auditorijas"
5. Sistema parodys visas tinkamas laisvas auditorijas

## 5. Duomenų bazės atstatymas

Jei norite atstatyti pradinius duomenis:

```bash
php artisan migrate:fresh --seed
```

## 6. Svarbūs API endpoints (testuoti su Postman ar curl)

### Prisijungimas
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@vu.lt","password":"password"}'
```

### Gauti konferencijas
```bash
curl http://localhost:8000/api/conferences
```

### Patikrinti konfliktus (reikia token)
```bash
curl -X POST http://localhost:8000/api/presentations/check-conflicts \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"room_id":1,"start_time":"2026-06-15T09:00:00","end_time":"2026-06-15T10:00:00"}'
```
