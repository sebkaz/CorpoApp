CREATE DATABASE IF NOT EXISTS  cms_db;
USE cms_db;

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author VARCHAR(50) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO posts (author, content) VALUES ('Jan Kowalski', 'Witajcie na nowej tablicy ogłoszeń!'),
('Anna Nowak', 'Sprzedam notatki z zeszłęgo semestru. Tanio!');

