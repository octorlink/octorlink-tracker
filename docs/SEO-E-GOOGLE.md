# SEO, Search Console, GA4 e Tag Manager — OctorLink Tracker

Este guia cobre o que já está pronto no site e o que depende da conta Google da OctorLink.

## 1. O que o site já faz sozinho

| Item | Como funciona |
|---|---|
| `sitemap.xml` | Gerado a cada acesso com páginas, planos (`/planos/.../`), blog e artigos publicados e indexáveis. Páginas com `noindex` ou com canonical apontando para outro endereço ficam de fora. |
| `robots.txt` | Libera o site e bloqueia `/admin/`, `/whatsapp`, `/contato/` e `/instalar`. Aponta o sitemap. Se a chave "Permitir que o Google indexe o site" estiver desligada, bloqueia tudo. |
| Canonical | Automático em todas as páginas (pode ser trocado por página/artigo). |
| URLs | Sempre terminam com `/`. Sem a barra, redireciona com 301. |
| Meta title / description | Por página, plano e artigo. Vazios = valores automáticos. Sem meta keywords. |
| H1 | Um por página. Páginas: campo H1. Planos: "Rastreador para ...". Artigos: o título. |
| Index / follow | Por página e por artigo (`index`/`noindex`, `follow`/`nofollow`). |
| Open Graph e Twitter Card | Título, descrição e imagem por página/artigo; imagem padrão em SEO geral. |
| Breadcrumbs | Visíveis no rodapé e em `BreadcrumbList` (Schema.org). |
| 301 | Ao trocar a URL de página, plano ou artigo, o painel cria o 301 do endereço antigo (caixa marcada por padrão). Cadastro manual em Redirecionamentos 301. A antiga `/rastreador-veicular/eunapolis/` já redireciona para `/rastreador-veicular-em-eunapolis/`. |
| 404 | Página própria com `noindex`. |
| Imagens | Toda imagem enviada é convertida para WebP, com largura e altura no HTML, `loading="lazy"` (exceto a do topo) e texto alternativo (ALT) editável. |
| HTTPS | O site força HTTPS e envia HSTS (o certificado é da hospedagem). |
| Desempenho | Sem bibliotecas externas; fontes locais com `preload`; CSS/JS versionados com cache de 1 ano e compressão (`.htaccess`). |

### Dados estruturados (Schema.org, JSON-LD)

| Tipo | Onde | Observação |
|---|---|---|
| `Organization` | Todas as páginas | Usado enquanto **não** houver endereço cadastrado. |
| `LocalBusiness` | Todas as páginas | Passa a ser usado automaticamente quando você preenche o endereço em **Empresa e contato**. Só preencha se houver atendimento no local. |
| `WebSite`, `WebPage` | Todas | |
| `Service` + `Offer` | Páginas com planos | Ofertas só para planos com preço. |
| `Product` + `Offer` | Página de cada plano | Só quando o plano tem preço (o Google exige oferta). Planos "sob consulta" não publicam Product. |
| `FAQPage` | Páginas com perguntas | Vem do cadastro de Perguntas frequentes. |
| `BreadcrumbList` | Páginas internas, planos, blog | |
| `Blog`, `BlogPosting` | `/blog/` e artigos | Data de publicação e de alteração, autor e capa. |

Nada de avaliações, notas ou preços inventados é publicado nos dados estruturados.

### Palavras-chave trabalhadas

| Página | Palavra-chave principal |
|---|---|
| `/` | rastreador veicular em Eunápolis |
| `/rastreador-veicular/` | rastreador veicular / rastreador GPS |
| `/rastreador-veicular-em-eunapolis/` | rastreamento veicular em Eunápolis |
| `/rastreador-para-carro/` | rastreador para carro em Eunápolis |
| `/rastreador-para-moto/` | rastreador para moto em Eunápolis / rastreador para motocicleta |
| `/rastreamento-de-frotas/` | rastreamento de frotas / monitoramento veicular |
| `/como-funciona/` | como funciona o rastreador veicular / rastreamento de veículos |

A palavra-chave fica no campo "Palavra-chave principal" de cada página (uso editorial: não vai
para o HTML). A tela **SEO** do painel mostra título, descrição, H1, palavra-chave e indexação de
tudo em uma tabela.

### Novas cidades

A estrutura para cidades já existe: crie uma página com URL `rastreador-veicular-em-NOME-DA-CIDADE`
(ex.: `rastreador-veicular-em-porto-seguro`). Ela entra sozinha no rodapé "Rastreador veicular por
cidade" e no sitemap. **Só publique quando o atendimento na cidade estiver confirmado.**

## 2. Google Search Console (depende da conta Google)

1. Acesse https://search.google.com/search-console e clique em **Adicionar propriedade**.
2. Recomendado: **Domínio** `octorlinktracker.com` (verificação por registro TXT no DNS, feita no
   painel do registro do domínio). Alternativa: **Prefixo do URL** `https://octorlinktracker.com/`
   com verificação por **Tag HTML**: copie só o valor de `content="..."` e cole em
   **Painel > Mais opções > SEO geral > Código de verificação do Google Search Console**. Salve e
   clique em **Verificar**.
3. Em **Sitemaps**, envie `sitemap.xml`.
4. Em **Inspeção de URL**, peça a indexação da página inicial e das páginas principais.
5. Acompanhe **Páginas** (indexação) e **Experiência > Core Web Vitals** nas semanas seguintes.

## 3. Google Analytics 4 e eventos de conversão (depende da conta Google)

1. Em https://analytics.google.com crie a propriedade **OctorLink Tracker** e um fluxo de dados
   **Web** para `https://octorlinktracker.com`.
2. Copie o **ID de medição** (`G-XXXXXXXXXX`) e cole em **Painel > Configurações > Google
   Analytics 4**. Salve. (Se for usar o Tag Manager, use o passo 4 em vez deste.)
3. O site já envia estes eventos:

| Evento | Quando |
|---|---|
| `whatsapp_click` | Clique em qualquer botão de WhatsApp (parâmetros `click_location`, `plan_name`) |
| `plan_contract_click` | Clique no botão de contratação de um plano (`plan_name`, `link_type`) |
| `view_plans` | A seção de planos aparece na tela |
| `generate_lead` | Formulário "Quero ser contatado" enviado com sucesso |
| `phone_click` | Clique no telefone (link de ligação) |

4. No GA4, em **Administrador > Eventos**, aguarde os eventos aparecerem (até 24 h) e marque
   `whatsapp_click`, `plan_contract_click` e `generate_lead` como **eventos-chave** (conversões).
5. Opcional: em **Administrador > Definições personalizadas**, crie as dimensões de evento
   `click_location` e `plan_name` para ver os relatórios por botão e por plano.

## 4. Google Tag Manager (opcional)

1. Crie o contêiner Web em https://tagmanager.google.com e cole o ID (`GTM-XXXXXXX`) em
   **Painel > Configurações > Google Tag Manager**. Com o GTM preenchido, o GA4 direto é ignorado
   (para não contar duas vezes).
2. No GTM, crie a tag **Google tag** com o ID do GA4 (acionador: All Pages).
3. Os eventos do item 3 chegam ao `dataLayer` com os mesmos nomes. Para cada um, crie um acionador
   **Evento personalizado** (ex.: `whatsapp_click`) e uma tag **Evento do GA4** com o mesmo nome,
   passando as variáveis da camada de dados `click_location` e `plan_name`.
4. Publique o contêiner e confira em **Visualizar** (Tag Assistant).

## 5. Campanhas

Use links com `utm_source`, `utm_medium` e `utm_campaign`, por exemplo:
`https://octorlinktracker.com/rastreador-para-moto/?utm_source=instagram&utm_medium=social&utm_campaign=lancamento`.
A origem é guardada nos cliques de WhatsApp e nos contatos do formulário (relatórios do painel).

## 6. Google Meu Negócio (Perfil da Empresa)

Se houver endereço com atendimento ao público, crie o Perfil da Empresa no Google com o mesmo
nome, telefone e endereço cadastrados no painel (consistência ajuda no SEO local). Sem endereço
físico, o perfil pode ser criado como empresa de área de serviço (sem mostrar endereço).
