<?php
// 1. Ustawienia połączenia z bazą danych
// Zauważ, że host to 'db' - tak nazwaliśmy nasz kontener w docker-compose.yml!
$host = 'db';
$dbname = 'cms_db';
$user = 'root';
$pass = 'root';

try {
    // 2. Nawiązanie połączenia przez PDO (z wymuszeniem UTF-8)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    // Ustawienie PDO, aby wyrzucało wyjątki (błędy) zamiast cichych ostrzeżeń
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 3. Pobranie wszystkich ogłoszeń z bazy danych, posortowanych od najnowszego
    $stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    // Jeśli coś pójdzie nie tak (np. baza leży), zatrzymujemy skrypt i wyświetlamy błąd
    die("Błąd połączenia z bazą danych: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CorpoApp - Tablica Ogłoszeń</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <header class="text-center mb-4">
                    <h1 class="display-5 fw-bold text-primary">📢 CorpoApp</h1>
                    <p class="text-muted">Wewnętrzna tablica ogłoszeń (Wersja PHP)</p>
                </header>

                <main>
                    <section class="card shadow-sm mb-5 border-0">
                        <div class="card-header bg-white border-bottom-0 pt-3">
                            <h2 class="h5 mb-0">Dodaj nowe ogłoszenie</h2>
                        </div>
                        <div class="card-body">
                            <form action="/add.php" method="POST">
                                <div class="mb-3">
                                    <label for="author" class="form-label text-muted small fw-bold text-uppercase">Twoje imię / Dział</label>
                                    <input type="text" class="form-control" id="author" name="author" required placeholder="np. Jan Kowalski (IT)">
                                </div>
                                <div class="mb-4">
                                    <label for="content" class="form-label text-muted small fw-bold text-uppercase">Treść ogłoszenia</label>
                                    <textarea class="form-control" id="content" name="content" rows="3" required placeholder="Wpisz treść komunikatu..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Opublikuj ogłoszenie</button>
                            </form>
                        </div>
                    </section>

                    <section>
                        <h2 class="h5 mb-3 text-muted border-bottom pb-2">Ostatnie wpisy</h2>
                        <div id="postsList">
                            
                            <?php if (empty($posts)): ?>
                                <div class="alert alert-info border-0 shadow-sm">
                                    Brak ogłoszeń na tablicy. Bądź pierwszy!
                                </div>
                            <?php else: ?>
                                <?php foreach ($posts as $post): ?>
                                    <article class="card mb-3 border-0 shadow-sm">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="card-subtitle text-primary mb-0 fw-bold">
                                                    <?= htmlspecialchars($post['author']) ?>
                                                </h6>
                                                <small class="text-muted">
                                                    <?= htmlspecialchars($post['created_at']) ?>
                                                </small>
                                            </div>
                                            <p class="card-text">
                                                <?= nl2br(htmlspecialchars($post['content'])) ?>
                                            </p>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            <?php endif; ?>

                        </div>
                    </section>
                </main>

            </div>
        </div>
    </div>

</body>
</html>