# Manual do painel — OctorLink Tracker

Endereço: `https://octorlinktracker.com/admin`

Tudo o que você salvar no painel aparece no site **na hora**, sem precisar editar arquivos.

## Início

Resumo com planos publicados, cliques no WhatsApp (7 e 30 dias), gráfico diário, cliques por
plano e por página, atalhos e últimas alterações. Avisos em amarelo indicam algo que precisa de
atenção (por exemplo, WhatsApp sem número ou nenhum plano publicado).

## Planos

Lista com imagem, nome, tipo de veículo, mensalidade, preço para cliente fibra, etiqueta e status.

| Ação | Como fazer |
|---|---|
| Adicionar | **Adicionar plano** |
| Editar nome, descrição, preços, benefícios, imagem | Clique no nome do plano |
| Ativar / desativar | Botão **Ativar/Desativar** na lista (desativar esconde do site sem apagar) |
| Excluir | Ícone de lixeira (pede confirmação) |
| Ordenar | Arraste as linhas pela alça ⋮⋮. A ordem é salva na hora |
| Duplicar | Ícone de cópia. A cópia nasce como rascunho |
| Destaque | Campo **Plano em destaque** (borda e sombra no card) |
| Etiqueta | Clique em "Mais contratado", "Melhor custo-benefício" ou digite outra |

Campos de preço:

- **Preço mensal**: valor para quem não tem internet OctorLink.
- **Preço promocional** + **Promoção válida até**: mostra o preço antigo riscado. Na data final,
  o site volta ao preço normal sozinho. Deixe a data vazia para promoção sem prazo.
- **Valor de instalação**: instalação avulsa. Use `0` para "grátis"; vazio mostra "consulte".
- **Condições para clientes de fibra OctorLink**: mensalidade e instalação especiais e uma observação.
- **Tipo de veículo**: "Carro e moto" aparece em todas as páginas; "Moto" aparece só na página de
  motos e na página inicial, e assim por diante.
- **Mensagem do WhatsApp deste plano**: use `{plano}` e `{preco}`.

Status: **Publicado** (aparece no site), **Rascunho** (preparando) e **Inativo** (pausado).

O site já vem com 9 categorias publicadas: Moto, Carro (em destaque), Linha Pesada, Bicicleta
Elétrica, Moto Elétrica, Monitoramento de Pessoas, Infantil, Pets e Objetos. Só Carro e Moto têm
preço definido; as demais aparecem como "Sob consulta" até você preencher o preço mensal. Para
esconder uma categoria, mude o status para **Inativo**.

O quadro "plano com bloqueio" abaixo dos planos fica escondido até você preencher título e preço
em **Textos > Planos > Segundo quadro**.

## Banners

Conteúdo do topo da página inicial (ou de outra página, no campo **Exibir em**). O **Selo** é o
texto curto acima do título principal (o título grande é o H1 da página, editado em Páginas), e o
**Texto abaixo do título** aparece logo depois dele. Com mais de um banner ativo, eles alternam
sozinhos. Permite agendar com **Exibir a partir de / até**. A imagem é opcional e aparece ao lado
do texto; sem imagem, aparece a ilustração do celular. Sem link no botão, o botão abre o WhatsApp.
No texto, `{preco_fibra}` e `{menor_preco}` mostram o preço atual dos planos.

## Textos

Todos os títulos, descrições e chamadas das seções do site, agrupados por seção (barra de aviso,
topo, destaque cliente fibra, faixa de destaques, planos, como funciona, diferenciais, chamada,
cobertura, perguntas e contato). Cada grupo tem seu botão **Salvar**.
- Nos títulos, coloque um trecho entre `*asteriscos*` para pintá-lo com o degradê da marca.
  Ex.: `Planos para *Eunápolis*`.
- Valores automáticos: `{preco_fibra}`, `{menor_preco}`, `{instalacao}` e `{instalacao_fibra}`.
- Deixe a barra de aviso sem selo e sem texto para escondê-la.
- A captura de tela do aplicativo (grupo "Topo das páginas") substitui a ilustração do celular.

## Benefícios

Cards do quadro de destaque, ao lado da oferta para cliente fibra. Ative só o que o serviço
oferece de fato. Os cards da seção "Diferenciais" são editados em **Textos**.

## Imagens

Biblioteca de imagens. Envie várias de uma vez; elas são otimizadas (WebP, até 2000 px).
- **Texto alternativo**: descreva a imagem (ajuda no Google e na acessibilidade).
- **Substituir**: troca o arquivo e atualiza todos os lugares que usam a imagem.
- **Excluir**: bloqueado enquanto a imagem estiver em uso.

## Perguntas frequentes

Perguntas "Gerais" aparecem em todas as páginas. Escolhendo uma página, a pergunta aparece só nela
(e a página deixa de mostrar as gerais). As perguntas também geram o dado estruturado FAQPage
para o Google.

## Depoimentos

Só aparecem no site se estiverem **Publicados** e com **O cliente autorizou a publicação** marcado.
Sem depoimentos, a seção fica oculta.

## Páginas

Criar, editar, publicar e despublicar páginas.
- **URL amigável**: ex.: `rastreador-veicular/porto-seguro`. Ao mudar a URL de uma página publicada,
  o sistema cria um redirecionamento 301 automático do endereço antigo.
- **Seções exibidas**: escolha o modelo e quais blocos aparecem (planos, benefícios/diferenciais,
  como funciona, perguntas, cobertura, depoimentos) e quais planos mostrar.
- **Menu**: marque "Mostrar no menu" e defina o texto e a ordem.
- **Conteúdo**: use os botões H2, H3, lista, negrito e link. Scripts e códigos perigosos são
  removidos automaticamente ao salvar.

## SEO

- **SEO das páginas**: tabela com título, descrição, H1 e indexação de cada página, com alertas
  de tamanho. "Editar SEO" abre a página no bloco de SEO, com prévia de como aparece no Google.
- Campos por página: SEO Title, Meta Description, URL, canonical, H1, descrição, indexação,
  sitemap, tipo de Schema.org e Open Graph (título, descrição, imagem).
- **SEO geral**: sufixo dos títulos, imagem padrão de compartilhamento, verificação do Google e
  chave geral de indexação (desligue só em testes).
- **Redirecionamentos 301**: endereço antigo → novo endereço.
- `sitemap.xml` e `robots.txt` são gerados automaticamente.

## WhatsApp

Número (com DDD) e mensagens: geral, carros, motos, frotas e padrão dos planos. Os links de teste
abrem o WhatsApp com cada mensagem.

### Cliques no WhatsApp

Todo botão de WhatsApp passa por `/whatsapp`, que registra o clique (sem dados pessoais) e abre a
conversa. O relatório mostra cliques por página, botão, plano, veículo, dispositivo e origem
(campanha UTM ou site de origem), com filtro de datas e exportação CSV.

## Contato

Telefone, e-mail, endereço, horário, CNPJ e redes sociais (rodapé e dados para o Google).

## Configurações (administradores)

Nome do site, logotipos, favicon, exibição do preço para cliente fibra, Google Analytics/Tag Manager.

## Usuários (administradores)

- **Administrador**: acesso total.
- **Editor**: edita conteúdo, mas não acessa usuários, configurações nem histórico.
Ninguém consegue bloquear ou excluir o próprio usuário, e sempre fica pelo menos um administrador.

## Minha conta e segurança

- Troca de senha em **Minha conta** (clique no seu nome no topo).
- A sessão expira após 60 minutos sem uso.
- Após 5 senhas erradas, o login fica bloqueado por 15 minutos.
- **Histórico** registra quem alterou o quê e quando.
