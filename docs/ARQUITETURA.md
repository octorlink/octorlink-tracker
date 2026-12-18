# Arquitetura — OctorLink Tracker

## Visão geral

- **PHP puro (7.4+)** com padrão controlador frontal, sem frameworks nem bibliotecas externas.
- **MySQL/MariaDB** com PDO e prepared statements.
- **Páginas geradas no servidor**: o HTML já chega pronto ao Google, com metadados de cada página.
- **Painel em `/admin`**, separado do site público, com sessão própria e proteção em todas as rotas.

## Pastas

```
app/
  bootstrap.php          inicialização, autoload, tratamento de erros
  helpers.php            funções de apoio (e(), setting(), t(), money(), wa_href()...)
  Core/                  DB, Auth, Csrf, Router, View, Upload, Sanitizer, Settings, Content
  Models/                Plan (regras de preço/promoção), Page
  Controllers/
    InstallController    instalador
    Site/SiteController  páginas, sitemap.xml, robots.txt, /whatsapp
    Admin/AdminController rotas do painel, login, dashboard, textos, imagens, relatórios
    Admin/Crud.php       motor genérico de cadastros
    Admin/resources.php  definição de cada cadastro (campos, listas, validações)
  Views/site/            layout, página e seções do site
  Views/admin/           telas do painel
public/                  index.php, .htaccess, assets/ (css, js, img), uploads/
database/                schema.sql, seed.php, seed_pages.php
storage/                 logs/, installed.lock
```

## Fluxo de uma página pública

1. `.htaccess` envia a URL para `public/index.php`.
2. Verifica instalação, força HTTPS e envia cabeçalhos de segurança.
3. `/admin...` vai para o painel; `/sitemap.xml`, `/robots.txt` e `/whatsapp` têm rotas próprias.
4. Demais URLs: confere a tabela `redirects` (301), normaliza a barra final e busca a página
   publicada em `pages` pelo `slug`.
5. Carrega banners, planos (filtrados por tipo de veículo), benefícios, perguntas, depoimentos,
   textos e configurações, monta SEO (title, description, canonical, robots, Open Graph) e
   Schema.org (LocalBusiness, WebSite, WebPage, Service/Offer, FAQPage, BreadcrumbList).

Não há cache de páginas: cada acesso lê o banco, por isso as alterações aparecem na hora. Com o
volume esperado, as consultas são leves (tabelas pequenas, com índices).

## Banco de dados (14 tabelas)

| Tabela | Conteúdo |
|---|---|
| users | administradores (senha com Argon2id/bcrypt, perfil admin/editor) |
| login_attempts | tentativas de login (IP guardado como HMAC, não em texto) |
| plans / plan_benefits | planos, preços, promoções, condições de fibra, comodato, etiqueta, destaque, ordem / benefícios |
| banners | banners com agendamento e página de exibição |
| pages | conteúdo, seções exibidas, menu e todos os campos de SEO |
| content_blocks | textos editáveis do site |
| features | benefícios do serviço |
| faqs | perguntas frequentes (gerais ou por página) |
| testimonials | depoimentos com registro de autorização |
| media | biblioteca de imagens com texto alternativo |
| settings | configurações (WhatsApp, contato, SEO geral, logotipos, analytics) |
| redirects | redirecionamentos 301/302 com contador de acessos |
| whatsapp_clicks | cliques nos botões de WhatsApp (sem dados pessoais) |
| audit_log | histórico de alterações do painel |

## Segurança

| Ameaça | Proteção |
|---|---|
| Senhas vazadas | `password_hash` (Argon2id ou bcrypt), regra mínima de 10 caracteres com letras e números |
| Força bruta | bloqueio de 15 min após 5 erros por e-mail ou 20 por IP |
| Sequestro de sessão | cookie HttpOnly, Secure (HTTPS) e SameSite=Lax, ID novo após login, expiração por inatividade |
| CSRF | token por sessão em todo formulário e requisição AJAX do painel |
| SQL injection | PDO com prepared statements; nomes de tabelas/colunas vêm só do código |
| XSS | saída sempre escapada (`e()`); HTML de páginas passa por lista de permissões; CSP rígida no painel |
| Clickjacking | `X-Frame-Options: DENY` e `frame-ancestors 'none'` no painel |
| Upload malicioso | conferência do conteúdo real, reprocessamento com GD, SVG com script recusado, PHP desativado em `/uploads` |
| Acesso indevido | todas as rotas `/admin` exigem sessão; ações administrativas validam o perfil no servidor |
| Exposição de arquivos | só `public/` é servida; `.htaccess` bloqueia `app/`, `config/`, `database/`, `storage/` |
| Instalação por terceiros | instalador exige a `app_key` e se desativa após o uso |

## Como estender

- **Nova cidade**: crie uma página em Páginas com URL `rastreador-veicular/nome-da-cidade`.
- **Novo cadastro no painel**: adicione a tabela em `schema.sql` e a definição em
  `app/Controllers/Admin/resources.php`; o motor `Crud.php` gera lista, formulário e ações.
- **Novo texto editável**: insira um registro em `content_blocks` e use `t('chave')` na view.
