# Relatório de entrega — OctorLink Tracker v2.5 (ajuste final de preços)

Data: 18/12/2026. Ambiente de teste: PHP 8, MariaDB, servidor local, instalação nova.
Resultado do teste automático: **177/177 verificações aprovadas** (`tests/functional_test.py`).

## 1. Resumo

- **Nenhum valor comercial vem pré-definido.** A instalação nova cria os 9 planos sem preço, e
  o site mostra "Consulte condições" até o administrador cadastrar e publicar os valores.
- Todos os valores (mensalidade, instalação, adesão, promoções, descontos, condições para
  clientes com e sem fibra e outros valores) são cadastrados em **Painel > Preços e Condições
  Comerciais**, gravados no banco e lidos pelo site direto do banco.
- **Atualizações do sistema não mexem em preços.** As migrações 008, 009 e 010 só ajustam
  textos e estrutura. Isso foi testado com valores cadastrados no painel (veja o item 4).
- O design do site não mudou. Entraram só o quadro "Condições comerciais" abaixo dos planos (que
  aparece só com condições publicadas) e as linhas de adesão e de outros valores nos cards
  (que aparecem só quando há valor cadastrado).

## 2. Alterações no banco de dados

| Onde | O que mudou |
|---|---|
| `plans` (migração 007) | Novos campos: `pricing_published`, `price_on_request`, `missing_price_mode`, `special_discount_text`, `special_conditions`, `install_free`, `install_fee_promo`, `install_promo_label`, `install_promo_until`, `extra_fees_text`, `install_exemption_text`. |
| `plans` (migração 010) | Novos campos: `adhesion_fee`, `adhesion_fee_fiber` (taxa de adesão sem e com fibra). |
| `plan_price_items` (010, nova) | Outros valores por plano: nome, valor sem fibra, valor com fibra, ativo e ordem. |
| `pricing_drafts` (007, nova) | Rascunho de preços (antes de publicar). |
| `pricing_history` (007, nova) | Cada publicação: data, administrador, lista do que mudou e cópia completa dos valores (para restaurar). |
| `settings` (007 e 010) | Condições gerais `cc_*` (texto + publicar), regra de "sem preço" e o texto "Consulte condições". |
| Textos (007 e 008) | Frases com condição escrita à mão ("não paga instalação", "instalação gratuita", "R$ 0") passaram a usar valores automáticos. Benefícios sem confirmação técnica saíram dos cards. |

Nenhuma migração define, altera ou apaga preço.

## 3. Arquivos modificados (desde a versão 2.4)

| Tipo | Arquivo |
|---|---|
| alterado | `app/Controllers/Admin/AdminController.php` |
| alterado | `app/Controllers/Admin/Crud.php` |
| novo | `app/Controllers/Admin/PricingController.php` |
| alterado | `app/Controllers/Admin/resources.php` |
| alterado | `app/Controllers/Site/SiteController.php` |
| alterado | `app/Core/Settings.php` |
| alterado | `app/Models/Plan.php` |
| novo | `app/Models/Pricing.php` |
| alterado | `app/Views/admin/_field.php` |
| alterado | `app/Views/admin/layout.php` |
| novo | `app/Views/admin/pricing.php` |
| novo | `app/Views/admin/pricing_history.php` |
| alterado | `app/Views/icons.php` |
| alterado | `app/Views/site/blog.php` |
| alterado | `app/Views/site/layout.php` |
| alterado | `app/Views/site/post.php` |
| alterado | `app/Views/site/sections/body.php` |
| alterado | `app/Views/site/sections/faq.php` |
| alterado | `app/Views/site/sections/hero.php` |
| alterado | `app/Views/site/sections/intro.php` |
| alterado | `app/Views/site/sections/panel.php` |
| alterado | `app/Views/site/sections/plans.php` |
| alterado | `app/bootstrap.php` |
| alterado | `app/helpers.php` |
| novo | `database/migrations/007_precos_condicoes.sql` |
| novo | `database/migrations/008_planos_confirmados.sql` |
| novo | `database/migrations/009_reativar_modalidades.sql` |
| novo | `database/migrations/010_precos_painel.sql` |
| alterado | `database/schema.sql` |
| alterado | `database/seed.php` |
| alterado | `database/seed_pages.php` |
| alterado | `database/seed_plans.php` |
| alterado | `database/seed_posts.php` |
| alterado | `docs/ATUALIZACAO.md` |
| alterado | `docs/INSTALACAO.md` |
| alterado | `docs/MANUAL-PAINEL.md` |
| novo | `docs/RELATORIO-TESTES-v2.5.md` |
| alterado | `public/assets/css/admin.css` |
| alterado | `public/assets/css/site.css` |
| alterado | `public/assets/js/admin.js` |
| alterado | `tests/functional_test.py` |

## 4. Testes executados

### Testes obrigatórios

| # | Teste | Resultado |
|---|---|---|
| 1 | Cadastro de um preço pelo painel | OK: carro e moto cadastrados e publicados; cards, banner, destaque e Schema passam a mostrar os valores |
| 2 | Edição de um preço existente | OK: carro alterado para R$ 54,90 em rascunho (site não muda) e depois publicado |
| 3 | Publicação da alteração | OK: publicação grava no banco e no histórico com o nome do administrador |
| 4 | Atualização do preço no site público | OK: card, página do plano, Offer e WhatsApp atualizados na hora |
| 5 | Desativação de uma condição comercial | OK: condição geral, valor extra e preços do plano desativados somem do site |
| 6 | "Consulte condições" sem preço | OK: instalação nova mostra "Consulte condições" nos 9 planos, sem nenhum "R$" no site |
| 7 | Persistência após sair e entrar no painel | OK: logout, novo login, o painel e o site mostram o valor salvo (R$ 61,00) |
| 8 | Preservação dos preços após atualização do sistema | OK: veja abaixo |
| 9 | Links e mensagens do WhatsApp | OK: mensagem do plano com nome e valores publicados; plano sem preço envia "consulte condições" |

### Atualização do sistema (item 8)

| Cenário | Resultado |
|---|---|
| Site 2.5 com preços cadastrados no painel (carro R$ 75,00, instalação R$ 120,00, adesão R$ 15,00, valor extra, moto R$ 39,90, pets R$ 24,90). Todas as instruções das atualizações 007 a 010 foram reaplicadas no banco e o atualizador rodou de novo | Preços, adesão, valores extras e condições **idênticos** antes e depois (comparação direta no banco); o site continua com R$ 75,00 |
| Site 2.4 no ar atualizado para a 2.5 | Todos os valores que já estavam no banco ficaram **idênticos**. O site antigo continua com os valores da 2.4 até você alterá-los no painel |

### Outros testes cobertos

Segurança do painel (login, CSRF, sessão), planos, páginas, SEO, redirecionamentos, banners,
imagens, blog, formulário, backup e restauração, prévia de rascunho, histórico e restauração de
versões, promoções com data, instalação gratuita, regra "ocultar plano sem preço", recusa de
preço digitado em textos e perguntas.

## 5. O que ainda depende de configuração

- **Cadastrar os valores** de cada plano em Preços e Condições Comerciais e publicar. Até lá, o
  site mostra "Consulte condições", e as frases que dependem de preço (barra de aviso, preço no
  topo, quadro de cliente fibra) ficam ocultas.
- **Condições gerais**: fidelidade, prazo, multas, pagamento, elegibilidade, condições para quem
  não tem fibra e observações estão vazias e desligadas. Comodato vem publicado. "Descontos para
  clientes de fibra" vem publicado, mas só aparece quando houver preço de fibra cadastrado.
- **Mensagem do WhatsApp dos planos**: para incluir valores, use `{preco}`, `{preco_fibra}`,
  `{instalacao}`, `{instalacao_fibra}` e `{adesao}` em "WhatsApp e links".
- **Site já no ar com a 2.4**: depois de atualizar, os valores antigos continuam até serem
  alterados no painel.
- **Benefícios** (bloqueio remoto, cerca, telemetria etc.) seguem desativados até a confirmação
  técnica.

## 6. Saída completa do teste automático

```

== 1. Segurança do painel ==
  OK   Rota protegida redireciona para login
  OK   POST sem login é bloqueado
  OK   Senha errada não entra
  OK   Login correto entra no painel
  OK   Cookie de sessão é HttpOnly
  OK   POST com token CSRF inválido é rejeitado (403)
  OK   Painel envia CSP e X-Frame-Options
  OK   Painel não é indexado

== 1b. Instalação nova: nenhum valor comercial pré-definido ==
  OK   Todos os planos mostram "Consulte condições" (sem preço cadastrado)
  OK   Nenhum valor em R$ no site sem cadastro no painel
  OK   Sem preço, não há Offer no Schema
  OK   Frases que dependem de preço ficam ocultas (sem valor inventado)
  OK   Nenhum recurso sem confirmação técnica publicado
  OK   WhatsApp do plano abre com mensagem do plano

== 1c. Cadastro de preços pelo painel ==
  OK   Cadastrar preço e publicar
  OK   Preço cadastrado aparece no card
  OK   Plano sem preço continua com "Consulte condições"
  OK   Textos e banner passam a usar o valor publicado
  OK   Offer no Schema com o valor publicado

== 2. Cadastro de planos ==
  OK   Plano criado
  OK   Plano novo, ainda sem preço, mostra "Consulte condições" (nunca um valor inventado)
  OK   Plano novo aparece no site (página inicial)
  OK   Plano de moto aparece em /rastreador-para-moto/
  OK   Plano de moto NÃO aparece em /rastreador-para-carro/
  OK   Benefícios do plano aparecem
  OK   Validação: nome vazio é recusado
  OK   Validação: preço inválido é recusado em Preços e Condições

== 3. Edição de preços ==
  OK   Novo preço aparece no site
  OK   Nova etiqueta aparece no site
  OK   Promoção vencida não aparece
  OK   Promoção válida aparece com preço antigo riscado
  OK   Schema.org Offer usa o preço promocional

== 4. Ativação, desativação, ordem e duplicação ==
  OK   Plano desativado some do site
  OK   Plano reativado volta ao site
  OK   Nova ordem é aplicada no site
  OK   Duplicar cria cópia como rascunho (não aparece no site)

== 5. Exclusão de planos ==
  OK   Plano excluído some do site
  OK   Plano excluído some do painel

== 6. Páginas e SEO ==
  OK   Página SEO criada e publicada
  OK   SEO Title aplicado
  OK   Meta description aplicada
  OK   Canonical automático
  OK   H1 aplicado
  OK   Open Graph aplicado
  OK   Script e onerror removidos do conteúdo
  OK   Breadcrumb aponta para a página-mãe
  OK   Página entra no sitemap.xml
  OK   Indexação desligada gera noindex
  OK   Página sem indexação sai do sitemap
  OK   Mudar a URL cria redirecionamento 301 automático
  OK   URL reservada (admin) é recusada
  OK   Página despublicada retorna 404

== 7. Redirecionamentos 301 ==
  OK   Redirecionamento 301 funciona

== 8. Banners e imagens ==
  OK   Banner novo aparece no site com preço dinâmico
  OK   Imagem enviada foi convertida para WebP e exibida com alt
  OK   Arquivo da imagem é servido
  OK   Edição do banner aparece no site
  OK   Banner desativado some do site
  OK   Upload de arquivo PHP disfarçado de PNG é recusado
  OK   SVG com script é recusado

== 9. WhatsApp ==
  OK   Configuração do WhatsApp salva
  OK   Link geral usa novo número e mensagem
  OK   Mensagem específica para motos
  OK   Mensagem específica para carros
  OK   Mensagem específica do plano com nome e preço
  OK   Botão flutuante usa novo texto
  OK   Cliques registrados no relatório (robôs ignorados)
  OK   Exportação CSV dos cliques

== 10. Textos, FAQ e depoimentos ==
  OK   Texto editado aparece no site
  OK   Pergunta nova aparece no site e no Schema FAQPage
  OK   Pergunta excluída some do site
  OK   Sem depoimentos, a seção fica oculta
  OK   Depoimento sem autorização não pode ser publicado
  OK   Depoimento autorizado aparece, com HTML escapado

== 11. Permissões e sessão ==
  OK   Senha fraca é recusada
  OK   Editor acessa planos
  OK   Editor NÃO acessa usuários (403)
  OK   Editor NÃO acessa configurações (403)
  OK   Usuário bloqueado perde o acesso na hora
  OK   Logout encerra a sessão
  OK   Bloqueio após 5 tentativas erradas

== 12. SEO técnico ==
  OK   robots.txt bloqueia /admin/ e aponta sitemap
  OK   sitemap.xml lista as páginas obrigatórias
  OK   Política de privacidade fora do sitemap
  OK   Schema.org: Organization (sem endereço cadastrado), Service, FAQPage e Breadcrumb
  OK   Cada página tem SEO Title próprio
  OK   URL sem barra final redireciona (301)
  OK   Página inexistente retorna 404 com noindex

== 13. Página de cada plano ==
  OK   Plano ganha página própria em /planos/slug/
  OK   Página do plano: SEO Title e meta description do cadastro
  OK   Página do plano: H1 único e Schema Product com Offer
  OK   Botão do plano usa texto e link de contratação próprios
  OK   Card do plano na home leva para a página do plano
  OK   Página do plano entra no sitemap
  OK   Mudar a URL do plano cria 301
  OK   Plano sem preço mostra "Consulte condições" e não publica Product sem oferta
  OK   Sem link próprio, o botão do plano abre o WhatsApp
  OK   Plano desativado: página do plano retorna 404
  OK   Pré-visualização do plano inativo (logado) com noindex
  OK   Pré-visualização exige login

== 14. Blog ==
  OK   Artigos iniciais publicados aparecem no blog e no menu
  OK   Artigo inicial: H1, SEO Title, BlogPosting e links internos
  OK   Artigo criado como rascunho
  OK   Rascunho não aparece no site (404)
  OK   Pré-visualização do rascunho funciona
  OK   Artigo publicado aparece com H1, BlogPosting e breadcrumb
  OK   Conteúdo do artigo é higienizado
  OK   Artigo aparece na lista do blog e no menu
  OK   Blog e artigo entram no sitemap
  OK   Mudar a URL do artigo cria 301
  OK   SEO Title e nofollow do artigo aplicados
  OK   Artigo excluído some do site

== 15. Formulário de contato ==
  OK   Formulário fica fora do site por padrão
  OK   Formulário aparece nas páginas
  OK   Envio válido volta para a página com confirmação
  OK   Confirmação aparece na página
  OK   Sem autorização de contato é recusado
  OK   Contato salvo aparece no painel; spam e envio-relâmpago descartados
  OK   Exportação CSV dos contatos
  OK   Marcar contato como atendido
  OK   Limite de envios por hora (anti-spam)
  OK   Contatos excluídos

== 16. WhatsApp e links / empresa ==
  OK   Link inseguro no botão de orçamento é recusado
  OK   Botão "Orçamento" usa o link configurado
  OK   WhatsApp secundário aparece no rodapé
  OK   Link do WhatsApp secundário usa o segundo número
  OK   Telefone vira link de ligação (tel:)
  OK   Link extra do menu aparece (e link inseguro é ignorado)
  OK   Com endereço cadastrado, Schema vira LocalBusiness; formulário pode ser desligado

== 17. Backup, restauração e atualização ==
  OK   Banco sem atualização pendente
  OK   Backup .zip contém database.sql e imagens
  OK   Restauração com senha errada é recusada
  OK   Restauração com senha correta volta ao estado do backup
  OK   Backup de segurança automático salvo antes de restaurar
  OK   Backup exige login

== 18. Preços e Condições Comerciais ==
  OK   Seção "Preços e Condições Comerciais" no menu do painel
  OK   Editor lista os planos com seus valores
  OK   Formulário de Planos não tem mais campos de preço (fonte única)
  OK   Salvar rascunho não muda o site
  OK   Painel avisa que há rascunho não publicado
  OK   Prévia mostra o rascunho (logado, noindex)
  OK   Prévia exige login
  OK   Prévia da página do plano
  OK   Publicar atualiza o card do plano no site
  OK   Publicar atualiza os dados estruturados (Offer)
  OK   Mensagem do WhatsApp do plano usa o preço publicado
  OK   Histórico registra quem publicou e o que mudou
  OK   Histórico guarda a versão inicial
  OK   Restaurar carrega a versão anterior como rascunho (site ainda não muda)
  OK   Publicar a versão restaurada volta o valor anterior
  OK   Despublicar condições do plano: card mostra "Consulte condições"
  OK   Despublicado: página do plano sem Offer
  OK   Regra "ocultar": plano sem preço some das listas
  OK   Republicar volta o plano com o preço
  OK   "Sob consulta" mostra o texto configurado
  OK   Instalação promocional e desconto especial aparecem no card
  OK   Instalação gratuita para todos
  OK   Condição publicada sem texto é recusada
  OK   Condição publicada aparece no quadro de condições
  OK   Condição aparece na página do plano
  OK   Condição despublicada some do site
  OK   Comodato despublicado some do selo do topo sem deixar separador sobrando
  OK   Sem preços publicados, nenhuma frase mostra valor inventado
  OK   Restaurar a versão anterior devolve todos os preços
  OK   Cadastrar novo valor (adesão e valor extra) aparece no card
  OK   Valor extra aparece na página do plano
  OK   Desativar um valor extra tira do site (continua salvo no painel)
  OK   Apagar o nome remove o valor extra; adesão vazia some do site
  OK   WhatsApp do plano com preço publicado
  OK   WhatsApp de plano sem preço diz "consulte condições" (sem valor inventado)
  OK   Depois de sair e entrar, o painel mostra o valor salvo
  OK   Site continua com o valor salvo
  OK   Textos do site recusam preço digitado à mão
  OK   Perguntas frequentes recusam preço digitado à mão
  OK   Publicar exige token CSRF

== 19. Desempenho e cabeçalhos ==
  OK   CSS servido
  OK   Imagens com lazy loading e dimensões

Resultado: 177/177 verificações passaram.
```
