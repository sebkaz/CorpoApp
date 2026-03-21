/*
  ═══════════════════════════════════════════════
  ZADANIE 5: Połączenie z bazą MySQL
  ═══════════════════════════════════════════════

  Odpowiednik PHP:
    $pdo = new PDO('mysql:host=db;dbname=cms_db', 'root', 'root');
    $stmt = $pdo->query("SELECT * FROM products");

  Różnica:
    PHP (PDO):  synchroniczne — $stmt->fetchAll() blokuje do wyniku
    Node.js:    asynchroniczne — await pool.query() nie blokuje serwera

  Używamy mysql2 z obsługą Promise (async/await).

  TEST:
    GET  http://localhost:3000/api/produkty-db
    GET  http://localhost:3000/api/produkty-db?category=elektronika
    POST http://localhost:3000/api/produkty-db  + JSON body
*/

module.exports = function(app) {

  // ─── Połączenie z bazą ───
  // Odpowiednik: dbc.php z define('DB_HOST','db') itd.
  // Pool = pula połączeń (lepsze niż Singleton z PHP — obsługuje wiele requestów naraz)
  let pool;
  try {
    const mysql = require('mysql2/promise');
    pool = mysql.createPool({
      host: 'db',            // nazwa kontenera z docker-compose!
      user: 'root',
      password: 'root',
      database: 'cms_db',
      charset: 'utf8mb4',    // odpowiednik charset=utf8mb4 w PDO
      waitForConnections: true,
      connectionLimit: 10
    });
    console.log('   ✅ MySQL pool utworzony (zad5)');
  } catch (err) {
    console.log('   ⚠️  mysql2 niedostępny — zad5 (baza) wyłączone. Uruchom: npm install');
  }

  // ═══ GET /api/produkty-db — odczyt z bazy ═══
  // Odpowiednik: wypisz.php
  app.get('/api/produkty-db', async (req, res) => {
    if (!pool) return res.status(500).json({ error: "Brak połączenia z bazą" });

    try {
      let sql = "SELECT * FROM products";
      const params = [];

      if (req.query.category && req.query.category !== 'all') {
        sql += " WHERE category = ?";        // ? = placeholder (jak :category w PDO)
        params.push(req.query.category);
      }

      sql += " ORDER BY id DESC";

      // await = czekaj na wynik, ale NIE blokuj serwera (inne requesty lecą dalej)
      // W PHP: $stmt->execute() blokuje cały proces
      const [rows] = await pool.query(sql, params);

      res.json({
        source: "MySQL (tabela products)",
        count: rows.length,
        products: rows
      });
    } catch (err) {
      console.error("Błąd SQL:", err.message);
      res.status(500).json({ error: "Błąd bazy danych: " + err.message });
    }
  });

  // ═══ POST /api/produkty-db — zapis do bazy ═══
  // Odpowiednik: INSERT z Prepared Statements (jak w lab5)
  app.post('/api/produkty-db', async (req, res) => {
    if (!pool) return res.status(500).json({ error: "Brak połączenia z bazą" });

    const { name, price, category, in_stock = 0 } = req.body;

    if (!name || !price || !category) {
      return res.status(400).json({ error: "Wymagane: name, price, category" });
    }

    try {
      // Prepared Statement — ? zamiast wartości (ochrona przed SQL Injection)
      // Odpowiednik PHP: $stmt = $pdo->prepare("INSERT ... VALUES (:name, :price, ...)")
      const [result] = await pool.query(
        "INSERT INTO products (name, price, category, in_stock) VALUES (?, ?, ?, ?)",
        [name, parseFloat(price), category, parseInt(in_stock)]
      );

      res.status(201).json({
        message: `Dodano: ${name}`,
        id: result.insertId       // odpowiednik $pdo->lastInsertId()
      });
    } catch (err) {
      console.error("Błąd INSERT:", err.message);
      res.status(500).json({ error: "Błąd zapisu: " + err.message });
    }
  });

  // ═══ DELETE /api/produkty-db/:id ═══
  app.delete('/api/produkty-db/:id', async (req, res) => {
    if (!pool) return res.status(500).json({ error: "Brak połączenia z bazą" });

    const id = parseInt(req.params.id);
    try {
      const [result] = await pool.query("DELETE FROM products WHERE id = ?", [id]);

      if (result.affectedRows === 0) {
        return res.status(404).json({ error: `Nie znaleziono produktu #${id}` });
      }
      res.json({ message: `Usunięto produkt #${id}` });
    } catch (err) {
      res.status(500).json({ error: err.message });
    }
  });

};
