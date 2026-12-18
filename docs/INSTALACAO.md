# Instalação e publicação — OctorLink Tracker

## 1. Requisitos da hospedagem

| Item | Mínimo | Observação |
|---|---|---|
| PHP | 7.4 | Recomendado **8.1 ou superior**. O octorlink.com hoje responde com PHP 7.4.33, que funciona, mas não recebe correções de segurança desde nov/2022. Na maioria dos painéis (cPanel/hPanel) a versão pode ser trocada por domínio. |
| Banco | MySQL 5.7+ ou MariaDB 10.3+ | Charset `utf8mb4` |
| Extensões PHP | `pdo_mysql`, `mbstring`, `gd` (com WebP), `fileinfo`, `dom`, `intl` (opcional) | Normalmente já vêm ativas |
| Servidor | Apache ou LiteSpeed com `.htaccess` e `mod_rewrite` | Para Nginx, ver item 8 |
| HTTPS | Certificado SSL ativo (Let's Encrypt/AutoSSL) | Obrigatório para o login do painel |
| Upload | `upload_max_filesize` ≥ 5M | Ajustável no painel da hospedagem |

Para conferir a versão e as extensões, crie temporariamente um arquivo `info.php` com
`<?php phpinfo();` na hospedagem, acesse, confira e **apague o arquivo em seguida**.

## 2. Apontar o domínio

1. No registro do domínio `octorlinktracker.com`, aponte o DNS para a hospedagem (mesmos
   nameservers do octorlink.com ou registro A para o IP do servidor).
2. No painel da hospedagem, adicione `octorlinktracker.com` como domínio adicional (addon).
3. Ative o SSL gratuito para `octorlinktracker.com` e `www.octorlinktracker.com`.

## 3. Enviar os arquivos

Há duas formas. A **opção A é a mais segura**.

**Opção A — raiz do domínio apontando para `/public` (recomendado)**
1. Envie a pasta do projeto inteira para, por exemplo, `/home/USUARIO/octorlinktracker/`.
2. No painel da hospedagem, defina a "raiz do documento" (document root) do domínio como
   `/home/USUARIO/octorlinktracker/public`.

**Opção B — tudo dentro da pasta do domínio**
1. Envie todo o conteúdo do projeto para a pasta do domínio (ex.: `public_html/octorlinktracker.com/`).
2. O arquivo `.htaccess` da raiz já redireciona tudo para `/public` e bloqueia o acesso às pastas
   `app/`, `config/`, `database/`, `storage/`, `docs/`, `bin/` e `tests/`.
3. Depois de instalar, teste: `https://octorlinktracker.com/config/config.php` deve retornar **403**.

Permissões: pastas `755`, arquivos `644`. As pastas `storage/` e `public/uploads/` precisam
permitir escrita pelo PHP (`755` normalmente basta; use `775` se der erro).

A pasta `tests/` pode ser apagada no servidor de produção.

## 4. Banco de dados

1. No painel da hospedagem, crie um banco MySQL, um usuário e dê todas as permissões do banco a ele.
2. Copie `config/config.sample.php` para `config/config.php` e preencha:

```php
'base_url' => 'https://octorlinktracker.com',
'db' => [
    'host' => 'localhost',
    'port' => 3306,
    'name' => 'usuario_tracker',
    'user' => 'usuario_tracker',
    'password' => 'SENHA-DO-BANCO',
],
'env' => 'production',
'app_key' => 'UMA-SEQUENCIA-ALEATORIA-LONGA',   // ex.: 64 letras e números
'force_https' => true,
```

`app_key` é também a **chave de instalação**: só quem sabe esse valor consegue criar o primeiro
administrador. Troque o valor padrão.

## 5. Instalar

Acesse `https://octorlinktracker.com/instalar`:
1. Informe a chave de instalação (o `app_key`).
2. Informe nome, e-mail e senha do administrador (mínimo 10 caracteres, com letras e números).
3. Clique em **Instalar**.

O instalador cria as 14 tabelas, carrega o conteúdo inicial (planos, páginas, textos, FAQ,
configurações) e grava `storage/installed.lock`. Com esse arquivo presente, o instalador fica
desativado. **Não apague o `installed.lock`.**

Alternativa por SSH: `php bin/install.php "Seu Nome" email@octorlink.com "SenhaForte123"`.

## 6. Primeiros ajustes no painel

Entre em `https://octorlinktracker.com/admin` e revise:

1. **WhatsApp**: número comercial do Tracker e mensagens. Vieram pré-preenchidos com o WhatsApp
   do site institucional (73 98226-4379). Troque se o Tracker tiver número próprio.
2. **Contato**: endereço, CEP e horário de atendimento (ficaram vazios porque não foram informados).
3. **Preços e Condições Comerciais**: confira os valores iniciais de carro e moto (R$ 60,00 sem
   fibra com instalação de R$ 100,00; R$ 50,00 com fibra OctorLink ativa e instalação grátis;
   comodato). Linha pesada, bicicleta e moto elétricas, pessoas, infantil, pets e objetos vêm
   **desativados e sem preço** até a confirmação comercial: preencha os valores, publique e depois
   ative o plano em **Planos**.
4. **Benefícios**: os recursos do site institucional (tempo real, bloqueio remoto, cerca virtual,
   botão de pânico, central 24h etc.) vêm **desativados**, e os cards dos planos não citam
   bloqueio remoto, cerca eletrônica, telemetria, câmeras nem controle de combustível. Ative ou
   inclua somente depois da confirmação técnica.
5. **Textos > Aplicativo**: envie capturas de tela do aplicativo de rastreamento.
6. **Cobertura**: cidades/bairros atendidos.
7. **Depoimentos**: cadastre apenas com autorização do cliente.

## 7. Google Search Console e Analytics

Guia completo, com os eventos de conversão e o Tag Manager: `docs/SEO-E-GOOGLE.md`.

1. Em https://search.google.com/search-console adicione a propriedade `https://octorlinktracker.com`.
2. Escolha verificação por "Tag HTML", copie só o valor do `content="..."` e cole em
   **Painel > SEO geral > Código de verificação**. Salve e clique em Verificar no Google.
3. Envie o sitemap: `https://octorlinktracker.com/sitemap.xml`.
4. Para medir visitas, informe o ID do GA4 (`G-...`) ou do Tag Manager (`GTM-...`) em
   **Painel > Configurações**.
5. Para campanhas, use links com `utm_source`, `utm_medium` e `utm_campaign`
   (ex.: `https://octorlinktracker.com/rastreador-para-moto/?utm_source=instagram&utm_campaign=lancamento`).
   O relatório **Cliques no WhatsApp** mostra a origem de cada contato.

## 8. Nginx (somente se a hospedagem não usar Apache/LiteSpeed)

```nginx
root /caminho/octorlinktracker/public;
index index.php;
location / { try_files $uri /index.php?$query_string; }
location ~ ^/uploads/.*\.(php|phtml|phar)$ { deny all; }
location ~ \.php$ { include fastcgi_params; fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name; fastcgi_pass unix:/run/php/php8.2-fpm.sock; }
```

## 9. Backup

- **Pelo painel**: Mais opções > **Backup e atualização** > Baixar backup agora (`.zip` com banco e
  imagens). Também é possível restaurar por lá (ver `docs/ATUALIZACAO.md`).
- **Na hospedagem**: mantenha o backup automático diário, se disponível.
- Guarde também uma cópia de `config/config.php` (fica fora do repositório).

## 10. Solução de problemas

| Sintoma | Causa provável | Solução |
|---|---|---|
| Página em branco ou "Ops! Algo deu errado" | Erro de PHP | Veja `storage/logs/php-error.log`. Temporariamente use `'env' => 'development'` para ver o erro. |
| "Não foi possível conectar ao banco" | Dados do banco errados | Confira `config/config.php` (em muitas hospedagens o nome do banco tem prefixo do usuário). |
| Páginas internas dão 404 do servidor | `mod_rewrite` desligado ou `.htaccess` não enviado | Envie os arquivos ocultos `.htaccess` (ative "mostrar arquivos ocultos" no FTP). |
| Erro ao enviar imagem | Permissão ou limite de upload | Dê permissão de escrita em `public/uploads/` e aumente `upload_max_filesize`. |
| "Sessão expirada" ao salvar | Página aberta por muito tempo | Recarregue a página e salve novamente. |
| Login bloqueado | 5 senhas erradas em 15 minutos | Aguarde 15 minutos. |
