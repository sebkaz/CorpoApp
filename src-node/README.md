# Node.js + Express — Przykłady

## Uruchomienie

Serwer Node.js działa w kontenerze Docker (`node_app` w docker-compose.yml).
Domyślnie kontener czeka (`tail -f /dev/null`), więc musisz ręcznie uruchomić serwer:

```bash
# 1. Wejdź do kontenera
docker compose exec node_app bash

# 2. Zainstaluj zależności (tylko za pierwszym razem)
npm install

# 3. Uruchom serwer
npm start
```

Serwer działa na **http://localhost:3000**

## Alternatywa: zmień command w docker-compose.yml

Zamień:
```yaml
command: tail -f /dev/null
```
na:
```yaml
command: sh -c "npm install && npm start"
```

Wtedy serwer uruchomi się automatycznie z `docker compose up`.

## Struktura plików

```
src-node/
├── server.js          ← główny plik serwera (ładuje zadania)
├── zad1_hello.js      ← Hello World + data
├── zad2_get.js        ← Parametry GET (oblicz, BMI, temperatura)
├── zad3_post.js       ← POST zamówienie (JSON)
├── zad4_produkty.js   ← REST CRUD na produktach (pamięć)
├── zad5_baza.js       ← MySQL — odczyt/zapis z bazy
├── public/
│   └── index.html     ← strona główna z dokumentacją i testami
├── package.json
└── README.md
```

## Endpointy

| Metoda | URL | Opis |
|--------|-----|------|
| GET | `/api/hello` | Powitanie + data |
| GET | `/api/hello/:imie` | Dynamiczny segment URL |
| GET | `/api/oblicz?promien=7` | Obwód/pole/objętość |
| GET | `/api/bmi?waga=80&wzrost=180` | Kalkulator BMI |
| GET | `/api/temperatura?celsius=100` | Konwersja temperatur |
| POST | `/api/zamowienie` | Zamówienie (JSON body) |
| GET | `/api/produkty` | Lista produktów (pamięć) |
| POST | `/api/produkty` | Dodaj produkt (pamięć) |
| DELETE | `/api/produkty/:id` | Usuń produkt (pamięć) |
| GET | `/api/produkty-db` | Lista z MySQL |
| POST | `/api/produkty-db` | Dodaj do MySQL |
| DELETE | `/api/produkty-db/:id` | Usuń z MySQL |
