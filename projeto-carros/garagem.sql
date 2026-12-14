CREATE DATABASE IF NOT EXISTS garagem_aula
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE garagem_aula;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS marcas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS modelos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    marca_id INT UNSIGNED NOT NULL,
    nome VARCHAR(60) NOT NULL,
    UNIQUE (marca_id, nome),
    FOREIGN KEY (marca_id) REFERENCES marcas(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS anuncios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    modelo_id INT UNSIGNED NOT NULL,
    versao VARCHAR(60) NOT NULL,
    ano SMALLINT UNSIGNED NOT NULL,
    preco DECIMAL(10,2) UNSIGNED NOT NULL,
    quilometragem INT UNSIGNED NOT NULL,
    cidade VARCHAR(80) NOT NULL,
    descricao TEXT NOT NULL,
    FOREIGN KEY (modelo_id) REFERENCES modelos(id)
) ENGINE=InnoDB;

-- Conta e dados de exemplo para uso local.
INSERT IGNORE INTO usuarios (nome, email, senha_hash) VALUES
    ('Administrador', 'admin@garagem.test', '$2y$12$6yDC25fYIMKzORD.zr.IXeMD57v6CvqTASM4QymHYZ12SUqmkqYs.');

INSERT IGNORE INTO marcas (id, nome) VALUES
    (1, 'Volkswagen'), (2, 'Honda'), (3, 'Fiat'), (4, 'Chevrolet'), (5, 'Toyota');

INSERT IGNORE INTO modelos (id, marca_id, nome) VALUES
    (1, 1, 'Jetta'), (2, 1, 'Golf'), (3, 2, 'Civic'), (4, 2, 'Fit'),
    (5, 3, 'Argo'), (6, 3, 'Strada'), (7, 4, 'Onix'), (8, 5, 'Corolla');

INSERT IGNORE INTO anuncios (id, modelo_id, versao, ano, preco, quilometragem, cidade, descricao) VALUES
    (1, 1, 'Comfortline 1.4 TSI', 2018, 82900.00, 91000, 'Capivari - SP', 'Exemplo de anúncio de um sedã automático para uso diário.'),
    (2, 3, 'Sport 2.0', 2019, 99900.00, 82000, 'Piracicaba - SP', 'Exemplo de anúncio de um Civic com câmbio automático.'),
    (3, 7, 'LT 1.0', 2022, 62900.00, 48000, 'Campinas - SP', 'Exemplo de anúncio de um hatch para o dia a dia.');
