/*
  ═══════════════════════════════════════════════
  ZADANIE 2: Parametry GET (query string)
  ═══════════════════════════════════════════════

  Odpowiednik PHP:
    $promien = $_GET['promien'];
    $obwod = 2 * M_PI * $promien;
    echo json_encode(['obwod' => $obwod]);

  Różnica:
    PHP: $_GET['promien']
    Node: req.query.promien

  TEST:
    http://localhost:3000/api/oblicz?promien=7
    http://localhost:3000/api/oblicz?promien=7&precyzja=4
    http://localhost:3000/api/bmi?waga=80&wzrost=180
*/

module.exports = function(app) {

  // GET /api/oblicz?promien=7
  // Odpowiednik: 8_1_dane_do_programu.php?promien=7
  app.get('/api/oblicz', (req, res) => {
    const promien = parseFloat(req.query.promien);
    const precyzja = parseInt(req.query.precyzja) || 2;

    // Walidacja (odpowiednik: if(!isset($_GET['promien'])))
    if (isNaN(promien) || promien <= 0) {
      return res.status(400).json({
        error: "Podaj prawidłowy promień: /api/oblicz?promien=7"
      });
    }

    const obwod = 2 * Math.PI * promien;
    const pole = Math.PI * promien * promien;
    const objetosc = (4/3) * Math.PI * Math.pow(promien, 3);

    res.json({
      promien: promien,
      obwod: parseFloat(obwod.toFixed(precyzja)),
      pole: parseFloat(pole.toFixed(precyzja)),
      objetosc: parseFloat(objetosc.toFixed(precyzja)),
      precyzja: precyzja
    });
  });

  // GET /api/bmi?waga=80&wzrost=180
  // Kilka parametrów GET na raz
  app.get('/api/bmi', (req, res) => {
    const waga = parseFloat(req.query.waga);
    const wzrost = parseFloat(req.query.wzrost);

    if (isNaN(waga) || isNaN(wzrost) || waga <= 0 || wzrost <= 0) {
      return res.status(400).json({
        error: "Podaj wagę (kg) i wzrost (cm): /api/bmi?waga=80&wzrost=180"
      });
    }

    const wzrostM = wzrost / 100;
    const bmi = waga / (wzrostM * wzrostM);

    let kategoria;
    if (bmi < 18.5) kategoria = "niedowaga";
    else if (bmi < 25) kategoria = "waga prawidłowa";
    else if (bmi < 30) kategoria = "nadwaga";
    else kategoria = "otyłość";

    res.json({
      waga_kg: waga,
      wzrost_cm: wzrost,
      bmi: parseFloat(bmi.toFixed(1)),
      kategoria: kategoria
    });
  });

  // GET /api/temperatura?celsius=100
  // Odpowiednik zadania 3 z zestawu 1 (Celsjusz ↔ Fahrenheit)
  app.get('/api/temperatura', (req, res) => {
    const celsius = req.query.celsius !== undefined ? parseFloat(req.query.celsius) : null;
    const fahrenheit = req.query.fahrenheit !== undefined ? parseFloat(req.query.fahrenheit) : null;

    if (celsius !== null && !isNaN(celsius)) {
      const f = 1.8 * celsius + 32;
      return res.json({ celsius, fahrenheit: parseFloat(f.toFixed(2)), kierunek: "C → F" });
    }
    if (fahrenheit !== null && !isNaN(fahrenheit)) {
      const c = (fahrenheit - 32) / 1.8;
      return res.json({ celsius: parseFloat(c.toFixed(2)), fahrenheit, kierunek: "F → C" });
    }

    res.status(400).json({
      error: "Podaj ?celsius=100 lub ?fahrenheit=212"
    });
  });

};
