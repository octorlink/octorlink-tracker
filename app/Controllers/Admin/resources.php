<?php
/**
 * Definição das seções de cadastro do painel (CRUD).
 * Cada seção descreve a tabela, os campos do formulário e as colunas da lista.
 * O motor genérico (Crud.php) usa estas definições para listar, criar,
 * editar, excluir, ativar/desativar e ordenar.
 *
 * Tipos de campo: text, textarea, html, money, number, date, select, checkbox,
 * image, list, page, icon, url, email, password, seo_preview.
 */

use App\Models\Plan;
use App\Models\Page;

$icons = array_keys(require APP_PATH . '/Views/icons.php');
$iconOptions = array_combine($icons, $icons);

return [

    // -----------------------------------------------------------------
    'planos' => [
        'table' => 'plans', 'title' => 'Planos', 'singular' => 'plano', 'icon' => 'tag',
        'description' => 'Os planos publicados aparecem automaticamente no site, na ordem definida aqui.',
        'order' => 'sort_order', 'sortable' => true, 'duplicable' => true, 'preview' => true,
        'toggle' => ['field' => 'status', 'on' => 'published', 'off' => 'inactive', 'label_on' => 'Publicado', 'label_off' => 'Inativo'],
        'list' => [
            'image_id' => ['Imagem', 'image'],
            'name' => ['Nome', 'text'],
            'category' => ['Categoria', 'select'],
            'vehicle_type' => ['Tipo', 'select'],
            'price_monthly' => ['Mensalidade', 'money'],
            'price_fiber_client' => ['Cliente fibra', 'money'],
            'badge' => ['Etiqueta', 'text'],
            'status' => ['Status', 'status'],
        ],
        'groups' => [
            'Informações do plano' => ['name', 'slug', 'description', 'category', 'vehicle_type', 'icon', 'image_id'],
            'Preços' => ['price_monthly', 'price_promo', 'promo_label', 'promo_until', 'install_fee'],
            'Condições para clientes de fibra OctorLink' => ['price_fiber_client', 'install_fee_fiber', 'fiber_conditions'],
            'Benefícios e condições' => ['benefits', 'comodato_text'],
            'Destaque e exibição' => ['badge', 'is_featured', 'status', 'sort_order'],
            'Botão de contratação' => ['button_text', 'contract_link', 'whatsapp_message'],
            'SEO da página do plano' => ['seo_preview', 'seo_title', 'meta_description', 'create_redirect'],
        ],
        'fields' => [
            'name' => ['label' => 'Nome do plano', 'type' => 'text', 'required' => true, 'max' => 120],
            'slug' => ['label' => 'URL do plano (slug)', 'type' => 'slug', 'prefix' => 'planos/', 'max' => 140, 'help' => 'Endereço da página do plano: /planos/slug/. Vazio = gerado a partir do nome.'],
            'description' => ['label' => 'Descrição', 'type' => 'textarea', 'rows' => 3],
            'category' => ['label' => 'Categoria', 'type' => 'select', 'options' => Plan::CATEGORIES, 'default' => 'veiculos'],
            'vehicle_type' => ['label' => 'Tipo de veículo', 'type' => 'select', 'options' => Plan::VEHICLE_TYPES, 'default' => 'todos', 'help' => 'Define em quais páginas o plano aparece. "Carro e moto" aparece em todas.'],
            'icon' => ['label' => 'Ícone do card', 'type' => 'select', 'options' => Plan::ICON_CHOICES, 'default' => '', 'help' => 'Se enviar uma imagem, ela substitui o ícone.'],
            'image_id' => ['label' => 'Imagem', 'type' => 'image'],
            'price_monthly' => ['label' => 'Preço mensal (cliente sem internet OctorLink)', 'type' => 'money', 'help' => 'Deixe vazio para mostrar "Sob consulta" no site.'],
            'price_promo' => ['label' => 'Preço promocional (opcional)', 'type' => 'money', 'help' => 'Deixe vazio para não ter promoção.'],
            'promo_label' => ['label' => 'Texto da promoção', 'type' => 'text', 'max' => 80, 'placeholder' => 'Ex.: Oferta de lançamento'],
            'promo_until' => ['label' => 'Promoção válida até', 'type' => 'date', 'help' => 'Depois desta data o site volta ao preço normal sozinho.'],
            'install_fee' => ['label' => 'Valor de instalação (avulsa)', 'type' => 'money', 'help' => 'Use 0 para instalação grátis. Vazio mostra "consulte".'],
            'price_fiber_client' => ['label' => 'Mensalidade para cliente fibra OctorLink', 'type' => 'money', 'help' => 'Vazio = não mostra condição especial.'],
            'install_fee_fiber' => ['label' => 'Instalação para cliente fibra OctorLink', 'type' => 'money', 'help' => 'Use 0 para instalação grátis.'],
            'fiber_conditions' => ['label' => 'Observação da condição especial', 'type' => 'text', 'max' => 255],
            'benefits' => ['label' => 'Lista de benefícios', 'type' => 'list', 'virtual' => true, 'help' => 'Um benefício por linha. Arraste para reordenar.'],
            'comodato_text' => ['label' => 'Condição de comodato', 'type' => 'text', 'max' => 255, 'default' => 'Equipamento em comodato, conforme contrato.'],
            'badge' => ['label' => 'Etiqueta', 'type' => 'text', 'max' => 60, 'suggestions' => ['Mais contratado', 'Melhor custo-benefício', 'Novidade', 'Promoção'], 'help' => 'Aparece no topo do card. Deixe vazio para não exibir.'],
            'is_featured' => ['label' => 'Plano em destaque', 'type' => 'checkbox', 'help' => 'Card com borda e sombra de destaque.'],
            'status' => ['label' => 'Status de publicação', 'type' => 'select', 'options' => Plan::STATUSES, 'default' => 'published'],
            'sort_order' => ['label' => 'Ordem de exibição', 'type' => 'number', 'default' => 0, 'help' => 'Menor número aparece primeiro. Você também pode arrastar na lista.'],
            'button_text' => ['label' => 'Texto do botão', 'type' => 'text', 'max' => 80, 'placeholder' => 'Contratar pelo WhatsApp', 'help' => 'Vazio = texto padrão definido em Textos > Planos.'],
            'contract_link' => ['label' => 'Link de contratação', 'type' => 'url', 'help' => 'Vazio = abre o WhatsApp com a mensagem abaixo. Use um endereço começando com / ou https://'],
            'whatsapp_message' => ['label' => 'Mensagem do WhatsApp deste plano', 'type' => 'textarea', 'rows' => 2, 'help' => 'Vazio = usa a mensagem padrão de planos. Use {plano} e {preco} para inserir nome e preço.'],
            'seo_preview' => ['label' => 'Prévia no Google', 'type' => 'seo_preview', 'virtual' => true, 'prefix' => 'planos/'],
            'seo_title' => ['label' => 'SEO Title', 'type' => 'text', 'max' => 190, 'counter' => 60, 'help' => 'Vazio = "Nome do plano | OctorLink Tracker".'],
            'meta_description' => ['label' => 'Meta Description', 'type' => 'textarea', 'rows' => 2, 'max' => 320, 'counter' => 160, 'help' => 'Vazio = usa a descrição do plano.'],
            'create_redirect' => ['label' => 'Se a URL mudar, criar redirecionamento 301 do endereço antigo', 'type' => 'checkbox', 'virtual' => true, 'default' => 1],
        ],
    ],

    // -----------------------------------------------------------------
    'banners' => [
        'table' => 'banners', 'title' => 'Banners', 'singular' => 'banner', 'icon' => 'layers', 'preview' => true,
        'description' => 'Topo da página inicial (ou de uma página específica): o título aparece no selo acima do título principal, e o subtítulo logo abaixo dele. Com mais de um banner ativo, eles alternam automaticamente.',
        'order' => 'sort_order', 'sortable' => true,
        'toggle' => ['field' => 'active', 'on' => 1, 'off' => 0, 'label_on' => 'Ativo', 'label_off' => 'Inativo'],
        'list' => [
            'image_id' => ['Imagem', 'image'], 'title' => ['Título', 'text'], 'page_id' => ['Página', 'page'],
            'ends_at' => ['Até', 'date'], 'active' => ['Status', 'status'],
        ],
        'fields' => [
            'title' => ['label' => 'Selo (texto curto acima do título principal)', 'type' => 'text', 'required' => true, 'max' => 190, 'help' => 'Ex.: Rastreador veicular · Eunápolis - BA. O título principal é o H1 da página.'],
            'subtitle' => ['label' => 'Texto abaixo do título', 'type' => 'textarea', 'rows' => 3, 'max' => 400, 'help' => 'Use {preco_fibra} ou {menor_preco} para mostrar o preço atual dos planos.'],
            'button_text' => ['label' => 'Texto do botão', 'type' => 'text', 'max' => 80, 'default' => 'Quero contratar'],
            'button_link' => ['label' => 'Link do botão', 'type' => 'url', 'help' => 'Vazio = abre o WhatsApp. Ex.: /rastreador-para-moto/'],
            'image_id' => ['label' => 'Imagem ao lado do texto (computador)', 'type' => 'image', 'help' => 'Opcional. Sem imagem, aparece a ilustração do celular. Recomendado: 900 × 900 px.'],
            'image_mobile_id' => ['label' => 'Imagem ao lado do texto (celular)', 'type' => 'image', 'help' => 'Opcional. Recomendado: 800 × 800 px.'],
            'page_id' => ['label' => 'Exibir em', 'type' => 'page', 'empty' => 'Página inicial'],
            'starts_at' => ['label' => 'Exibir a partir de', 'type' => 'date'],
            'ends_at' => ['label' => 'Exibir até', 'type' => 'date'],
            'active' => ['label' => 'Ativo', 'type' => 'checkbox', 'default' => 1],
            'sort_order' => ['label' => 'Ordem', 'type' => 'number', 'default' => 0],
        ],
    ],

    // -----------------------------------------------------------------
    'beneficios' => [
        'table' => 'features', 'title' => 'Benefícios do serviço', 'singular' => 'benefício', 'icon' => 'check',
        'description' => 'Cards do quadro de destaque (ao lado da oferta para cliente fibra). Ative só os recursos que o serviço oferece de fato.',
        'order' => 'sort_order', 'sortable' => true,
        'toggle' => ['field' => 'active', 'on' => 1, 'off' => 0, 'label_on' => 'Ativo', 'label_off' => 'Inativo'],
        'list' => ['icon' => ['Ícone', 'icon'], 'title' => ['Título', 'text'], 'description' => ['Descrição', 'text'], 'active' => ['Status', 'status']],
        'fields' => [
            'title' => ['label' => 'Título', 'type' => 'text', 'required' => true, 'max' => 120],
            'description' => ['label' => 'Descrição', 'type' => 'textarea', 'rows' => 2, 'max' => 400],
            'icon' => ['label' => 'Ícone', 'type' => 'icon', 'options' => $iconOptions, 'default' => 'check'],
            'active' => ['label' => 'Ativo', 'type' => 'checkbox', 'default' => 1],
            'sort_order' => ['label' => 'Ordem', 'type' => 'number', 'default' => 0],
        ],
    ],

    // -----------------------------------------------------------------
    'perguntas' => [
        'table' => 'faqs', 'title' => 'Perguntas frequentes', 'singular' => 'pergunta', 'f' => true, 'icon' => 'help',
        'description' => 'Perguntas sem página definida aparecem em todas as páginas que não têm perguntas próprias.',
        'order' => 'sort_order', 'sortable' => true,
        'toggle' => ['field' => 'active', 'on' => 1, 'off' => 0, 'label_on' => 'Ativa', 'label_off' => 'Inativa'],
        'list' => ['question' => ['Pergunta', 'text'], 'page_id' => ['Página', 'page'], 'active' => ['Status', 'status']],
        'fields' => [
            'question' => ['label' => 'Pergunta', 'type' => 'text', 'required' => true, 'max' => 255],
            'answer' => ['label' => 'Resposta', 'type' => 'textarea', 'rows' => 5, 'required' => true],
            'page_id' => ['label' => 'Página', 'type' => 'page', 'empty' => 'Geral (todas as páginas)'],
            'active' => ['label' => 'Ativa', 'type' => 'checkbox', 'default' => 1],
            'sort_order' => ['label' => 'Ordem', 'type' => 'number', 'default' => 0],
        ],
    ],

    // -----------------------------------------------------------------
    'depoimentos' => [
        'table' => 'testimonials', 'title' => 'Depoimentos', 'singular' => 'depoimento', 'icon' => 'star',
        'description' => 'A seção de depoimentos só aparece no site quando houver pelo menos um depoimento ativo e autorizado pelo cliente.',
        'order' => 'sort_order', 'sortable' => true,
        'toggle' => ['field' => 'active', 'on' => 1, 'off' => 0, 'label_on' => 'Publicado', 'label_off' => 'Oculto'],
        'list' => ['photo_id' => ['Foto', 'image'], 'name' => ['Cliente', 'text'], 'rating' => ['Nota', 'text'], 'authorized' => ['Autorizado', 'bool'], 'active' => ['Status', 'status']],
        'fields' => [
            'name' => ['label' => 'Nome do cliente', 'type' => 'text', 'required' => true, 'max' => 120],
            'city' => ['label' => 'Cidade / bairro', 'type' => 'text', 'max' => 120],
            'text' => ['label' => 'Depoimento', 'type' => 'textarea', 'rows' => 4, 'required' => true],
            'rating' => ['label' => 'Nota', 'type' => 'select', 'options' => ['5' => '5 estrelas', '4' => '4 estrelas', '3' => '3 estrelas', '2' => '2 estrelas', '1' => '1 estrela'], 'default' => '5'],
            'photo_id' => ['label' => 'Foto (opcional)', 'type' => 'image'],
            'authorized' => ['label' => 'O cliente autorizou a publicação', 'type' => 'checkbox', 'help' => 'Obrigatório para o depoimento aparecer no site (LGPD).'],
            'active' => ['label' => 'Publicado', 'type' => 'checkbox', 'default' => 0],
            'sort_order' => ['label' => 'Ordem', 'type' => 'number', 'default' => 0],
        ],
    ],

    // -----------------------------------------------------------------
    'paginas' => [
        'table' => 'pages', 'title' => 'Páginas', 'singular' => 'página', 'f' => true, 'icon' => 'file', 'preview' => true,
        'description' => 'Crie, edite, publique e despublique páginas. O SEO de cada página também pode ser editado aqui ou na seção SEO.',
        'order' => 'menu_order', 'sortable' => false,
        'toggle' => ['field' => 'status', 'on' => 'published', 'off' => 'draft', 'label_on' => 'Publicada', 'label_off' => 'Rascunho'],
        'list' => ['title' => ['Página', 'text'], 'slug' => ['Endereço', 'slug'], 'show_in_menu' => ['No menu', 'bool'], 'robots_index' => ['Indexar', 'bool'], 'status' => ['Status', 'status']],
        'groups' => [
            'Conteúdo' => ['title', 'slug', 'h1', 'intro', 'body', 'hero_image_id'],
            'Seções exibidas' => ['template', 'plan_filter', 'show_plans', 'show_features', 'show_app', 'show_how', 'show_faq', 'show_coverage', 'show_testimonials'],
            'Menu e publicação' => ['status', 'show_in_menu', 'menu_label', 'menu_order'],
            'SEO' => ['seo_preview', 'focus_keyword', 'seo_title', 'meta_description', 'canonical_url', 'robots_index', 'robots_follow', 'in_sitemap', 'schema_type', 'create_redirect'],
            'Compartilhamento (Open Graph)' => ['og_title', 'og_description', 'og_image_id'],
        ],
        'fields' => [
            'title' => ['label' => 'Nome da página', 'type' => 'text', 'required' => true, 'max' => 190, 'help' => 'Usado no menu, no caminho de navegação e como título padrão.'],
            'slug' => ['label' => 'URL amigável', 'type' => 'slug', 'help' => 'Ex.: rastreador-veicular-em-porto-seguro. Deixe vazio só na página inicial.'],
            'h1' => ['label' => 'Título principal (H1)', 'type' => 'text', 'max' => 190],
            'intro' => ['label' => 'Descrição da página (abaixo do H1)', 'type' => 'textarea', 'rows' => 2],
            'body' => ['label' => 'Conteúdo', 'type' => 'html', 'help' => 'Use os botões para títulos (H2/H3), listas, negrito e links.'],
            'hero_image_id' => ['label' => 'Imagem do topo (ao lado do título)', 'type' => 'image', 'help' => 'Opcional. Sem imagem, aparece a ilustração do celular. Escreva o texto alternativo (ALT) ao enviar.'],
            'template' => ['label' => 'Modelo', 'type' => 'select', 'options' => Page::TEMPLATES, 'default' => 'landing'],
            'plan_filter' => ['label' => 'Planos exibidos', 'type' => 'select', 'options' => ['todos' => 'Todos os planos', 'carro' => 'Planos para carro', 'moto' => 'Planos para moto', 'frota' => 'Planos para frota', 'linha-pesada' => 'Planos para linha pesada', 'bike-eletrica' => 'Planos para bicicleta elétrica', 'moto-eletrica' => 'Planos para moto elétrica', 'pessoas' => 'Monitoramento de pessoas', 'infantil' => 'Monitoramento infantil', 'pets' => 'Monitoramento de pets', 'objetos' => 'Monitoramento de objetos'], 'default' => 'todos'],
            'show_plans' => ['label' => 'Mostrar planos', 'type' => 'checkbox', 'default' => 1],
            'show_features' => ['label' => 'Mostrar benefícios', 'type' => 'checkbox', 'default' => 1],
            'show_app' => ['label' => 'Mostrar demonstração do aplicativo', 'type' => 'checkbox', 'default' => 0],
            'show_how' => ['label' => 'Mostrar "como funciona"', 'type' => 'checkbox', 'default' => 1],
            'show_faq' => ['label' => 'Mostrar perguntas frequentes', 'type' => 'checkbox', 'default' => 1],
            'show_coverage' => ['label' => 'Mostrar cobertura', 'type' => 'checkbox', 'default' => 1],
            'show_testimonials' => ['label' => 'Mostrar depoimentos (se houver)', 'type' => 'checkbox', 'default' => 1],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['published' => 'Publicada', 'draft' => 'Rascunho (não aparece no site)'], 'default' => 'draft'],
            'show_in_menu' => ['label' => 'Mostrar no menu', 'type' => 'checkbox', 'default' => 0],
            'menu_label' => ['label' => 'Texto no menu', 'type' => 'text', 'max' => 80],
            'menu_order' => ['label' => 'Ordem no menu', 'type' => 'number', 'default' => 0],
            'seo_preview' => ['label' => 'Prévia no Google', 'type' => 'seo_preview', 'virtual' => true],
            'focus_keyword' => ['label' => 'Palavra-chave principal (organização editorial)', 'type' => 'text', 'max' => 120, 'help' => 'Não aparece no site. Serve para você conferir se título, H1 e descrição falam do mesmo assunto.'],
            'seo_title' => ['label' => 'SEO Title', 'type' => 'text', 'max' => 190, 'counter' => 60, 'help' => 'Ideal: até 60 caracteres. Vazio = nome da página + sufixo.'],
            'meta_description' => ['label' => 'Meta Description', 'type' => 'textarea', 'rows' => 3, 'max' => 320, 'counter' => 160, 'help' => 'Ideal: entre 120 e 160 caracteres.'],
            'canonical_url' => ['label' => 'URL canonical', 'type' => 'url', 'help' => 'Deixe vazio para usar o próprio endereço da página (recomendado).'],
            'robots_index' => ['label' => 'Permitir indexação no Google (index)', 'type' => 'checkbox', 'default' => 1],
            'robots_follow' => ['label' => 'Permitir que o Google siga os links da página (follow)', 'type' => 'checkbox', 'default' => 1],
            'create_redirect' => ['label' => 'Se a URL mudar, criar redirecionamento 301 do endereço antigo', 'type' => 'checkbox', 'virtual' => true, 'default' => 1],
            'in_sitemap' => ['label' => 'Incluir no sitemap.xml', 'type' => 'checkbox', 'default' => 1],
            'schema_type' => ['label' => 'Tipo de dado estruturado (Schema.org)', 'type' => 'select', 'options' => Page::SCHEMA_TYPES, 'default' => 'WebPage'],
            'og_title' => ['label' => 'Título ao compartilhar', 'type' => 'text', 'max' => 190, 'help' => 'Vazio = usa o SEO Title.'],
            'og_description' => ['label' => 'Descrição ao compartilhar', 'type' => 'textarea', 'rows' => 2, 'max' => 320],
            'og_image_id' => ['label' => 'Imagem ao compartilhar (1200 × 630 px)', 'type' => 'image'],
        ],
    ],

    // -----------------------------------------------------------------
    'blog' => [
        'table' => 'posts', 'title' => 'Blog', 'singular' => 'artigo', 'icon' => 'file',
        'description' => 'Artigos publicados aparecem em /blog/ e entram no sitemap automaticamente. Cada artigo tem SEO próprio.',
        'order' => 'published_at', 'order_dir' => 'DESC', 'sortable' => false, 'duplicable' => false, 'preview' => true,
        'toggle' => ['field' => 'status', 'on' => 'published', 'off' => 'draft', 'label_on' => 'Publicado', 'label_off' => 'Rascunho'],
        'list' => ['cover_id' => ['Capa', 'image'], 'title' => ['Artigo', 'text'], 'category' => ['Categoria', 'text'], 'published_at' => ['Publicação', 'datetime'], 'status' => ['Status', 'status']],
        'groups' => [
            'Conteúdo' => ['title', 'slug', 'category', 'excerpt', 'body', 'cover_id', 'author_name'],
            'Publicação' => ['status', 'published_at'],
            'SEO' => ['seo_preview', 'focus_keyword', 'seo_title', 'meta_description', 'canonical_url', 'robots_index', 'robots_follow', 'create_redirect'],
            'Compartilhamento (Open Graph)' => ['og_title', 'og_description', 'og_image_id'],
        ],
        'fields' => [
            'title' => ['label' => 'Título do artigo (H1)', 'type' => 'text', 'required' => true, 'max' => 190],
            'slug' => ['label' => 'URL amigável', 'type' => 'slug', 'prefix' => 'blog/', 'max' => 190, 'help' => 'Endereço: /blog/slug/. Vazio = gerado a partir do título.'],
            'category' => ['label' => 'Categoria', 'type' => 'text', 'max' => 80, 'suggestions' => ['Rastreamento veicular', 'Segurança de veículos', 'Rastreamento de motos', 'Rastreamento de carros', 'Monitoramento de frotas', 'Tecnologia GPS']],
            'excerpt' => ['label' => 'Resumo (aparece na lista do blog)', 'type' => 'textarea', 'rows' => 3, 'max' => 400],
            'body' => ['label' => 'Conteúdo', 'type' => 'html', 'help' => 'Use H2 e H3 para os subtítulos. O título do artigo já é o H1.'],
            'cover_id' => ['label' => 'Imagem de capa', 'type' => 'image', 'help' => 'Recomendado: 1200 × 630 px. Escreva o texto alternativo (ALT).'],
            'author_name' => ['label' => 'Autor', 'type' => 'text', 'max' => 120, 'default' => 'Equipe OctorLink'],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['published' => 'Publicado', 'draft' => 'Rascunho (não aparece no site)'], 'default' => 'draft'],
            'published_at' => ['label' => 'Data de publicação', 'type' => 'date', 'help' => 'Vazio = data de hoje ao publicar.'],
            'seo_preview' => ['label' => 'Prévia no Google', 'type' => 'seo_preview', 'virtual' => true, 'prefix' => 'blog/'],
            'focus_keyword' => ['label' => 'Palavra-chave principal (organização editorial)', 'type' => 'text', 'max' => 120],
            'seo_title' => ['label' => 'SEO Title', 'type' => 'text', 'max' => 190, 'counter' => 60, 'help' => 'Vazio = título do artigo + sufixo.'],
            'meta_description' => ['label' => 'Meta Description', 'type' => 'textarea', 'rows' => 3, 'max' => 320, 'counter' => 160, 'help' => 'Vazio = usa o resumo.'],
            'canonical_url' => ['label' => 'URL canonical', 'type' => 'url', 'help' => 'Deixe vazio para usar o próprio endereço do artigo (recomendado).'],
            'robots_index' => ['label' => 'Permitir indexação no Google (index)', 'type' => 'checkbox', 'default' => 1],
            'robots_follow' => ['label' => 'Permitir que o Google siga os links (follow)', 'type' => 'checkbox', 'default' => 1],
            'create_redirect' => ['label' => 'Se a URL mudar, criar redirecionamento 301 do endereço antigo', 'type' => 'checkbox', 'virtual' => true, 'default' => 1],
            'og_title' => ['label' => 'Título ao compartilhar', 'type' => 'text', 'max' => 190],
            'og_description' => ['label' => 'Descrição ao compartilhar', 'type' => 'textarea', 'rows' => 2, 'max' => 320],
            'og_image_id' => ['label' => 'Imagem ao compartilhar (vazio = capa)', 'type' => 'image'],
        ],
    ],

    // -----------------------------------------------------------------
    'redirecionamentos' => [
        'table' => 'redirects', 'title' => 'Redirecionamentos 301', 'singular' => 'redirecionamento', 'icon' => 'redirect',
        'description' => 'Use quando mudar o endereço de uma página, para não perder visitas nem posição no Google.',
        'order' => 'from_path', 'sortable' => false,
        'toggle' => ['field' => 'active', 'on' => 1, 'off' => 0, 'label_on' => 'Ativo', 'label_off' => 'Inativo'],
        'list' => ['from_path' => ['De', 'text'], 'to_url' => ['Para', 'text'], 'status_code' => ['Tipo', 'text'], 'hits' => ['Acessos', 'text'], 'active' => ['Status', 'status']],
        'fields' => [
            'from_path' => ['label' => 'Endereço antigo', 'type' => 'text', 'required' => true, 'max' => 255, 'placeholder' => '/endereco-antigo/'],
            'to_url' => ['label' => 'Novo endereço', 'type' => 'text', 'required' => true, 'max' => 255, 'placeholder' => '/rastreador-veicular-em-eunapolis/'],
            'status_code' => ['label' => 'Tipo', 'type' => 'select', 'options' => ['301' => '301 - Permanente (recomendado)', '302' => '302 - Temporário'], 'default' => '301'],
            'active' => ['label' => 'Ativo', 'type' => 'checkbox', 'default' => 1],
        ],
    ],

    // -----------------------------------------------------------------
    'usuarios' => [
        'table' => 'users', 'title' => 'Usuários do painel', 'singular' => 'usuário', 'icon' => 'users', 'admin_only' => true,
        'description' => 'Administradores podem tudo. Editores alteram conteúdo, mas não usuários nem configurações gerais.',
        'order' => 'name', 'sortable' => false,
        'toggle' => ['field' => 'active', 'on' => 1, 'off' => 0, 'label_on' => 'Ativo', 'label_off' => 'Bloqueado'],
        'list' => ['name' => ['Nome', 'text'], 'email' => ['E-mail', 'text'], 'role' => ['Perfil', 'select'], 'last_login_at' => ['Último acesso', 'datetime'], 'active' => ['Status', 'status']],
        'fields' => [
            'name' => ['label' => 'Nome', 'type' => 'text', 'required' => true, 'max' => 120],
            'email' => ['label' => 'E-mail (login)', 'type' => 'email', 'required' => true, 'max' => 190],
            'role' => ['label' => 'Perfil', 'type' => 'select', 'options' => ['admin' => 'Administrador', 'editor' => 'Editor'], 'default' => 'editor'],
            'password' => ['label' => 'Senha', 'type' => 'password', 'virtual' => true, 'help' => 'Mínimo de 10 caracteres, com letras e números. Na edição, deixe vazio para manter a senha atual.'],
            'active' => ['label' => 'Ativo', 'type' => 'checkbox', 'default' => 1],
        ],
    ],
];
