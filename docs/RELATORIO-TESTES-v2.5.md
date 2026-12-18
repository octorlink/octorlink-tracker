# Relatório de testes — OctorLink Tracker v2.5 (corrigida)

Data: 18/12/2026. Ambiente de teste: PHP 8, MariaDB, servidor local, instalação nova.
Resultado do teste automático: **165 de 165 verificações passaram** (`tests/functional_test.py`).

## O que foi corrigido nesta revisão

| Pedido | Situação |
|---|---|
| Carro e moto com R$ 60,00 (sem fibra) e R$ 50,00 (com fibra OctorLink ativa), instalação R$ 100,00 e grátis | Feito em `database/seed_plans.php` (instalação nova) e na migração `008_planos_confirmados.sql` (sites já instalados). |
| Preços e condições editáveis só pelo painel | Valores ficam no banco e só são alterados em **Preços e Condições Comerciais** (rascunho, prévia, publicação, histórico, restauração). O cadastro de Planos não tem mais campos de preço. Textos, banners, perguntas, páginas e artigos recusam preço digitado (ex.: "R$ 49,90"). |
| Linha pesada, bicicleta elétrica, pessoas, crianças, pets e objetos desativados | Entram **inativos e sem preço**. Moto elétrica também ficou desativada, porque só carro e moto têm condição confirmada. |
| Não publicar bloqueio remoto, cerca eletrônica, telemetria, câmeras, controle de combustível | Retirados dos benefícios dos planos e do texto do "segundo quadro". Os blocos de benefícios com esses recursos já vinham desativados. Cards: "Localização em tempo real", "Histórico de rotas e paradas" (carro) e "Acompanhamento pelo aplicativo". |
| Migração segura para instalações existentes | Cada valor só é trocado se ainda for o valor antigo de fábrica. Preço, status ou texto alterado à mão fica como está. A mudança é registrada no histórico de Preços e Condições como "Atualização do sistema". |
| Textos, banners, páginas, cards e WhatsApp usando os valores publicados | Conferido no teste (seção 1b e 18): cards, barra de aviso, banner, quadro de destaque, páginas dos planos, Schema Offer e mensagem do WhatsApp com `{preco}`. |

## Testes da migração (site já instalado na versão 2.4)

| Cenário | Resultado |
|---|---|
| Site sem alterações manuais | Carro e moto passam para R$ 60,00 / R$ 50,00, instalação R$ 100,00 / grátis; as outras 7 modalidades ficam inativas e sem preço; benefícios não confirmados saem dos cards; subtítulo dos planos atualizado. |
| Site com alterações manuais (carro R$ 55,00, pets R$ 30,00 e subtítulo editado) | Carro mantém R$ 55,00 (só o preço de fibra, que ainda era o de fábrica, virou R$ 50,00); pets continua publicado com R$ 30,00; subtítulo editado não é tocado; moto e demais seguem a regra de fábrica. |
| Site que já estava na 2.5 (com histórico de preços) | A migração 008 aparece no histórico como "Atualização do sistema", com a lista do que mudou (ex.: "Carro · Mensalidade (cliente sem fibra OctorLink): R$ 49,90 → R$ 60,00"). |

## Persistência e atualização automática

Verificado no teste e conferido direto no banco depois da execução:

- Salvar rascunho grava em `pricing_drafts` e não muda o site; a prévia (só logado, noindex) mostra o rascunho.
- Publicar grava em `plans`/`settings`, atualiza na hora cards, página inicial, banners, páginas dos planos, WhatsApp e Schema, e cria uma linha em `pricing_history` com o nome do administrador.
- Restaurar carrega a versão escolhida como rascunho; ao publicar, os valores voltam (no fim do teste o banco estava de novo com carro e moto em 60,00 / 50,00).
- Plano despublicado, sob consulta ou sem preço mostra "Consulte condições" ou some da lista, conforme a regra; nunca aparece valor inventado.
- Condição publicada sem texto é recusada; condição despublicada some do site.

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
  OK   Instalação R$ 100,00 sem fibra e grátis com fibra
  OK   Só carro e moto publicados; demais modalidades desativadas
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

Resultado: 165/165 verificações passaram.
```
