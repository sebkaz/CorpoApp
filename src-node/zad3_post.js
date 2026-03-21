/*
  ═══════════════════════════════════════════════
  ZADANIE 3: Dane POST (JSON)
  ═══════════════════════════════════════════════

  Odpowiednik PHP:
    $opony = $_POST['iloscopon'];
    $dozaplaty = $olej * CENAOLEJ + ...;
    echo json_encode(['wartosc' => $dozaplaty]);

  Różnica:
    PHP: $_POST['klucz'] (dane z formularza)
         json_decode(file_get_contents('php://input')) (dane JSON)
    Node: req.body.klucz (automatycznie przez express.json())

  TEST (wklej do DevTools → Console):
    fetch('http://localhost:3000/api/zamowienie', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ opony: 4, olej: 2, swiece: 8 })
    }).then(r => r.json()).then(console.log)
*/

module.exports = function(app) {

  // Ceny — odpowiednik define('CENAOPONY', 180) w PHP
  const CENY = {
    opony: 180,
    olej: 68,
    swiece: 13
  };
  const TAX = 0.23;

  // POST /api/zamowienie
  app.post('/api/zamowienie', (req, res) => {
    // req.body = sparsowany JSON z body żądania
    // W PHP: json_decode(file_get_contents('php://input'), true)
    const { opony = 0, olej = 0, swiece = 0, adres = '' } = req.body;

    // Walidacja
    if (opony + olej + swiece === 0) {
      return res.status(400).json({
        error: "Nie złożyłeś poprawnie zamówienia! Podaj ilości produktów."
      });
    }

    // Obliczenia (identyczne jak w zamowienie.php)
    const ilosc = opony + olej + swiece;
    const netto = opony * CENY.opony + olej * CENY.olej + swiece * CENY.swiece;
    const brutto = netto * (1 + TAX);

    // Szczegóły zamówienia
    const pozycje = [];
    if (opony > 0) pozycje.push({ produkt: "Opony", ilosc: opony, cena_jed: CENY.opony, wartosc: opony * CENY.opony });
    if (olej > 0)  pozycje.push({ produkt: "Olej", ilosc: olej, cena_jed: CENY.olej, wartosc: olej * CENY.olej });
    if (swiece > 0) pozycje.push({ produkt: "Świece", ilosc: swiece, cena_jed: CENY.swiece, wartosc: swiece * CENY.swiece });

    // Odpowiedź JSON — odpowiednik echo json_encode([...])
    // HTTP 201 = Created (jak w REST z wykładu 1)
    res.status(201).json({
      status: "Zamówienie przyjęte",
      data: new Date().toLocaleString('pl-PL'),
      pozycje: pozycje,
      podsumowanie: {
        liczba_produktow: ilosc,
        netto: parseFloat(netto.toFixed(2)),
        podatek_vat: `${TAX * 100}%`,
        brutto: parseFloat(brutto.toFixed(2))
      },
      adres: adres || "(nie podano)"
    });
  });

};
