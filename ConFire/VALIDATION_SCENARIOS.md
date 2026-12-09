# Validacijos Scenarijai

## 1. Sėkmingos operacijos

### Scenarijus 1.1: Sukurti pranešimą laisvoje auditorijoje
**Įvestis:**
- Konferencija: Tarptautinė informatikos konferencija 2026
- Pranešimas: "Naujausi AI pasiekimai"
- Pranešėjas: Prof. Jonas Jonaitis
- Laikas: 2026-06-15 14:00-15:30
- Auditorija: Auditorija 103 (talpa: 30)
- Dalyviai: 25

**Rezultatas:**
✅ **SĖKMĖ** - Pranešimas sėkmingai sukurtas
- Auditorija laisva tuo metu
- Talpa pakankama (30 >= 25)
- Pranešėjas laisvas tuo metu

---

### Scenarijus 1.2: Automatinis auditorijos parinkimas
**Įvestis:**
- Konferencija: Tarptautinė informatikos konferencija 2026
- Pranešimas: "Blockchain technologijos"
- Pranešėjas: Dr. Petras Petraitis
- Laikas: 2026-06-16 11:00-12:00
- Auditorija: Neparinkta (automatinis)
- Dalyviai: 40

**Sistema atlieka:**
1. Ieško visų organizacijos auditorijų su talpa >= 40
2. Tikrina, kurios laisvos 11:00-12:00
3. Parenka mažiausią tinkamą (Auditorija 101, talpa: 50)

**Rezultatas:**
✅ **SĖKMĖ** - Sistema automatiškai parinko Auditorija 101

---

## 2. Konfliktų aptikimas

### Scenarijus 2.1: Auditorija užimta
**Įvestis:**
- Laikas: 2026-06-15 09:00-10:00
- Auditorija: Auditorija 102
- Dalyviai: 60

**Esamas pranešimas:**
- "Dirbtinio intelekto ateitis" jau užima Auditorija 102 nuo 09:00-10:30

**Rezultatas:**
❌ **KLAIDA** - "Auditorija šiuo metu jau užimta"

**Pasiūlymai:**
Sistema siūlo:
- Auditorija 101 (talpa: 50) - ne visai pakankama
- Auditorija 201 (talpa: 80) - kitos organizacijos (negalima)

---

### Scenarijus 2.2: Pranešėjas užimtas
**Įvestis:**
- Laikas: 2026-06-15 09:30-10:30
- Pranešėjas: Dr. Rasa Rasaitė
- Auditorija: Auditorija 103
- Dalyviai: 25

**Esamas pranešimas:**
- "Kibernetinis saugumas" - Dr. Rasa Rasaitė skaito 09:00-10:00 Auditorija 101

**Rezultatas:**
❌ **KLAIDA** - "Pranešėjas tuo pačiu metu jau turi kitą pranešimą"

**Paaiškinimas:**
Naujas pranešimas prasideda 09:30, bet pranešėjas užimtas iki 10:00

---

### Scenarijus 2.3: Nepakankama auditorijos talpa
**Įvestis:**
- Laikas: 2026-06-16 14:00-15:00
- Auditorija: Auditorija 103 (talpa: 30)
- Dalyviai: 50

**Rezultatas:**
❌ **KLAIDA** - "Auditorijos talpa nepakankama planuojamam dalyvių skaičiui"

**Pasiūlymai:**
Sistema automatiškai siūlo tinkamas auditorijas:
- Auditorija 101 (talpa: 50) - minimali tinkama
- Auditorija 102 (talpa: 100) - didesnė, bet laisva

---

### Scenarijus 2.4: Kombinuotas konfliktas
**Įvestis:**
- Laikas: 2026-06-15 09:00-11:00
- Pranešėjas: Prof. Mindaugas Mindaugaitis
- Auditorija: Auditorija 102
- Dalyviai: 90

**Esami pranešimai:**
1. Prof. Mindaugas Mindaugaitis jau skaito 09:00-10:30 Auditorija 102
2. Auditorija 102 užimta 09:00-10:30

**Rezultatas:**
❌ **DVI KLAIDOS**:
1. "Auditorija šiuo metu jau užimta"
2. "Pranešėjas tuo pačiu metu jau turi kitą pranešimą"

---

## 3. Ribiniai atvejai

### Scenarijus 3.1: Pranešimai nesikerta (skirtingas laikas)
**Esamas pranešimas:**
- 09:00-10:00 Auditorija 101

**Naujas pranešimas:**
- 10:00-11:00 Auditorija 101

**Rezultatas:**
✅ **SĖKMĖ** - Pranešimai nesikerta (10:00 yra pabaiga ir pradžia)

---

### Scenarijus 3.2: Redagavimas (išskyrus save)
**Įvestis:**
- Redaguojamas pranešimas ID: 1
- Laikas: 2026-06-15 09:00-10:30
- Auditorija: Auditorija 102

**Sistema:**
Tikrinant konfliktus, ignoruoja patį redaguojamą pranešimą (ID: 1)

**Rezultatas:**
✅ **SĖKMĖ** - Galima išsaugoti tuo pačiu laiku ir auditorijoje

---

### Scenarijus 3.3: Skirtingų organizacijų auditorijos
**Įvestis:**
- Organizacija: Vilniaus universitetas
- Pasirinkta auditorija: Auditorija 201 (Kauno technologijos universitetas)

**Rezultatas:**
❌ **KLAIDA** - Administratorius nemato kitų organizacijų auditorijų sąraše

---

## 4. Siūlomų auditorijų algoritmas

### Scenarijus 4.1: Raskti tinkamas auditorijas
**Įvestis:**
- Laikas: 2026-06-17 10:00-11:30
- Dalyviai: 60

**Sistema atlieka:**
1. Ieško organizacijos auditorijų su talpa >= 60
2. Tikrina, ar laisvos 10:00-11:30
3. Surūšiuoja pagal talpą (mažiausią pirma)

**Rezultatas:**
```
Siūlomos auditorijos:
1. Auditorija 102 (talpa: 100) - minimali tinkama
```

---

### Scenarijus 4.2: Nėra tinkamų auditorijų
**Įvestis:**
- Laikas: 2026-06-15 09:00-10:00
- Dalyviai: 150

**Sistema atlieka:**
1. Ieško auditorijų su talpa >= 150
2. Organizacijoje nėra tokių auditorijų

**Rezultatas:**
⚠️ **ĮSPĖJIMAS** - "Nerasta tinkama laisva auditorija"

**Sprendimas:**
- Sumažinti dalyvių skaičių
- Sukurti didesnę auditoriją
- Pakeisti laiką

---

## 5. Multi-tenancy validacija

### Scenarijus 5.1: Organizacijų izoliacija
**Vilniaus universitetas - Admin:**
- Mato tik VU konferencijas
- Mato tik VU auditorijas
- Gali kurti pranešimus tik VU konferencijose

**Kauno technologijos universitetas - Admin:**
- Mato tik KTU konferencijas
- Mato tik KTU auditorijas
- Gali kurti pranešimus tik KTU konferencijose

**Svečias:**
- Mato VISŲ organizacijų konferencijas
- Negali kurti/redaguoti
- Gali tik peržiūrėti

---

## 6. Testavimo instrukcijos

### Test Case 1: Sukurti konfliktą
1. Prisijungti kaip admin@vu.lt
2. Eiti į Pranešimų valdymą
3. Sukurti naują pranešimą:
   - Laikas: 2026-06-15 09:00-10:00
   - Auditorija: Auditorija 102
   - Sistema turi parodyti klaidą (jau užimta)

### Test Case 2: Automatinis parinkimas
1. Prisijungti kaip admin@vu.lt
2. Eiti į Pranešimų valdymą
3. Sukurti naują pranešimą:
   - Laikas: 2026-06-17 14:00-15:00
   - Auditorija: Automatiškai parinkti
   - Dalyviai: 40
   - Sistema turi automatiškai parinkti tinkamą auditoriją

### Test Case 3: Siūlyti auditorijas
1. Prisijungti kaip admin@ktu.lt
2. Eiti į Pranešimų valdymą
3. Sukurti naują pranešimą
4. Užpildyti laiką ir dalyvių skaičių
5. Spausti "Siūlyti auditorijas"
6. Sistema turi parodyti tinkamas laisvas auditorijas
