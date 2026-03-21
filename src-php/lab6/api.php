<?php
/*
    ╔══════════════════════════════════════════════════════════╗
    ║  LABORATORIUM 6: REST API w PHP                         ║
    ║  Endpoint: /lab6/api.php                                ║
    ║  Obsługuje: GET (lista/filtr) i POST (dodaj) i DELETE   ║
    ║  Frontend (index.html) komunikuje się przez fetch()     ║
    ╚══════════════════════════════════════════════════════════╝
*/

declare(strict_types=1);

// Nagłówki — informujemy przeglądarkę: "To jest JSON, nie HTML"
header('Content-Type: application/json; charset=utf-8');
// CORS — pozwalamy frontendowi (nawet z innego portu) wysyłać żądania
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Obsługa preflight request (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ─── Połączenie z bazą ───
try {
    $pdo = new PDO(
        'mysql:host=db;dbname=cms_db;charset=utf8mb4',
        'root', 'root',
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Błąd połączenia z bazą danych']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// ═══════════════════════════
// GET — Pobierz produkty
// ═══════════════════════════
if ($method === 'GET') {
    $category = $_GET['category'] ?? null;
    $search   = $_GET['search'] ?? null;

    $sql    = "SELECT * FROM products";
    $params = [];
    $where  = [];

    if ($category && $category !== 'all') {
        $where[]           = "category = :category";
        $params[':category'] = $category;
    }
    if ($search) {
        $where[]         = "name LIKE :search";
        $params[':search'] = "%$search%";
    }

    if (!empty($where)) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }
    $sql .= " ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    echo json_encode($products);
    exit;
}

// ═══════════════════════════
// POST — Dodaj nowy produkt
// ═══════════════════════════
if ($method === 'POST') {
    // Odczytaj JSON z body żądania (nie $_POST — bo to nie formularz HTML!)
    $input = json_decode(file_get_contents('php://input'), true);

    $name     = trim($input['name'] ?? '');
    $price    = (float) ($input['price'] ?? 0);
    $category = trim($input['category'] ?? '');
    $in_stock = (int) ($input['in_stock'] ?? 0);

    // Walidacja
    if (empty($name) || $price <= 0 || empty($category)) {
        http_response_code(400);
        echo json_encode(['error' => 'Wypełnij wszystkie pola: name, price, category']);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO products (name, price, category, in_stock) 
        VALUES (:name, :price, :category, :in_stock)
    ");
    $stmt->execute([
        ':name'     => $name,
        ':price'    => $price,
        ':category' => $category,
        ':in_stock' => $in_stock,
    ]);

    $newId = (int) $pdo->lastInsertId();

    http_response_code(201); // 201 Created
    echo json_encode([
        'message' => 'Produkt dodany',
        'id'      => $newId,
        'product' => ['id' => $newId, 'name' => $name, 'price' => $price, 'category' => $category, 'in_stock' => $in_stock],
    ]);
    exit;
}

// ═══════════════════════════
// DELETE — Usuń produkt
// ═══════════════════════════
if ($method === 'DELETE') {
    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Podaj id produktu do usunięcia']);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => "Nie znaleziono produktu #$id"]);
        exit;
    }

    echo json_encode(['message' => "Usunięto produkt #$id"]);
    exit;
}

// Nieobsługiwana metoda
http_response_code(405);
echo json_encode(['error' => 'Metoda niedozwolona. Użyj GET, POST lub DELETE']);