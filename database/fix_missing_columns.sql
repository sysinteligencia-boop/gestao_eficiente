-- Helpdesk Municipal - Correção de colunas faltantes
-- Execute com o usuário root ou com privilégios de ALTER

USE helpdesk_municipal;

-- Adicionar colunas faltantes em 'secretarias'
ALTER TABLE secretarias
  ADD COLUMN email VARCHAR(190) NULL AFTER secretary_user_id,
  ADD COLUMN phone VARCHAR(40) NULL AFTER email,
  ADD COLUMN address_full VARCHAR(255) NULL AFTER phone,
  ADD COLUMN latitude DECIMAL(10,7) NULL AFTER address_full,
  ADD COLUMN longitude DECIMAL(10,7) NULL AFTER latitude;

-- Adicionar colunas faltantes em 'setores'
ALTER TABLE setores
  ADD COLUMN responsible_user_id INT UNSIGNED NULL AFTER name,
  ADD COLUMN email VARCHAR(190) NULL AFTER responsible_user_id,
  ADD COLUMN phone VARCHAR(40) NULL AFTER email,
  ADD COLUMN address_full VARCHAR(255) NULL AFTER phone,
  ADD COLUMN latitude DECIMAL(10,7) NULL AFTER address_full,
  ADD COLUMN longitude DECIMAL(10,7) NULL AFTER latitude;

-- Adicionar índices e chaves estrangeiras para setores
ALTER TABLE setores
  ADD KEY ix_setores_responsible_user (responsible_user_id),
  ADD CONSTRAINT fk_setores_responsible_user
    FOREIGN KEY (responsible_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL;

-- Atualizar secretarias para adicionar índices se não existirem (já devem existir pelo script original)
-- ALTER TABLE secretarias
--   ADD KEY ix_secretarias_secretary_user (secretary_user_id),
--   ADD CONSTRAINT fk_secretarias_secretary_user
--     FOREIGN KEY (secretary_user_id) REFERENCES users(id)
--     ON UPDATE CASCADE ON DELETE SET NULL;

SHOW COLUMNS FROM secretarias;
SHOW COLUMNS FROM setores;
