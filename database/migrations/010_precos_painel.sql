-- Versão 2.5 (ajuste final): mais campos comerciais, todos editáveis só pelo painel.
-- Esta atualização NÃO define nem altera preços: só cria a estrutura.
ALTER TABLE plans ADD COLUMN adhesion_fee DECIMAL(10,2) NULL AFTER install_exemption_text;
ALTER TABLE plans ADD COLUMN adhesion_fee_fiber DECIMAL(10,2) NULL AFTER adhesion_fee;

-- Outros valores por plano (ex.: taxa de reativação, segundo equipamento), cadastrados no painel
CREATE TABLE IF NOT EXISTS plan_price_items (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  plan_id      INT UNSIGNED  NOT NULL,
  label        VARCHAR(120)  NOT NULL,
  price        DECIMAL(10,2) NULL,
  price_fiber  DECIMAL(10,2) NULL,
  active       TINYINT(1)    NOT NULL DEFAULT 1,
  sort_order   INT           NOT NULL DEFAULT 0,
  INDEX idx_plan (plan_id),
  CONSTRAINT fk_price_item_plan FOREIGN KEY (plan_id) REFERENCES plans(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Nova condição geral (começa vazia e despublicada)
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('cc_sem_fibra', '', NOW()) ON DUPLICATE KEY UPDATE setting_key = setting_key;
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('cc_sem_fibra_on', '0', NOW()) ON DUPLICATE KEY UPDATE setting_key = setting_key;
