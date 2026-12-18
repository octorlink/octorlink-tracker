-- Versão 2.5: módulo "Preços e Condições Comerciais".
-- Novos campos comerciais dos planos (todos editáveis em Preços e Condições Comerciais).
ALTER TABLE plans ADD COLUMN pricing_published TINYINT(1) NOT NULL DEFAULT 1 AFTER comodato_text;
ALTER TABLE plans ADD COLUMN price_on_request TINYINT(1) NOT NULL DEFAULT 0 AFTER pricing_published;
ALTER TABLE plans ADD COLUMN missing_price_mode VARCHAR(12) NOT NULL DEFAULT '' AFTER price_on_request;
ALTER TABLE plans ADD COLUMN special_discount_text VARCHAR(255) NOT NULL DEFAULT '' AFTER missing_price_mode;
ALTER TABLE plans ADD COLUMN special_conditions VARCHAR(500) NOT NULL DEFAULT '' AFTER special_discount_text;
ALTER TABLE plans ADD COLUMN install_free TINYINT(1) NOT NULL DEFAULT 0 AFTER special_conditions;
ALTER TABLE plans ADD COLUMN install_fee_promo DECIMAL(10,2) NULL AFTER install_free;
ALTER TABLE plans ADD COLUMN install_promo_label VARCHAR(80) NOT NULL DEFAULT '' AFTER install_fee_promo;
ALTER TABLE plans ADD COLUMN install_promo_until DATE NULL AFTER install_promo_label;
ALTER TABLE plans ADD COLUMN extra_fees_text VARCHAR(255) NOT NULL DEFAULT '' AFTER install_promo_until;
ALTER TABLE plans ADD COLUMN install_exemption_text VARCHAR(255) NOT NULL DEFAULT '' AFTER extra_fees_text;

-- Rascunho (antes de publicar) e histórico de versões publicadas
CREATE TABLE IF NOT EXISTS pricing_drafts (
  id          INT UNSIGNED PRIMARY KEY,
  data        LONGTEXT     NOT NULL,
  user_id     INT UNSIGNED NULL,
  updated_at  DATETIME     NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pricing_history (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  action      VARCHAR(20)  NOT NULL,
  user_id     INT UNSIGNED NULL,
  user_name   VARCHAR(120) NOT NULL DEFAULT '',
  summary     TEXT         NULL,
  snapshot    LONGTEXT     NOT NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Condições comerciais gerais. Só as que já eram informadas no site começam publicadas;
-- as demais ficam vazias e despublicadas até a administração preencher e aprovar.
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('cc_missing_mode', 'consulte', NOW()) ON DUPLICATE KEY UPDATE setting_key = setting_key;
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('cc_missing_text', 'Consulte condições', NOW()) ON DUPLICATE KEY UPDATE setting_key = setting_key;
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('cc_section_title', 'Condições comerciais', NOW()) ON DUPLICATE KEY UPDATE setting_key = setting_key;
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('cc_comodato', 'Equipamento em comodato, conforme contrato.', NOW()) ON DUPLICATE KEY UPDATE setting_key = setting_key;
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('cc_comodato_on', '1', NOW()) ON DUPLICATE KEY UPDATE setting_key = setting_key;
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('cc_comodato_curto', 'Equipamento em comodato', NOW()) ON DUPLICATE KEY UPDATE setting_key = setting_key;
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('cc_desconto_fibra', 'Cliente com internet fibra OctorLink ativa tem mensalidade a partir de {preco_fibra} e instalação {instalacao_fibra}.', NOW()) ON DUPLICATE KEY UPDATE setting_key = setting_key;
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('cc_desconto_fibra_on', '1', NOW()) ON DUPLICATE KEY UPDATE setting_key = setting_key;

-- Textos que repetiam condições fixas passam a usar os valores cadastrados no painel
UPDATE content_blocks SET value = REPLACE(value, 'e não paga a instalação', ', com instalação {instalacao_fibra}');
UPDATE content_blocks SET value = REPLACE(value, ' e não paga instalação', ', com instalação {instalacao_fibra}');
UPDATE content_blocks SET value = REPLACE(value, 'instalação grátis', 'instalação {instalacao_fibra}');
UPDATE content_blocks SET value = REPLACE(value, 'instalação gratuita', 'instalação {instalacao_fibra}');
UPDATE content_blocks SET value = '{instalacao_fibra_valor}' WHERE block_key = 'panel.callout_big' AND value = 'R$ 0';
UPDATE content_blocks SET value = 'Instalação pela equipe OctorLink · {comodato_curto} · Atendimento local' WHERE block_key = 'hero.trust' AND value = 'Instalação pela equipe OctorLink · Equipamento em comodato · Atendimento local';
UPDATE content_blocks SET value = 'Condições confirmadas no momento da contratação.' WHERE block_key = 'plans.footnote' AND value = 'Carro, moto e linha pesada: equipamento em comodato, conforme contrato. Instalação das demais categorias informada no atendimento. Condições confirmadas no momento da contratação.';
DELETE FROM content_blocks WHERE block_key = 'plans.no_price';
UPDATE banners SET subtitle = REPLACE(subtitle, ' e não paga instalação', ', com instalação {instalacao_fibra}');
UPDATE faqs SET answer = REPLACE(answer, 'instalação gratuita', 'instalação {instalacao_fibra}');
UPDATE features SET description = REPLACE(description, 'paga menos e não paga instalação', 'paga a partir de {preco_fibra}/mês, com instalação {instalacao_fibra}');
UPDATE pages SET body = REPLACE(body, 'e não paga instalação', 'com instalação {instalacao_fibra}');
UPDATE pages SET body = REPLACE(body, 'instalação gratuita', 'instalação {instalacao_fibra}');
UPDATE pages SET meta_description = REPLACE(meta_description, 'paga menos e não paga instalação', 'paga menos na mensalidade');
UPDATE posts SET body = REPLACE(body, 'instalação gratuita', 'instalação {instalacao_fibra}');
UPDATE posts SET excerpt = REPLACE(excerpt, 'instalação gratuita', 'instalação {instalacao_fibra}');
UPDATE posts SET body = REPLACE(body, '<strong>Instalação gratuita</strong>', '<strong>Instalação {instalacao_fibra}</strong>');
UPDATE posts SET meta_description = REPLACE(meta_description, 'mensalidade menor e instalação gratuita', 'condições especiais');
UPDATE posts SET excerpt = REPLACE(excerpt, 'paga menos no rastreador e não paga a instalação', 'tem condições especiais no rastreador');
UPDATE pages SET body = REPLACE(body, 'tem mensalidade menor e não paga a instalação', 'tem mensalidade menor e instalação {instalacao_fibra}');
UPDATE pages SET body = REPLACE(body, 'Você paga apenas a mensalidade do plano e, se não for cliente da internet OctorLink, a taxa de instalação.', 'Você paga a mensalidade do plano e, se não for cliente da internet OctorLink, a taxa de instalação, conforme as condições comerciais.');
UPDATE pages SET body = REPLACE(body, 'Clientes com fibra OctorLink ativa não pagam instalação.', 'Clientes com fibra OctorLink ativa têm instalação {instalacao_fibra}.');
UPDATE content_blocks SET label = 'Segundo quadro: valor automático (ex.: {menor_preco} ou {preco_fibra}). Preço digitado não é aceito' WHERE block_key = 'plans.callout2_price';
UPDATE content_blocks SET label = 'Destaque grande do quadro (use {instalacao_fibra_valor} ou outro valor automático)' WHERE block_key = 'panel.callout_big';
