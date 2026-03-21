/*
  ╔══════════════════════════════════════════════════════════════╗
  ║  Node.js + Express — Przykłady dla studentów                ║
  ║  Uruchomienie: npm install && npm start                     ║
  ║  Adres: http://localhost:3000                               ║
  ║                                                             ║
  ║  5 zadań pokazujących różnice między PHP a Node.js          ║
  ╚══════════════════════════════════════════════════════════════╝

  PORÓWNANIE Z PHP:
  ┌────────────────────┬──────────────────────┬─────────────────────┐
  │ Cecha              │ PHP                  │ Node.js             │
  ├────────────────────┼──────────────────────┼─────────────────────┤
  │ Serwer             │ Apache (osobny)      │ Wbudowany (Express) │
  │ Jeden request      │ Osobny proces        │ Event loop (async)  │
  │ Plik = endpoint    │ plik.php → URL       │ app.get('/url',..)} │
  │ Dane GET           │ $_GET['klucz']       │ req.query.klucz     │
  │ Dane POST          │ $_POST / php://input │ req.body            │
  │ JSON response      │ echo json_encode()   │ res.json()          │
  │ Połączenie z bazą  │ new PDO(...)         │ mysql.createPool()  │
  └────────────────────┴──────────────────────┴─────────────────────┘
*/

const express = require('express');
const app = express();
const PORT = 3000;

// ─── Middleware ───
// express.json() = odpowiednik php://input + json_decode() w PHP
app.use(express.json());
// express.static() = odpowiednik DocumentRoot w Apache
app.use(express.static('public'));

// Ładujemy poszczególne zadania (każde w osobnym pliku)
const zad1 = require('./zad1_hello');
const zad2 = require('./zad2_get');
const zad3 = require('./zad3_post');
const zad4 = require('./zad4_produkty');
const zad5 = require('./zad5_baza');

// Rejestrujemy endpointy
zad1(app);
zad2(app);
zad3(app);
zad4(app);
zad5(app);

// ─── Start serwera ───
app.listen(PORT, '0.0.0.0', () => {
  console.log(`\n🚀 Serwer Node.js działa na http://localhost:${PORT}`);
  console.log(`\n📋 Dostępne endpointy:`);
  console.log(`   GET  /                         → Strona główna`);
  console.log(`   GET  /api/hello                → Zad 1: Hello World + data`);
  console.log(`   GET  /api/oblicz?promien=7      → Zad 2: Parametry GET`);
  console.log(`   POST /api/zamowienie            → Zad 3: Dane POST (JSON)`);
  console.log(`   GET  /api/produkty              → Zad 4: REST API produktów`);
  console.log(`   POST /api/produkty              → Zad 4: Dodaj produkt`);
  console.log(`   GET  /api/produkty-db           → Zad 5: Odczyt z MySQL`);
  console.log(`   POST /api/produkty-db           → Zad 5: Zapis do MySQL\n`);
});
