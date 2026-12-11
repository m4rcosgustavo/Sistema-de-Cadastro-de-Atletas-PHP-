CREATE DATABASE IF NOT EXISTS sistema_atletas
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'sistema_atletas'@'localhost' IDENTIFIED BY 'senha123';
GRANT ALL PRIVILEGES ON sistema_atletas.* TO 'sistema_atletas'@'localhost';
FLUSH PRIVILEGES;

USE sistema_atletas;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS atletas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    idade INT NOT NULL,
    esporte VARCHAR(100) NOT NULL
);
