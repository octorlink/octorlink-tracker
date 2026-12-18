# Relatório de testes — OctorLink Tracker v2.5 (corrigida)

Data: 18/12/2026. Ambiente de teste: PHP 8, MariaDB, servidor local, instalação nova.
Resultado do teste automático: **166 de 166 verificações passaram** (`tests/functional_test.py`).

## Condições comerciais aplicadas

| | Quem não é cliente fibra | Cliente fibra OctorLink ativa |
|---|---|---|
| Mensalidade (todos os 9 planos) | R$ 60,00 | R$ 50,00 |
| Instalação (todos os 9 planos) | R$ 100,00 | R$ 50,00 |

Valor inicial igual para todas as modalidades, a pedido da OctorLink, para ajuste posterior em
**Preços e Condições Comerciais**. Nada de preço fica no código: os valores estão no banco e só
mudam pelo painel (rascunho, prévia, publicação, histórico e restauração). Textos, banners,
perguntas, páginas e artigos recusam preço digitado à mão.

## O que foi corrigido

| Pedido | Situação |
|---|---|
| Preços antigos em `seed_plans.php` | Trocados por R$ 60,00 / R$ 50,00 e instalação R$ 100,00 / R$ 50,00 em todos os planos. |
| Migração para sites existentes | `008` aplica os valores; `009` cobre quem já tinha aplicado a primeira versão da 008. Cada valor só muda se ainda for o de fábrica. |
| Benefícios sem confirmação técnica | Bloqueio remoto, cercas eletrônicas, telemetria/câmeras e controle de combustível saíram dos cards e do "segundo quadro". |
| Textos que diziam "instalação grátis/gratuita" e "R$ 0" | Usam o valor publicado: hoje aparecem como "instalação de R$ 50,00" e "R$ 50,00 de instalação para cliente fibra". |
| Cards, banners, páginas, WhatsApp, Schema | Conferidos no teste: todos mostram os valores publicados. |

## Testes da migração (site já instalado na versão 2.4)

| Cenário | Resultado |
|---|---|
| Site sem alterações manuais | Os 9 planos ficam publicados com R$ 60,00 / R$ 50,00 e instalação R$ 100,00 / R$ 50,00. |
| Site com alterações manuais (carro R$ 55,00; pets R$ 30,00 e instalação R$ 20,00) | Carro mantém R$ 55,00; pets mantém R$ 30,00 e instalação R$ 20,00. Só os campos que ainda tinham o valor de fábrica foram atualizados. |
| Site que já tinha aplicado a primeira versão da 008 (modalidades desativadas) | A 009 reativa as 7 modalidades com R$ 60,00 / R$ 50,00 e troca a instalação de cliente fibra para R$ 50,00. |
| Site que já usava o módulo de preços | A atualização aparece no histórico como "Atualização do sistema", com a lista do que mudou. |

## Persistência e atualização automática

- Salvar rascunho grava no banco (`pricing_drafts`) e não muda o site; a prévia (só logado, noindex) mostra o rascunho.
- Publicar grava em `plans`/`settings`, atualiza na hora cards, página inicial, banners, páginas dos planos, WhatsApp e Schema, e cria uma linha em `pricing_history` com o nome do administrador.
- Restaurar carrega a versão escolhida como rascunho; ao publicar, os valores voltam (conferido direto no banco ao fim do teste).
- Plano despublicado, sob consulta ou sem preço mostra "Consulte condições" ou some da lista, conforme a regra; nunca aparece valor inventado.

## Saída completa do teste automático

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

== 1b. Condições comerciais de fábrica (instalação nova) ==
  OK   Carro e moto: R$ 60,00 sem fibra e R$ 50,00 com fibra
  OK   Instalação R$ 100,00 sem fibra e R$ 50,00 com fibra
  OK   Demais modalidades no site com R$ 60,00 (R$ 50,00 com fibra)
  OK   Página de cada modalidade publica Offer de R$ 60,00
  OK   Nenhum recurso sem confirmação técnica publicado
  OK   Nenhum preço antigo no site
  OK   Banner, barra de aviso e destaque usam os valores publicados
  OK   Mensagem padrão do WhatsApp do plano não traz preço fixo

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
  OK   Restaurar a versão inicial devolve todos os preços
  OK   Textos do site recusam preço digitado à mão
  OK   Perguntas frequentes recusam preço digitado à mão
  OK   Publicar exige token CSRF

== 19. Desempenho e cabeçalhos ==
  OK   CSS servido
  OK   Imagens com lazy loading e dimensões

Resultado: 166/166 verificações passaram.
```
