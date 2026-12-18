-- =====================================================================
-- OctorLink Tracker - Estrutura do banco de dados
-- Compatível com MySQL 5.7+ e MariaDB 10.3+
-- Charset utf8mb4 (acentos e emojis)
-- =====================================================================

SET NAMES utf8mb4;

-- Administradores do painel ------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  email         VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          VARCHAR(20)  NOT NULL DEFAULT 'editor', -- admin | editor
  active        TINYINT(1)   NOT NULL DEFAULT 1,
  last_login_at DATETIME     NULL,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tentativas de login (bloqueio contra força bruta) --------------------
CREATE TABLE IF NOT EXISTS login_attempts (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email        VARCHAR(190) NOT NULL,
  ip_hash      CHAR(64)     NOT NULL,
  success      TINYINT(1)   NOT NULL DEFAULT 0,
  attempted_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_email_time (email, attempted_at),
  INDEX idx_ip_time (ip_hash, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Biblioteca de imagens ------------------------------------------------
CREATE TABLE IF NOT EXISTS media (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  file        VARCHAR(255) NOT NULL,          -- caminho relativo em /uploads
  original    VARCHAR(255) NULL,              -- nome original do arquivo
  alt_text    VARCHAR(255) NOT NULL DEFAULT '',
  title       VARCHAR(190) NOT NULL DEFAULT '',
  mime        VARCHAR(60)  NOT NULL,
  width       INT UNSIGNED NULL,
  height      INT UNSIGNED NULL,
  size_bytes  INT UNSIGNED NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Páginas (conteúdo + SEO) --------------------------------------------
CREATE TABLE IF NOT EXISTS pages (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug              VARCHAR(190) NOT NULL UNIQUE,   -- '' = página inicial; ex.: rastreador-veicular-em-eunapolis
  title             VARCHAR(190) NOT NULL,          -- nome interno / menu / breadcrumb
  menu_label        VARCHAR(80)  NOT NULL DEFAULT '',
  show_in_menu      TINYINT(1)   NOT NULL DEFAULT 0,
  menu_order        INT          NOT NULL DEFAULT 0,
  h1                VARCHAR(190) NOT NULL DEFAULT '',
  intro             TEXT         NULL,              -- descrição/subtítulo da página
  body              MEDIUMTEXT   NULL,              -- conteúdo rico (HTML higienizado)
  template          VARCHAR(30)  NOT NULL DEFAULT 'landing', -- home | landing | simple
  plan_filter       VARCHAR(20)  NOT NULL DEFAULT 'todos',   -- ver Plan::VEHICLE_TYPES
  show_plans        TINYINT(1)   NOT NULL DEFAULT 1,
  show_features     TINYINT(1)   NOT NULL DEFAULT 1,
  show_app          TINYINT(1)   NOT NULL DEFAULT 0,
  show_how          TINYINT(1)   NOT NULL DEFAULT 1,
  show_faq          TINYINT(1)   NOT NULL DEFAULT 1,
  show_coverage     TINYINT(1)   NOT NULL DEFAULT 1,
  show_testimonials TINYINT(1)   NOT NULL DEFAULT 1,
  hero_image_id     INT UNSIGNED NULL,
  status            VARCHAR(20)  NOT NULL DEFAULT 'draft', -- published | draft
  -- SEO
  seo_title         VARCHAR(190) NOT NULL DEFAULT '',
  meta_description  VARCHAR(320) NOT NULL DEFAULT '',
  canonical_url     VARCHAR(255) NOT NULL DEFAULT '',     -- vazio = automático
  robots_index      TINYINT(1)   NOT NULL DEFAULT 1,      -- 1 = index
  robots_follow     TINYINT(1)   NOT NULL DEFAULT 1,      -- 1 = follow
  focus_keyword     VARCHAR(120) NOT NULL DEFAULT '',     -- palavra-chave principal (uso editorial)
  in_sitemap        TINYINT(1)   NOT NULL DEFAULT 1,
  og_title          VARCHAR(190) NOT NULL DEFAULT '',
  og_description    VARCHAR(320) NOT NULL DEFAULT '',
  og_image_id       INT UNSIGNED NULL,
  schema_type       VARCHAR(40)  NOT NULL DEFAULT 'WebPage',
  created_at        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        DATETIME     NULL,
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Planos ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS plans (
  id                     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name                   VARCHAR(120)  NOT NULL,
  slug                   VARCHAR(140)  NOT NULL UNIQUE,
  description            TEXT          NULL,
  category               VARCHAR(30)   NOT NULL DEFAULT 'veiculos', -- ver Plan::CATEGORIES
  vehicle_type           VARCHAR(20)   NOT NULL DEFAULT 'todos', -- ver Plan::VEHICLE_TYPES
  icon                   VARCHAR(16)   NOT NULL DEFAULT '',        -- emoji do card (vazio = automático)
  price_monthly          DECIMAL(10,2) NULL,                     -- cliente sem internet OctorLink (vazio = sob consulta)
  price_promo            DECIMAL(10,2) NULL,                     -- opcional
  promo_label            VARCHAR(80)   NOT NULL DEFAULT '',
  promo_until            DATE          NULL,                     -- vazio = sem prazo
  price_fiber_client     DECIMAL(10,2) NULL,                     -- cliente com fibra OctorLink ativa
  install_fee            DECIMAL(10,2) NULL,                     -- instalação avulsa
  install_fee_fiber      DECIMAL(10,2) NULL,                     -- instalação para cliente de fibra (0 = grátis)
  fiber_conditions       VARCHAR(255)  NOT NULL DEFAULT '',      -- texto livre das condições especiais
  comodato_text          VARCHAR(255)  NOT NULL DEFAULT '',
  pricing_published      TINYINT(1)    NOT NULL DEFAULT 1,         -- 0 = preços e condições do plano despublicados
  price_on_request       TINYINT(1)    NOT NULL DEFAULT 0,         -- 1 = valor sob consulta
  missing_price_mode     VARCHAR(12)   NOT NULL DEFAULT '',        -- '' = regra geral | consulte | ocultar
  special_discount_text  VARCHAR(255)  NOT NULL DEFAULT '',
  special_conditions     VARCHAR(500)  NOT NULL DEFAULT '',
  install_free           TINYINT(1)    NOT NULL DEFAULT 0,
  install_fee_promo      DECIMAL(10,2) NULL,
  install_promo_label    VARCHAR(80)   NOT NULL DEFAULT '',
  install_promo_until    DATE          NULL,
  extra_fees_text        VARCHAR(255)  NOT NULL DEFAULT '',
  install_exemption_text VARCHAR(255)  NOT NULL DEFAULT '',
  adhesion_fee           DECIMAL(10,2) NULL,                     -- taxa de adesão (vazio = não há)
  adhesion_fee_fiber     DECIMAL(10,2) NULL,
  image_id               INT UNSIGNED  NULL,
  badge                  VARCHAR(60)   NOT NULL DEFAULT '',      -- ex.: Mais contratado
  is_featured            TINYINT(1)    NOT NULL DEFAULT 0,
  whatsapp_message       VARCHAR(500)  NOT NULL DEFAULT '',
  button_text            VARCHAR(80)   NOT NULL DEFAULT '',        -- vazio = texto padrão
  contract_link          VARCHAR(255)  NOT NULL DEFAULT '',        -- vazio = WhatsApp
  seo_title              VARCHAR(190)  NOT NULL DEFAULT '',
  meta_description       VARCHAR(320)  NOT NULL DEFAULT '',
  status                 VARCHAR(20)   NOT NULL DEFAULT 'published', -- published | draft | inactive
  sort_order             INT           NOT NULL DEFAULT 0,
  created_at             DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at             DATETIME      NULL,
  INDEX idx_status_order (status, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS plan_benefits (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  plan_id    INT UNSIGNED NOT NULL,
  text       VARCHAR(255) NOT NULL,
  sort_order INT          NOT NULL DEFAULT 0,
  INDEX idx_plan (plan_id),
  CONSTRAINT fk_benefit_plan FOREIGN KEY (plan_id) REFERENCES plans(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Banners --------------------------------------------------------------
CREATE TABLE IF NOT EXISTS banners (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title           VARCHAR(190) NOT NULL,
  subtitle        VARCHAR(400) NOT NULL DEFAULT '',
  button_text     VARCHAR(80)  NOT NULL DEFAULT '',
  button_link     VARCHAR(255) NOT NULL DEFAULT '',   -- vazio = WhatsApp
  image_id        INT UNSIGNED NULL,
  image_mobile_id INT UNSIGNED NULL,
  page_id         INT UNSIGNED NULL,                  -- NULL = página inicial
  active          TINYINT(1)   NOT NULL DEFAULT 1,
  sort_order      INT          NOT NULL DEFAULT 0,
  starts_at       DATE         NULL,
  ends_at         DATE         NULL,
  created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Textos editáveis -----------------------------------------------------
CREATE TABLE IF NOT EXISTS content_blocks (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  block_key   VARCHAR(120) NOT NULL UNIQUE,   -- ex.: home.app_title
  group_name  VARCHAR(80)  NOT NULL,          -- agrupamento no painel
  label       VARCHAR(190) NOT NULL,
  type        VARCHAR(20)  NOT NULL DEFAULT 'text', -- text | textarea | image
  value       TEXT         NULL,
  sort_order  INT          NOT NULL DEFAULT 0,
  updated_at  DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Recursos / benefícios do serviço (seção "Benefícios") -----------------
CREATE TABLE IF NOT EXISTS features (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(120) NOT NULL,
  description VARCHAR(400) NOT NULL DEFAULT '',
  icon        VARCHAR(40)  NOT NULL DEFAULT 'check',
  active      TINYINT(1)   NOT NULL DEFAULT 1,
  sort_order  INT          NOT NULL DEFAULT 0,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Perguntas frequentes -------------------------------------------------
CREATE TABLE IF NOT EXISTS faqs (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question    VARCHAR(255) NOT NULL,
  answer      TEXT         NOT NULL,
  page_id     INT UNSIGNED NULL,   -- NULL = perguntas gerais (todas as páginas sem FAQ própria)
  active      TINYINT(1)   NOT NULL DEFAULT 1,
  sort_order  INT          NOT NULL DEFAULT 0,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Depoimentos ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS testimonials (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(120) NOT NULL,
  city        VARCHAR(120) NOT NULL DEFAULT '',
  text        TEXT         NOT NULL,
  rating      TINYINT      NOT NULL DEFAULT 5,
  photo_id    INT UNSIGNED NULL,
  authorized  TINYINT(1)   NOT NULL DEFAULT 0,  -- cliente autorizou a publicação
  active      TINYINT(1)   NOT NULL DEFAULT 0,
  sort_order  INT          NOT NULL DEFAULT 0,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Configurações gerais (chave/valor) -----------------------------------
CREATE TABLE IF NOT EXISTS settings (
  setting_key   VARCHAR(100) NOT NULL PRIMARY KEY,
  setting_value TEXT         NULL,
  updated_at    DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Redirecionamentos 301 ------------------------------------------------
CREATE TABLE IF NOT EXISTS redirects (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  from_path   VARCHAR(255) NOT NULL UNIQUE,  -- ex.: /rastreador-eunapolis/
  to_url      VARCHAR(255) NOT NULL,         -- ex.: /rastreador-veicular-em-eunapolis/
  status_code SMALLINT     NOT NULL DEFAULT 301,
  active      TINYINT(1)   NOT NULL DEFAULT 1,
  hits        INT UNSIGNED NOT NULL DEFAULT 0,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cliques no WhatsApp (análise de conversão, sem dados pessoais) --------
CREATE TABLE IF NOT EXISTS whatsapp_clicks (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  clicked_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  page_path    VARCHAR(255) NOT NULL DEFAULT '',
  location     VARCHAR(60)  NOT NULL DEFAULT '',   -- hero, plano, flutuante, rodape...
  plan_id      INT UNSIGNED NULL,
  vehicle_type VARCHAR(20)  NOT NULL DEFAULT '',
  device       VARCHAR(20)  NOT NULL DEFAULT '',   -- mobile | desktop
  utm_source   VARCHAR(100) NOT NULL DEFAULT '',
  utm_medium   VARCHAR(100) NOT NULL DEFAULT '',
  utm_campaign VARCHAR(100) NOT NULL DEFAULT '',
  referrer     VARCHAR(255) NOT NULL DEFAULT '',
  INDEX idx_time (clicked_at),
  INDEX idx_plan (plan_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Outros valores por plano, cadastrados em Preços e Condições Comerciais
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

-- Preços e condições comerciais: rascunho e histórico de versões publicadas --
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

-- Histórico de alterações do painel -------------------------------------
CREATE TABLE IF NOT EXISTS audit_log (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NULL,
  action     VARCHAR(40)  NOT NULL,
  entity     VARCHAR(40)  NOT NULL,
  entity_id  INT UNSIGNED NULL,
  summary    VARCHAR(255) NOT NULL DEFAULT '',
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_time (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Blog
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS posts (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title             VARCHAR(190) NOT NULL,
  slug              VARCHAR(190) NOT NULL UNIQUE,
  category          VARCHAR(80)  NOT NULL DEFAULT '',
  excerpt           TEXT         NULL,
  body              MEDIUMTEXT   NULL,
  cover_id          INT UNSIGNED NULL,
  author_name       VARCHAR(120) NOT NULL DEFAULT '',
  status            VARCHAR(20)  NOT NULL DEFAULT 'draft',  -- published | draft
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

-- ---------------------------------------------------------------------
-- Contatos enviados pelo formulário do site
-- ---------------------------------------------------------------------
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
  status        VARCHAR(20)  NOT NULL DEFAULT 'novo',   -- novo | atendido
  consent       TINYINT(1)   NOT NULL DEFAULT 0,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_lead_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Controle de atualizações do banco (ver database/migrations)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS migrations (
  name        VARCHAR(190) NOT NULL PRIMARY KEY,
  applied_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
