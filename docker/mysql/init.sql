-- =============================================================
-- Inicjalizacja bazy danych dla laboratoriów
-- Plik ładuje się automatycznie przy PIERWSZYM uruchomieniu MySQL
-- Aby przeładować: docker compose down -v && docker compose up
-- =============================================================

CREATE DATABASE IF NOT EXISTS cms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cms_db;

-- ─── Tablica ogłoszeń (Wykład + Lab 5) ───
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author VARCHAR(50) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO posts (author, content) VALUES 
('Jan Kowalski', 'Witajcie na nowej tablicy ogłoszeń!'),
('Anna Nowak', 'Sprzedam notatki z zeszłego semestru. Tanio!');

-- ─── Użytkownicy (Lab 5) ───
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Hasło dla obu: "test1234" (bcrypt hash)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@corpoapp.pl', '$2y$10$YourHashHerePlaceholderXXXXXXXXXXXXXXXXXXXXXXXXXX', 'admin'),
('Jan Kowalski', 'jan@wat.edu.pl', '$2y$10$YourHashHerePlaceholderXXXXXXXXXXXXXXXXXXXXXXXXXX', 'user');

-- ─── Produkty (Lab 5 + Lab 6 API) ───
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    in_stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO products (name, price, category, in_stock) VALUES
('Laptop ThinkPad X1', 5499.99, 'elektronika', 15),
('Monitor Dell 27"', 1899.00, 'elektronika', 8),
('Słuchawki Sony WH-1000XM5', 1499.00, 'audio', 23),
('Klawiatura Keychron Q1', 849.00, 'peryferia', 12),
('Myszka Logitech MX Master', 449.00, 'peryferia', 30),
('Webcam Elgato Facecam', 699.00, 'peryferia', 5);