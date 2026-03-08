<?php
// 1. Sprawdzamy, czy ktoś faktycznie wysłał formularz metodą POST
// (Zabezpiecza to przed sytuacją, gdyby ktoś po prostu wpisał w pasku adresu localhost:8000/add.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 2. Odbieramy dane z tablicy $_POST. 
    // Funkcja trim() usuwa niepotrzebne spacje z początku i końca.
    // Operator ?? '' zapobiega błędom, gdyby pole z jakiegoś powodu nie istniało.
    $author = trim($_POST['author'] ?? '');
    $content = trim($_POST['content'] ?? '');

    // 3. Prosta walidacja: czy pola nie są puste?
    if (!empty($author) && !empty($content)) {
        
        $host = 'db';
        $dbname = 'cms_db';
        $user = 'root';
        $pass = 'root';

        try {
            // Połączenie z bazą (tak samo jak w index.php)
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // 4. BEZPIECZNY ZAPIS - Prepared Statements (Instrukcje przygotowane)
            // Używamy "placeholders" (:author, :content) zamiast wklejać zmienne prosto w SQL.
            // To chroni naszą bazę w 100% przed atakami SQL Injection!
            $stmt = $pdo->prepare("INSERT INTO posts (author, content) VALUES (:author, :content)");
            
            // Wykonujemy zapytanie, podpinając prawdziwe dane pod placeholdery
            $stmt->execute([
                ':author' => $author,
                ':content' => $content
            ]);

        } catch(PDOException $e) {
            // W środowisku produkcyjnym zapisalibyśmy to do logów, a użytkownikowi pokazali ładną stronę błędu.
            die("Błąd zapisu do bazy: " . $e->getMessage());
        }
    }
}

// 5. Wzorzec PRG (POST-Redirect-GET)
// Niezależnie od tego, czy zapis się udał, czy nie (albo jeśli ktoś wszedł tu GET-em),
// przekierowujemy użytkownika z powrotem na stronę główną.
header('Location: /');
exit; // Zawsze dajemy exit po header('Location: ...'), żeby zatrzymać dalsze wykonywanie skryptu