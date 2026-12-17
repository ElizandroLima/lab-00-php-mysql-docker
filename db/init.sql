-- Roda automaticamente só na PRIMEIRA criação do volume do MySQL.
-- Sem isto, o cliente do entrypoint pode interpretar o arquivo em outro charset
-- e gravar acentos duplicados (ex.: Pão virando PÃ£o).
SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(30) NOT NULL UNIQUE,
  razao_social VARCHAR(180) NOT NULL,
  cnpj VARCHAR(14) NULL,
  email VARCHAR(180) NULL,
  telefone VARCHAR(30) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO clientes (codigo, razao_social, cnpj, email, telefone, ativo) VALUES
  ('CLI-1001', 'Padaria Pão Dourado LTDA', '12345678000190', 'contato@paodourado.com.br', NULL, 1),
  ('CLI-1002', 'Mercado Boa Praça ME', '98765432000110', 'contato@boapraca.com.br', '11999990000', 1)
AS novo
ON DUPLICATE KEY UPDATE razao_social = novo.razao_social;
