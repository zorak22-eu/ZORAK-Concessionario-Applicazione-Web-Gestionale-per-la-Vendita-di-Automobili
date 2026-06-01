CREATE DATABASE IF NOT EXISTS zorak_concessionario;

USE zorak_concessionario;

DROP TABLE IF EXISTS auto;

CREATE TABLE
    auto (
        id INT AUTO_INCREMENT PRIMARY KEY,
        modello VARCHAR(100) NOT NULL,
        anno INT NOT NULL,
        colore VARCHAR(50) NOT NULL,
        kilometri INT NOT NULL,
        foto TEXT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

INSERT INTO
    auto (modello, anno, colore, kilometri, foto)
VALUES
    (
        'BMW Serie 3',
        2021,
        'Nero',
        45000,
        'https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1200&q=80'
    ),
    (
        'Audi A4',
        2020,
        'Bianco',
        38500,
        'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?auto=format&fit=crop&w=1200&q=80'
    ),
    (
        'Mercedes Classe C',
        2019,
        'Rosso',
        52000,
        'https://images.unsplash.com/photo-1616788494672-ec7ca25fdda9?auto=format&fit=crop&w=1200&q=80'
    ),
    (
        'Volkswagen Golf',
        2018,
        'Blu',
        60200,
        'https://images.unsplash.com/photo-1542362567-b07e54358753?auto=format&fit=crop&w=1200&q=80'
    );