CREATE TABLE usuarios (
id_user INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(50) NOT NULL,
login VARCHAR(50) NOT NULL UNIQUE,
senha VARCHAR(255) NOT NULL
);

CREATE TABLE categorias (
id_categ INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(50) NOT NULL,
tipo VARCHAR(50) NOT NULL
);

CREATE TABLE transacoes (
id_tran INT AUTO_INCREMENT PRIMARY KEY,
descricao VARCHAR(100) NOT NULL,
valor DECIMAL(10,2) NOT NULL,
datatran DATE NOT NULL,
pk_categ INT NOT NULL,
pk_user INT NOT NULL,
CONSTRAINT fk_transacoes_categoria FOREIGN KEY (pk_categ) REFERENCES categorias(id_categ),
CONSTRAINT fk_transacoes_usuario FOREIGN KEY (pk_user) REFERENCES usuarios(id_user)
);




// insert dos dados

INSERT INTO `usuarios` (`nome`, `login`, `senha`)
VALUES
  ('Mariana', 'mari_batista', 'senha67'),
  ('Lucas', 'lucas_p', 'senha456'),
  ('Beamom', 'mom_bea', 'senha789'),
  ('beyonce', 'giselle_b', 'senha321'),
  ('lady_gaga', 'mother_monsters', 'senha666');



INSERT INTO `categorias` (`nome`, `tipo`)
VALUES
  ('Salário', 'receita'),
  ('Freelance', 'receita'),
  ('Mercado', 'despesa'),
  ('Transporte', 'despesa'),
  ('Moradia', 'despesa');



INSERT INTO `transacoes` (`descricao`, `valor`, `datatran`, `pk_categ`, `pk_user`)
VALUES
  ('Salário mensal', 3200.00, '2026-11-05', 1, 1),
  ('Projeto web freelance', 1450.00, '2026-11-10', 2, 2),
  ('Compras do mês', 420.50, '2026-11-12', 3, 3),
  ('Recarga transporte', 180.00, '2026-11-15', 4, 4),
  ('Aluguel e condomínio', 1350.00, '2026-11-20', 5, 5);


INSERT INTO `transacoes` (`descricao`, `valor`, `datatran`, `pk_categ`, `pk_user`)
VALUES
  ('Bônus trimestral', 950.00, '2026-11-21', 1, 2),
  ('Consultoria rápida', 680.00, '2026-11-22', 2, 1),
  ('Feira da semana', 165.90, '2026-11-24', 3, 4),
  ('Uber e metrô', 94.50, '2026-11-25', 4, 5),
  ('Conta de luz e internet', 275.00, '2026-11-26', 5, 3);