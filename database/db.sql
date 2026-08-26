CREATE DATABASE animais_clinica;

USE animais_clinica;

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

CREATE TABLE animais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    id_cliente INT,
    raca VARCHAR(100) NOT NULL,
    especie VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id)
);