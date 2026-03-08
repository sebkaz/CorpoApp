-- Tworzymy bazę z jawnym wskazaniem kodowania
CREATE DATABASE IF NOT EXISTS cms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cms_db;

-- Tworzymy tabelę z jawnym kodowaniem
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author VARCHAR(50) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO posts (author, content) VALUES 
('Jan Kowalski', 'Witajcie na nowej tablicy ogloszen!'),
('Anna Nowak', 'Sprzedam notatki z zeszlego semestru. Tanio!');

