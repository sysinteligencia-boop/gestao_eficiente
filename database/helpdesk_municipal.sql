-- Helpdesk Municipal - Script de criação (MySQL 8+)
-- Banco: helpdesk_municipal

CREATE DATABASE IF NOT EXISTS helpdesk_municipal
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE helpdesk_municipal;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS historico;
DROP TABLE IF EXISTS anexos;
DROP TABLE IF EXISTS comentarios;
DROP TABLE IF EXISTS demandas;
DROP TABLE IF EXISTS sla;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS unidades;
DROP TABLE IF EXISTS setores;
DROP TABLE IF EXISTS secretarias;
DROP TABLE IF EXISTS subcategorias;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS roles;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE roles (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(40) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `level` INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_roles_key (`key`),
  KEY ix_roles_level (`level`)
) ENGINE=InnoDB;

CREATE TABLE secretarias (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(160) NOT NULL,
  secretary_user_id INT UNSIGNED NULL,
  email VARCHAR(190) NULL,
  phone VARCHAR(40) NULL,
  address_full VARCHAR(255) NULL,
  latitude DECIMAL(10,7) NULL,
  longitude DECIMAL(10,7) NULL,
  sla_hours_default INT NOT NULL DEFAULT 48,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_secretarias_name (name),
  KEY ix_secretarias_active (is_active),
  KEY ix_secretarias_secretary_user (secretary_user_id)
) ENGINE=InnoDB;

CREATE TABLE setores (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  secretaria_id INT UNSIGNED NOT NULL,
  name VARCHAR(160) NOT NULL,
  responsible_user_id INT UNSIGNED NULL,
  email VARCHAR(190) NULL,
  phone VARCHAR(40) NULL,
  address_full VARCHAR(255) NULL,
  latitude DECIMAL(10,7) NULL,
  longitude DECIMAL(10,7) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_setores_secretaria_name (secretaria_id, name),
  KEY ix_setores_active (is_active),
  KEY ix_setores_responsible_user (responsible_user_id),
  CONSTRAINT fk_setores_secretarias
    FOREIGN KEY (secretaria_id) REFERENCES secretarias(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE unidades (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  secretaria_id INT UNSIGNED NULL,
  setor_id INT UNSIGNED NULL,
  name VARCHAR(200) NOT NULL,
  type VARCHAR(80) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_unidades_secretaria (secretaria_id),
  KEY ix_unidades_setor (setor_id),
  KEY ix_unidades_active (is_active),
  CONSTRAINT fk_unidades_secretarias
    FOREIGN KEY (secretaria_id) REFERENCES secretarias(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_unidades_setores
    FOREIGN KEY (setor_id) REFERENCES setores(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  role_id INT UNSIGNED NOT NULL,
  secretaria_id INT UNSIGNED NULL,
  setor_id INT UNSIGNED NULL,
  unidade_id INT UNSIGNED NULL,
  name VARCHAR(160) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NULL,
  address_full VARCHAR(255) NULL,
  job_title VARCHAR(120) NULL,
  password_hash VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  KEY ix_users_role (role_id),
  KEY ix_users_secretaria (secretaria_id),
  KEY ix_users_setor (setor_id),
  KEY ix_users_unidade (unidade_id),
  KEY ix_users_active (is_active),
  CONSTRAINT fk_users_roles
    FOREIGN KEY (role_id) REFERENCES roles(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_users_secretarias
    FOREIGN KEY (secretaria_id) REFERENCES secretarias(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_users_setores
    FOREIGN KEY (setor_id) REFERENCES setores(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_users_unidades
    FOREIGN KEY (unidade_id) REFERENCES unidades(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

ALTER TABLE secretarias
  ADD CONSTRAINT fk_secretarias_secretary_user
    FOREIGN KEY (secretary_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL;

ALTER TABLE setores
  ADD CONSTRAINT fk_setores_responsible_user
    FOREIGN KEY (responsible_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL;

CREATE TABLE categorias (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(160) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categorias_name (name),
  KEY ix_categorias_active (is_active)
) ENGINE=InnoDB;

CREATE TABLE subcategorias (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  categoria_id INT UNSIGNED NOT NULL,
  name VARCHAR(160) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_subcategorias_cat_name (categoria_id, name),
  KEY ix_subcategorias_active (is_active),
  CONSTRAINT fk_subcategorias_categorias
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE sla (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  secretaria_id INT UNSIGNED NULL,
  categoria_id INT UNSIGNED NULL,
  subcategoria_id INT UNSIGNED NULL,
  hours INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_sla_secretaria (secretaria_id),
  KEY ix_sla_categoria (categoria_id),
  KEY ix_sla_subcategoria (subcategoria_id),
  CONSTRAINT fk_sla_secretarias
    FOREIGN KEY (secretaria_id) REFERENCES secretarias(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_sla_categorias
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_sla_subcategorias
    FOREIGN KEY (subcategoria_id) REFERENCES subcategorias(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE demandas (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  code VARCHAR(30) NOT NULL,
  opened_by_user_id INT UNSIGNED NOT NULL,
  secretaria_id INT UNSIGNED NULL,
  setor_id INT UNSIGNED NULL,
  unidade_id INT UNSIGNED NULL,
  categoria_id INT UNSIGNED NULL,
  subcategoria_id INT UNSIGNED NULL,
  title VARCHAR(220) NOT NULL,
  description TEXT NOT NULL,
  status VARCHAR(40) NOT NULL,
  priority VARCHAR(20) NOT NULL DEFAULT 'SEM',
  assigned_user_id INT UNSIGNED NULL,
  secretaria_dispatch_user_id INT UNSIGNED NULL,
  secretaria_dispatch_text TEXT NULL,
  secretaria_dispatch_at DATETIME NULL,
  sla_due_at DATETIME NULL,
  sla_status VARCHAR(20) NOT NULL DEFAULT 'SEM_SLA',
  resolution_tag VARCHAR(40) NULL,
  resolved_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_demandas_code (code),
  KEY ix_demandas_status (status),
  KEY ix_demandas_priority (priority),
  KEY ix_demandas_sla_status (sla_status),
  KEY ix_demandas_created_at (created_at),
  KEY ix_demandas_secretaria (secretaria_id),
  KEY ix_demandas_assigned (assigned_user_id),
  CONSTRAINT fk_demandas_opened_by
    FOREIGN KEY (opened_by_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_demandas_secretarias
    FOREIGN KEY (secretaria_id) REFERENCES secretarias(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_demandas_setores
    FOREIGN KEY (setor_id) REFERENCES setores(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_demandas_unidades
    FOREIGN KEY (unidade_id) REFERENCES unidades(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_demandas_categorias
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_demandas_subcategorias
    FOREIGN KEY (subcategoria_id) REFERENCES subcategorias(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_demandas_assigned
    FOREIGN KEY (assigned_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_demandas_dispatch_user
    FOREIGN KEY (secretaria_dispatch_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE comentarios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  demanda_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  message TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_comentarios_demanda (demanda_id),
  CONSTRAINT fk_comentarios_demandas
    FOREIGN KEY (demanda_id) REFERENCES demandas(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_comentarios_users
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE anexos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  demanda_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL,
  mime_type VARCHAR(120) NOT NULL,
  size_bytes BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_anexos_demanda (demanda_id),
  KEY ix_anexos_user (user_id),
  CONSTRAINT fk_anexos_demandas
    FOREIGN KEY (demanda_id) REFERENCES demandas(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_anexos_users
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE historico (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  demanda_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  action VARCHAR(80) NOT NULL,
  meta_json JSON NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_historico_demanda (demanda_id),
  KEY ix_historico_user (user_id),
  KEY ix_historico_action (action),
  CONSTRAINT fk_historico_demandas
    FOREIGN KEY (demanda_id) REFERENCES demandas(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_historico_users
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO roles (`key`, `name`, `level`) VALUES
  ('ADMINISTRADOR', 'Administrador', 100),
  ('PREFEITO', 'Prefeito/Gestor', 90),
  ('SECRETARIO', 'Secretário', 70),
  ('DIRETOR', 'Diretor/Setor', 50),
  ('TECNICO', 'Técnico', 40);

INSERT INTO secretarias (name, email, phone, address_full, latitude, longitude, sla_hours_default, is_active) VALUES
  ('TI', 'ti@municipio.local', '(00) 0000-0001', 'Centro, Rua Principal, 100 - Município/UF', -23.5505200, -46.6333080, 24, 1),
  ('Obras', 'obras@municipio.local', '(00) 0000-0002', 'Centro, Rua das Obras, 200 - Município/UF', -23.5510000, -46.6340000, 72, 1),
  ('Saúde', 'saude@municipio.local', '(00) 0000-0003', 'Centro, Av. da Saúde, 300 - Município/UF', -23.5520000, -46.6350000, 48, 1),
  ('Educação', 'educacao@municipio.local', '(00) 0000-0004', 'Centro, Av. da Educação, 400 - Município/UF', -23.5530000, -46.6360000, 48, 1);

INSERT INTO setores (secretaria_id, name, email, phone, address_full, latitude, longitude, is_active) VALUES
  ((SELECT id FROM secretarias WHERE name = 'TI' LIMIT 1), 'Suporte', 'suporte.ti@municipio.local', '(00) 0000-0011', 'Centro, Rua Principal, 100 - Sala TI', -23.5505200, -46.6333080, 1),
  ((SELECT id FROM secretarias WHERE name = 'TI' LIMIT 1), 'Infra e Redes', 'infra.ti@municipio.local', '(00) 0000-0012', 'Centro, Rua Principal, 100 - Sala Infra', -23.5506000, -46.6334000, 1),
  ((SELECT id FROM secretarias WHERE name = 'Educação' LIMIT 1), 'Escola', 'escolas@municipio.local', '(00) 0000-0021', 'Bairro Escola, Rua da Escola, 10 - Município/UF', -23.5540000, -46.6370000, 1),
  ((SELECT id FROM secretarias WHERE name = 'Educação' LIMIT 1), 'Transporte Escolar', 'transporte.escolar@municipio.local', '(00) 0000-0022', 'Garagem Municipal, Rua do Transporte, 20 - Município/UF', -23.5550000, -46.6380000, 1);

INSERT INTO categorias (name, is_active) VALUES
  ('Hardware', 1),
  ('Software', 1),
  ('Rede', 1),
  ('Infraestrutura', 1);

INSERT INTO subcategorias (categoria_id, name, is_active) VALUES
  ((SELECT id FROM categorias WHERE name = 'Hardware' LIMIT 1), 'Memória', 1),
  ((SELECT id FROM categorias WHERE name = 'Hardware' LIMIT 1), 'HD/SSD', 1),
  ((SELECT id FROM categorias WHERE name = 'Software' LIMIT 1), 'Instalação', 1),
  ((SELECT id FROM categorias WHERE name = 'Software' LIMIT 1), 'Erro', 1),
  ((SELECT id FROM categorias WHERE name = 'Rede' LIMIT 1), 'Internet', 1),
  ((SELECT id FROM categorias WHERE name = 'Infraestrutura' LIMIT 1), 'Elétrica', 1);

INSERT INTO sla (secretaria_id, categoria_id, subcategoria_id, hours) VALUES
  ((SELECT id FROM secretarias WHERE name = 'TI' LIMIT 1), (SELECT id FROM categorias WHERE name = 'Rede' LIMIT 1), NULL, 12),
  ((SELECT id FROM secretarias WHERE name = 'TI' LIMIT 1), NULL, NULL, 24);

INSERT INTO users (role_id, secretaria_id, setor_id, unidade_id, name, email, phone, address_full, job_title, password_hash, is_active) VALUES
(
  (SELECT id FROM roles WHERE `key` = 'ADMINISTRADOR' LIMIT 1),
  NULL, NULL, NULL,
  'Admin', 'admin@localhost',
  '(00) 0000-9999', 'Centro, Prefeitura, 1 - Município/UF', 'Administrador do Sistema',
  '$2y$10$EfTlxjAKFKhevhSHej24BedRcnsqgy8M6M.ZJjlsHz273HHrnUmRe',
  1
),
(
  (SELECT id FROM roles WHERE `key` = 'SECRETARIO' LIMIT 1),
  (SELECT id FROM secretarias WHERE name = 'Educação' LIMIT 1),
  NULL, NULL,
  'Ana Paula', 'secretario.educacao@localhost',
  '(00) 90000-0001', 'Centro, Av. da Educação, 400 - Município/UF', 'Secretária de Educação',
  '$2y$10$EfTlxjAKFKhevhSHej24BedRcnsqgy8M6M.ZJjlsHz273HHrnUmRe',
  1
),
(
  (SELECT id FROM roles WHERE `key` = 'DIRETOR' LIMIT 1),
  (SELECT id FROM secretarias WHERE name = 'Educação' LIMIT 1),
  (SELECT id FROM setores WHERE name = 'Escola' AND secretaria_id = (SELECT id FROM secretarias WHERE name = "Educação" LIMIT 1) LIMIT 1),
  NULL,
  'Roberto Souza', 'roberto.souza@localhost',
  '(00) 90000-0002', 'Bairro Escola, Rua da Escola, 10 - Município/UF', 'Diretor Escolar',
  '$2y$10$EfTlxjAKFKhevhSHej24BedRcnsqgy8M6M.ZJjlsHz273HHrnUmRe',
  1
),
(
  (SELECT id FROM roles WHERE `key` = 'SECRETARIO' LIMIT 1),
  (SELECT id FROM secretarias WHERE name = 'TI' LIMIT 1),
  NULL, NULL,
  'Marcos Lima', 'secretario.ti@localhost',
  '(00) 90000-0101', 'Centro, Rua Principal, 100 - Município/UF', 'Secretário de TI',
  '$2y$10$EfTlxjAKFKhevhSHej24BedRcnsqgy8M6M.ZJjlsHz273HHrnUmRe',
  1
),
(
  (SELECT id FROM roles WHERE `key` = 'TECNICO' LIMIT 1),
  (SELECT id FROM secretarias WHERE name = 'TI' LIMIT 1),
  (SELECT id FROM setores WHERE name = 'Suporte' AND secretaria_id = (SELECT id FROM secretarias WHERE name = "TI" LIMIT 1) LIMIT 1),
  NULL,
  'Carlos TI', 'carlos.ti@localhost',
  '(00) 90000-0102', 'Centro, Rua Principal, 100 - Sala TI', 'Técnico de Suporte',
  '$2y$10$EfTlxjAKFKhevhSHej24BedRcnsqgy8M6M.ZJjlsHz273HHrnUmRe',
  1
);

UPDATE secretarias
SET secretary_user_id = (SELECT id FROM users WHERE email = 'secretario.educacao@localhost' LIMIT 1)
WHERE name = 'Educação';

UPDATE secretarias
SET secretary_user_id = (SELECT id FROM users WHERE email = 'secretario.ti@localhost' LIMIT 1)
WHERE name = 'TI';

UPDATE setores
SET responsible_user_id = (SELECT id FROM users WHERE email = 'roberto.souza@localhost' LIMIT 1)
WHERE name = 'Escola'
  AND secretaria_id = (SELECT id FROM secretarias WHERE name = 'Educação' LIMIT 1);
