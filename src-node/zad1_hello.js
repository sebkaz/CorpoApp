/*
  ═══════════════════════════════════════════════
  ZADANIE 1: Hello World + Data
  ═══════════════════════════════════════════════

  Odpowiednik PHP:
    echo "Hello World";
    echo date('H:i, j F Y');

  Różnica: W PHP Apache wywołuje plik .php.
  W Node.js MY definiujemy, jaki URL odpowiada jakiej funkcji.

  TEST:
    Otwórz w przeglądarce: http://localhost:3000/api/hello
*/

module.exports = function(app) {

  // GET /api/hello → zwraca JSON z powitaniem i datą
  // Odpowiednik: 3_Date.php
  app.get('/api/hello', (req, res) => {
    const teraz = new Date();

    res.json({
      wiadomosc: "Witaj z serwera Node.js!",
      data: teraz.toLocaleDateString('pl-PL', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      }),
      godzina: teraz.toLocaleTimeString('pl-PL'),
      timestamp: teraz.toISOString(),
      serwer: "Node.js " + process.version
    });
  });

  // GET /api/hello/:imie → dynamiczny segment URL
  // Odpowiednik PHP: /api/hello/Jan → $imie = "Jan"
  // W PHP (Flask-style): @app.route('/api/hello/<imie>')
  app.get('/api/hello/:imie', (req, res) => {
    const imie = req.params.imie;  // odpowiednik $_GET ale z URL path
    const godzina = new Date().getHours();

    let powitanie;
    if (godzina < 12) {
      powitanie = "Dzień dobry";
    } else if (godzina < 18) {
      powitanie = "Dobre popołudnie";
    } else {
      powitanie = "Dobry wieczór";
    }

    res.json({
      wiadomosc: `${powitanie}, ${imie}!`,
      godzina: godzina
    });
  });

};
