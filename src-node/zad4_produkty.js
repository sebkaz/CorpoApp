/*
  ═══════════════════════════════════════════════
  ZADANIE 4: REST API — CRUD na produktach
  ═══════════════════════════════════════════════

  Odpowiednik PHP: lab4/index.php (dane w tablicy)
  ale tutaj jako prawdziwe REST API z metodami HTTP.

  Różnica kluczowa:
    PHP: każde żądanie = nowy proces → tablica znika po odpowiedzi
    Node: serwer żyje cały czas → tablica jest w pamięci między requestami!
    (dlatego można dodawać/usuwać bez bazy danych)

  TEST:
    GET    http://localhost:3000/api/produkty
    GET    http://localhost:3000/api/produkty?category=elektronika
    GET    http://localhost:3000/api/produkty/1
    POST   http://localhost:3000/api/produkty     + JSON body
    DELETE http://localhost:3000/api/produkty/1
*/

module.exports = function(app) {

  // "Baza danych" w pamięci — w PHP to by zniknęło po każdym requeście!
  // W Node.js: żyje dopóki serwer działa
  let nextId = 7;
  const produkty = [
    { id: 1, name: "Laptop ThinkPad X1",  price: 5499.99, category: "elektronika", in_stock: 15 },
    { id: 2, name: "Monitor Dell 27\"",   price: 1899.00, category: "elektronika", in_stock: 8 },
    { id: 3, name: "Słuchawki Sony",      price: 1499.00, category: "audio",       in_stock: 23 },
    { id: 4, name: "Klawiatura Keychron",  price: 849.00, category: "peryferia",   in_stock: 12 },
    { id: 5, name: "Myszka Logitech",     price: 449.00,  category: "peryferia",   in_stock: 30 },
    { id: 6, name: "Webcam Elgato",       price: 699.00,  category: "peryferia",   in_stock: 0 },
  ];

  // ═══ GET /api/produkty — lista (z opcjonalnym filtrem) ═══
  // Odpowiednik: SELECT * FROM products WHERE category = ?
  app.get('/api/produkty', (req, res) => {
    let wynik = produkty;

    // Filtrowanie po kategorii: ?category=elektronika
    if (req.query.category && req.query.category !== 'all') {
      wynik = wynik.filter(p => p.category === req.query.category);
    }

    // Wyszukiwanie: ?search=laptop
    if (req.query.search) {
      const szukaj = req.query.search.toLowerCase();
      wynik = wynik.filter(p => p.name.toLowerCase().includes(szukaj));
    }

    // Sortowanie: ?sort=price_asc lub ?sort=price_desc
    if (req.query.sort === 'price_asc') {
      wynik = [...wynik].sort((a, b) => a.price - b.price);
    } else if (req.query.sort === 'price_desc') {
      wynik = [...wynik].sort((a, b) => b.price - a.price);
    }

    res.json({
      count: wynik.length,
      products: wynik
    });
  });

  // ═══ GET /api/produkty/:id — jeden produkt ═══
  // Odpowiednik: SELECT * FROM products WHERE id = :id
  app.get('/api/produkty/:id', (req, res) => {
    const id = parseInt(req.params.id);
    const produkt = produkty.find(p => p.id === id);

    if (!produkt) {
      return res.status(404).json({ error: `Nie znaleziono produktu #${id}` });
    }

    res.json(produkt);
  });

  // ═══ POST /api/produkty — dodaj nowy ═══
  // Odpowiednik: INSERT INTO products (...) VALUES (...)
  app.post('/api/produkty', (req, res) => {
    const { name, price, category, in_stock = 0 } = req.body;

    // Walidacja
    if (!name || !price || !category) {
      return res.status(400).json({
        error: "Wymagane pola: name, price, category"
      });
    }

    const nowy = {
      id: nextId++,
      name,
      price: parseFloat(price),
      category,
      in_stock: parseInt(in_stock)
    };

    produkty.push(nowy);

    // 201 Created + zwróć nowy obiekt
    res.status(201).json({
      message: `Dodano: ${name}`,
      product: nowy
    });
  });

  // ═══ DELETE /api/produkty/:id — usuń ═══
  // Odpowiednik: DELETE FROM products WHERE id = :id
  app.delete('/api/produkty/:id', (req, res) => {
    const id = parseInt(req.params.id);
    const index = produkty.findIndex(p => p.id === id);

    if (index === -1) {
      return res.status(404).json({ error: `Nie znaleziono produktu #${id}` });
    }

    const usuniety = produkty.splice(index, 1)[0];
    res.json({ message: `Usunięto: ${usuniety.name}` });
  });

};
