# OctorLink Tracker — site + painel administrativo

Site oficial do **OctorLink Tracker** (rastreamento veicular da OctorLink, Eunápolis/BA) com painel
administrativo completo. Todo o conteúdo comercial (planos, preços, banners, textos, perguntas,
depoimentos, páginas, SEO, WhatsApp e contato) fica no banco de dados e é editado pelo painel,
sem mexer em código.

- Domínio: `https://octorlinktracker.com`
- Painel: `https://octorlinktracker.com/admin`
- Tecnologia: PHP 7.4+ (recomendado 8.1+) e MySQL 5.7+/MariaDB 10.3+, sem dependências externas.

## Documentação

| Documento | Conteúdo |
|---|---|
| [docs/INSTALACAO.md](docs/INSTALACAO.md) | Requisitos, publicação na hospedagem, banco, DNS, HTTPS, Search Console |
| [docs/MANUAL-PAINEL.md](docs/MANUAL-PAINEL.md) | Como usar cada seção do painel (planos, banners, SEO, WhatsApp...) |
| [docs/ARQUITETURA.md](docs/ARQUITETURA.md) | Estrutura de pastas, banco de dados, fluxo das requisições e segurança |
| [docs/SEO-E-GOOGLE.md](docs/SEO-E-GOOGLE.md) | SEO técnico, Schema.org, Search Console, GA4, eventos de conversão e Tag Manager |
| [docs/ATUALIZACAO.md](docs/ATUALIZACAO.md) | Atualizar para uma nova versão (migrações), backup e restauração |

## Estrutura resumida

```
app/            código do sistema (núcleo, controladores, modelos, telas)
config/         config.sample.php (copie para config.php)
database/       schema.sql (tabelas) e seed.php (conteúdo inicial)
public/         única pasta pública: index.php, assets/, uploads/
storage/        logs e trava de instalação (precisa de escrita)
bin/install.php instalação pela linha de comando (opcional)
tests/          teste funcional automático (75 verificações)
docs/           documentação
```

## Instalação rápida

1. Envie todos os arquivos para a pasta do domínio na hospedagem.
2. Crie um banco MySQL e copie `config/config.sample.php` para `config/config.php` com os dados do banco.
3. Acesse `https://octorlinktracker.com/instalar`, informe a chave de instalação (`app_key`) e crie o administrador.
4. Entre em `/admin` e revise WhatsApp, contato, planos e textos.

Detalhes em [docs/INSTALACAO.md](docs/INSTALACAO.md).

## Teste funcional

Para rodar localmente com o servidor embutido do PHP:

```bash
php -S 127.0.0.1:8080 -t public bin/dev-router.php
```

A pasta `tests/` fica só no repositório: não vai no pacote .zip da hospedagem.

```bash
pip install requests
python3 tests/functional_test.py https://SEU-AMBIENTE-DE-TESTES admin@email SenhaDoAdmin
```

O teste cria, altera e exclui registros. Use um ambiente de testes, nunca o banco de produção.
