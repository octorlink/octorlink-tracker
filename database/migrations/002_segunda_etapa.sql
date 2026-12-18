-- Atualização da versão 1.x para a 2.0 (SEO, blog, formulário e planos ampliados).
-- Aplicada automaticamente pelo painel (Configurações > Backup e atualização) ou por: php bin/migrate.php

ALTER TABLE pages ADD COLUMN robots_follow TINYINT(1) NOT NULL DEFAULT 1 AFTER robots_index;
ALTER TABLE pages ADD COLUMN focus_keyword VARCHAR(120) NOT NULL DEFAULT '' AFTER robots_follow;

ALTER TABLE plans MODIFY price_monthly DECIMAL(10,2) NULL;
ALTER TABLE plans ADD COLUMN category VARCHAR(30) NOT NULL DEFAULT 'veiculos' AFTER description;
ALTER TABLE plans ADD COLUMN icon VARCHAR(16) NOT NULL DEFAULT '' AFTER vehicle_type;
ALTER TABLE plans ADD COLUMN button_text VARCHAR(80) NOT NULL DEFAULT '' AFTER whatsapp_message;
ALTER TABLE plans ADD COLUMN contract_link VARCHAR(255) NOT NULL DEFAULT '' AFTER button_text;
ALTER TABLE plans ADD COLUMN seo_title VARCHAR(190) NOT NULL DEFAULT '' AFTER contract_link;
ALTER TABLE plans ADD COLUMN meta_description VARCHAR(320) NOT NULL DEFAULT '' AFTER seo_title;

CREATE TABLE IF NOT EXISTS posts (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title             VARCHAR(190) NOT NULL,
  slug              VARCHAR(190) NOT NULL UNIQUE,
  category          VARCHAR(80)  NOT NULL DEFAULT '',
  excerpt           TEXT         NULL,
  body              MEDIUMTEXT   NULL,
  cover_id          INT UNSIGNED NULL,
  author_name       VARCHAR(120) NOT NULL DEFAULT '',
  status            VARCHAR(20)  NOT NULL DEFAULT 'draft',
  published_at      DATETIME     NULL,
  seo_title         VARCHAR(190) NOT NULL DEFAULT '',
  meta_description  VARCHAR(320) NOT NULL DEFAULT '',
  focus_keyword     VARCHAR(120) NOT NULL DEFAULT '',
  canonical_url     VARCHAR(255) NOT NULL DEFAULT '',
  robots_index      TINYINT(1)   NOT NULL DEFAULT 1,
  robots_follow     TINYINT(1)   NOT NULL DEFAULT 1,
  og_title          VARCHAR(190) NOT NULL DEFAULT '',
  og_description    VARCHAR(320) NOT NULL DEFAULT '',
  og_image_id       INT UNSIGNED NULL,
  created_at        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        DATETIME     NULL,
  INDEX idx_post_status (status, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS leads (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  phone         VARCHAR(40)  NOT NULL,
  email         VARCHAR(190) NOT NULL DEFAULT '',
  interest      VARCHAR(60)  NOT NULL DEFAULT '',
  message       TEXT         NULL,
  page_path     VARCHAR(255) NOT NULL DEFAULT '',
  utm_source    VARCHAR(100) NOT NULL DEFAULT '',
  utm_medium    VARCHAR(100) NOT NULL DEFAULT '',
  utm_campaign  VARCHAR(100) NOT NULL DEFAULT '',
  ip_hash       CHAR(64)     NOT NULL DEFAULT '',
  status        VARCHAR(20)  NOT NULL DEFAULT 'novo',
  consent       TINYINT(1)   NOT NULL DEFAULT 0,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_lead_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Página de Eunápolis na nova URL, com 301 do endereço antigo
UPDATE pages SET slug = 'rastreador-veicular-em-eunapolis' WHERE slug = 'rastreador-veicular/eunapolis';
INSERT INTO redirects (from_path, to_url, status_code, active) SELECT '/rastreador-veicular/eunapolis/', '/rastreador-veicular-em-eunapolis/', 301, 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM redirects WHERE from_path = '/rastreador-veicular/eunapolis/');
