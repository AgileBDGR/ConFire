# Prieiga prie Sistemos

## ✅ Sistema veikia!

Serveris paleistas ir prieinamas adresu:
**http://localhost:8000**

---

## 🌐 Kaip naudotis

### 1. Atidaryti naršyklę

Palaikomi naršyklės:
- Google Chrome (rekomenduojama)
- Mozilla Firefox
- Microsoft Edge
- Safari

### 2. Įvesti adresą

```
http://localhost:8000
```

### 3. Registruotis arba prisijungti

**Galite:**
- Sukurti naują paskyrą (Registruotis)
- Prisijungti su demo paskyra

---

## 👥 Demo Paskyros

### Vilniaus universitetas

**Administratorius:**
- El. paštas: `admin@vu.lt`
- Slaptažodis: `password`

**Svečias:**
- El. paštas: `guest@vu.lt`
- Slaptažodis: `password`

### Kauno technologijos universitetas

**Administratorius:**
- El. paštas: `admin@ktu.lt`
- Slaptažodis: `password`

**Svečias:**
- El. paštas: `guest@ktu.lt`
- Slaptažodis: `password`

---

## 🚀 Greitas Testas

### Testas 1: Svečio peržiūra (be prisijungimo)
1. Atidaryti http://localhost:8000
2. Paspauskite "Konferencijos"
3. Pasirinkite bet kurią konferenciją
4. Peržiūrėkite pranešimų tvarkaraštį su auditorijomis ir laikais

### Testas 2: Administratoriaus funkcijos
1. Prisijunkite kaip `admin@vu.lt` / `password`
2. Paspauskite "Administravimas"
3. Išbandykite:
   - **Konferencijos** - sukurti naują konferenciją
   - **Auditorijos** - pridėti naują auditoriją
   - **Pranešimai** - sukurti pranešimą su automatine konfliktų tikrinimo

### Testas 3: Konfliktų tikrinimas
1. Prisijunkite kaip administratorius
2. Eikite į "Pranešimai"
3. Bandykite sukurti pranešimą:
   - **Laikas**: 2026-06-15 09:00-10:00
   - **Auditorija**: Auditorija 102
   - Sistema turi parodyti: ❌ "Auditorija šiuo metu jau užimta"
4. Paspauskite "Siūlyti auditorijas" - sistema pasiūlys laisvas auditorijas

---

## 📱 Sistemos Funkcijos

### Visiems prieinamos:
- ✅ Konferencijų sąrašo peržiūra
- ✅ Konferencijos detalių peržiūra
- ✅ Pranešimų tvarkaraščio peržiūra
- ✅ Organizacijų informacijos peržiūra

### Tik administratoriams:
- ✅ Konferencijų kūrimas ir valdymas
- ✅ Auditorijų kūrimas ir valdymas
- ✅ Pranešimų kūrimas ir valdymas
- ✅ Automatinis konfliktų tikrinimas
- ✅ Auditorijų siūlymas
- ✅ Automatinis auditorijos parinkimas

---

## 🔧 Jei kažkas neveikia

### Problema: Puslapis neužsikrauna
**Sprendimas:**
1. Patikrinkite, ar serveris veikia:
   ```bash
   curl http://localhost:8000
   ```
2. Jei nėra HTTP 200 atsakymo, paleiskite serverį iš naujo:
   ```bash
   php artisan serve
   ```

### Problema: Matau tik baltą puslapį
**Sprendimas:**
1. Patikrinkite, ar frontend sukompiliuotas:
   ```bash
   npm run build
   ```
2. Atnaujinkite puslapį (Ctrl+F5)

### Problema: Negali prisijungti
**Sprendimas:**
1. Patikrinkite, ar naudojate teisingus duomenis
2. Atstatykite duomenų bazę:
   ```bash
   php artisan migrate:fresh --seed
   ```

### Problema: Matau klaidas konsolėje
**Sprendimas:**
1. Patikrinkite Laravel logs:
   ```bash
   cat storage/logs/laravel.log
   ```
2. Patikrinkite naršyklės Developer Tools (F12) konsolę

---

## 📊 Sistemos Statusas

✅ **Backend**: Laravel serveris veikia http://localhost:8000
✅ **Frontend**: Vue.js aplikacija sukompiliuota ir prieinama
✅ **API**: RESTful API prieinamas per /api/*
✅ **Duomenų bazė**: SQLite su demo duomenimis

---

## 📚 Papildoma Dokumentacija

- **README.md** - Pilnas sistemos aprašymas ir įdiegimo instrukcijos
- **QUICKSTART.md** - Greitas paleidimo vadovas
- **VALIDATION_SCENARIOS.md** - Detalūs validacijos scenarijai
- **PROJECT_SUMMARY.md** - Projekto santrauka

---

## 🎯 Pagrindinės Funkcijos Testuoti

### ✅ Konferencijų valdymas
- Sukurti konferenciją
- Redaguoti konferenciją
- Ištrinti konferenciją
- Peržiūrėti konferencijas

### ✅ Auditorijų valdymas
- Sukurti auditoriją su talpa
- Redaguoti auditoriją
- Ištrinti auditoriją
- Peržiūrėti auditorijas

### ✅ Pranešimų valdymas
- Sukurti pranešimą su auditorijos parinkimu
- Automatiškai parinkti auditoriją
- Gauti auditorijų siūlymus
- Tikrinti konfliktus realiu laiku
- Redaguoti pranešimą
- Ištrinti pranešimą

### ✅ Konfliktų tikrinimas
- Auditorijos užimtumo tikrinimas
- Pranešėjo užimtumo tikrinimas
- Auditorijos talpos tikrinimas
- Automatiniai pranešimai apie konfliktus

### ✅ Multi-tenancy
- Organizacijų izoliacija
- Administratoriaus teisės tik savo organizacijoje
- Svečio prieiga prie visų konferencijų

---

## 💡 Naudingi Patarimai

1. **Naudokite Chrome Developer Tools** (F12) stebėti API užklausas
2. **Atidaryti kelis langus** testuoti skirtingų organizacijų vartotojus
3. **Bandyti sukurti konfliktus** ir stebėti sistemos reakciją
4. **Naudoti "Siūlyti auditorijas"** funkciją pamatyti automatinį auditorijų parinkimą
5. **Testuoti tiek administratoriaus, tiek svečio rolius** suprasti skirtingus leidimus

---

## 🎉 Sistema Paruošta Naudoti!

Pradėkite naršyti: http://localhost:8000

Sėkmingo testavimo! 🚀
