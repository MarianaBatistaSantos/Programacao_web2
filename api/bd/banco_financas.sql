SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS financas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE financas;

DROP TABLE IF EXISTS transacoes;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nome    VARCHAR(50)  NOT NULL,
  login   VARCHAR(50)  NOT NULL UNIQUE,
  senha   VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE categorias (
  id_categ INT AUTO_INCREMENT PRIMARY KEY,
  nome     VARCHAR(50) NOT NULL,
  tipo     ENUM('receita','despesa') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE transacoes (
  id_tran   INT AUTO_INCREMENT PRIMARY KEY,
  descricao VARCHAR(100)  NOT NULL,
  valor     DECIMAL(10,2) NOT NULL,
  datatran  DATE          NOT NULL,
  pk_categ  INT           NOT NULL,
  pk_user   INT           NOT NULL,
  CONSTRAINT fk_transacoes_categoria FOREIGN KEY (pk_categ) REFERENCES categorias(id_categ),
  CONSTRAINT fk_transacoes_usuario   FOREIGN KEY (pk_user)  REFERENCES usuarios(id_user)
) ENGINE=InnoDB;

INSERT INTO categorias (nome, tipo) VALUES
  ('Salário',    'receita'),
  ('Freelance',  'receita'),
  ('Mercado',    'despesa'),
  ('Transporte', 'despesa'),
  ('Moradia',    'despesa'),
  ('Lazer',      'despesa');

INSERT INTO usuarios (nome, login, senha) VALUES
  ('Mariana', 'mari_batista', '$2y$10$yxjE6/BVWGEFfUsaqqHyIetQWbgoJEtuRbnu3q.QzBsLNJchNexrq'),
  ('Lucas',   'lucas_p',      '$2y$10$yxjE6/BVWGEFfUsaqqHyIetQWbgoJEtuRbnu3q.QzBsLNJchNexrq');

INSERT INTO transacoes (descricao, valor, datatran, pk_categ, pk_user) VALUES
  ('Salário de setembro',      3200.00, '2026-09-05', 1, 1),
  ('Compras do mês',            410.30, '2026-09-12', 3, 1),
  ('Aluguel e condomínio',     1350.00, '2026-09-20', 5, 1),
  ('Salário de outubro',       3200.00, '2026-10-05', 1, 1),
  ('Projeto web freelance',    1450.00, '2026-10-10', 2, 1),
  ('Feira da semana',           165.90, '2026-10-18', 3, 1),
  ('Recarga transporte',        180.00, '2026-10-22', 4, 1),
  ('Salário de novembro',      3200.00, '2026-11-05', 1, 1),
  ('Consultoria rápida',        680.00, '2026-11-22', 2, 1),
  ('Compras do mês',            420.50, '2026-11-12', 3, 1),
  ('Cinema e lanche',            89.90, '2026-11-15', 6, 1),
  ('Aluguel e condomínio',     1350.00, '2026-11-20', 5, 1);

INSERT INTO transacoes (descricao, valor, datatran, pk_categ, pk_user) VALUES
  ('Salário de setembro',      2800.00, '2026-09-06', 1, 2),
  ('Conta de luz e internet',   275.00, '2026-09-14', 5, 2),
  ('Salário de outubro',       2800.00, '2026-10-06', 1, 2),
  ('Uber e metrô',               94.50, '2026-10-25', 4, 2),
  ('Salário de novembro',      2800.00, '2026-11-06', 1, 2),
  ('Bônus trimestral',          950.00, '2026-11-21', 1, 2),
  ('Supermercado',              310.75, '2026-11-09', 3, 2),
  ('Show com amigos',           180.00, '2026-11-23', 6, 2);
