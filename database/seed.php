<?php
/**
 * Conteúdo inicial do OctorLink Tracker.
 *
 * Executado uma única vez pelo instalador. Depois disso, tudo é editado
 * pelo painel administrativo. Nenhum destes valores é lido do código
 * pelo site: o site sempre lê o banco de dados.
 *
 * Fontes dos dados iniciais:
 * - Condições comerciais: definidas pela OctorLink em 18/12/2026.
 * - Contato (WhatsApp, telefone, e-mail, CNPJ, Instagram): site institucional octorlink.com.
 * - Recursos do rastreador marcados como "inativos": textos já publicados no site
 *   institucional; ficam desativados até a OctorLink confirmar cada um.
 */

use App\Core\DB;
use App\Core\Settings;

return function () {

    // -----------------------------------------------------------------
    // Configurações gerais
    // -----------------------------------------------------------------
    $settings = [
        'site_name'               => 'OctorLink Tracker',
        'site_tagline'            => 'Rastreamento veicular em Eunápolis',
        'title_suffix'            => ' | OctorLink Tracker',
        'logo_id'                 => '',
        'logo_light_id'           => '',
        'favicon_id'              => '',
        'og_default_image_id'     => '',
        'whatsapp_number'         => '5573982264379',
        'whatsapp_msg_default'    => 'Olá! Vim pelo site do OctorLink Tracker e quero saber mais sobre o rastreador veicular.',
        'whatsapp_msg_carro'      => 'Olá! Quero contratar o rastreador OctorLink Tracker para o meu carro.',
        'whatsapp_msg_moto'       => 'Olá! Quero contratar o rastreador OctorLink Tracker para a minha moto.',
        'whatsapp_msg_frota'      => 'Olá! Quero uma proposta do OctorLink Tracker para a minha frota.',
        'whatsapp_msg_plan'       => 'Olá! Tenho interesse no plano {plano} do OctorLink Tracker.',
        'whatsapp_float_label'    => 'Fale no WhatsApp',
        'lead_form_enabled'       => '1',
        'contact_phone'           => '(73) 98226-4379',
        'contact_email'           => 'contato@octorlink.com',
        'contact_address'         => '',
        'contact_city'            => 'Eunápolis',
        'contact_state'           => 'BA',
        'contact_zip'             => '',
        'business_hours'          => '',
        'company_name'            => 'OctorLink',
        'company_cnpj'            => '64.076.694/0001-23',
        'instagram_url'           => 'https://www.instagram.com/octorlink/',
        'facebook_url'            => '',
        'octorlink_site_url'      => 'https://octorlink.com',
        'ga_measurement_id'       => '',
        'gtm_id'                  => '',
        'google_site_verification'=> '',
        'robots_allow_indexing'   => '1',
        'plans_show_fiber_price'  => '1',
    ];
    foreach ($settings as $k => $v) {
        Settings::set($k, $v);
    }

    // -----------------------------------------------------------------
    // Textos editáveis
    // -----------------------------------------------------------------
    $blocks = [
        // grupo, chave, rótulo, tipo, valor
        ['Barra de aviso (topo)', 'announce.badge', 'Selo da barra (deixe vazio para esconder a barra)', 'text', 'Cliente fibra'],
        ['Barra de aviso (topo)', 'announce.text', 'Texto da barra', 'text', 'Quem tem internet OctorLink paga {preco_fibra}/mês e não paga instalação'],
        ['Barra de aviso (topo)', 'announce.link', 'Texto do link da barra', 'text', 'Ver planos'],

        ['Cabeçalho e rodapé', 'header.cta', 'Botão do cabeçalho', 'text', 'Orçamento'],
        ['Cabeçalho e rodapé', 'header.tagline', 'Frase ao lado do logotipo', 'text', ''],
        ['Cabeçalho e rodapé', 'footer.about', 'Texto sobre a empresa no rodapé', 'textarea', 'O OctorLink Tracker é o serviço de rastreamento veicular da OctorLink, provedor de internet fibra óptica de Eunápolis (BA).'],
        ['Cabeçalho e rodapé', 'footer.copyright', 'Frase do rodapé', 'text', 'Rastreamento veicular com atendimento de quem é da cidade.'],

        ['Topo das páginas', 'hero.eyebrow', 'Selo acima do título (páginas internas)', 'text', 'OctorLink Tracker · Eunápolis - BA'],
        ['Topo das páginas', 'hero.price', 'Frase de preço no topo (vazio para esconder)', 'text', 'A partir de {menor_preco}/mês.'],
        ['Topo das páginas', 'hero.secondary', 'Texto do segundo botão', 'text', 'Como funciona'],
        ['Topo das páginas', 'hero.trust', 'Linha de confiança abaixo dos botões', 'text', 'Instalação pela equipe OctorLink · Equipamento em comodato · Atendimento local'],
        ['Topo das páginas', 'app.image', 'Imagem do aplicativo no topo (captura de tela; vazio mostra a ilustração)', 'image', ''],
        ['Topo das páginas', 'app.mock_label', 'Texto da ilustração do celular', 'text', 'OctorLink Tracker'],

        ['Página inicial: apresentação', 'home.intro_title', 'Início do texto em negrito', 'text', 'Rastreador veicular em Eunápolis (BA).'],
        ['Página inicial: apresentação', 'home.intro_text', 'Texto da apresentação', 'textarea', "O OctorLink Tracker é um rastreador veicular instalado no seu carro ou moto por técnicos da OctorLink. Com ele, você acompanha a localização do veículo pelo aplicativo, no celular.\n\nA contratação é feita pelo WhatsApp, a instalação é agendada com a nossa equipe e o equipamento fica em comodato, conforme o contrato."],

        ['Destaque cliente fibra', 'panel.kicker', 'Selo', 'text', 'Exclusivo'],
        ['Destaque cliente fibra', 'panel.title', 'Título (use *asteriscos* para destacar)', 'text', 'Cliente OctorLink Fibra paga *menos no rastreador*'],
        ['Destaque cliente fibra', 'panel.text', 'Texto', 'textarea', 'Quem tem a internet fibra da OctorLink ativa paga {preco_fibra}/mês no OctorLink Tracker e não paga a instalação.'],
        ['Destaque cliente fibra', 'panel.callout_big', 'Destaque grande do quadro', 'text', 'R$ 0'],
        ['Destaque cliente fibra', 'panel.callout', 'Texto do quadro', 'textarea', 'de instalação para cliente fibra. Sem internet OctorLink, a instalação custa {instalacao}.'],
        ['Destaque cliente fibra', 'panel.button', 'Texto do botão', 'text', 'Fazer minha cotação'],
        ['Destaque cliente fibra', 'panel.note', 'Observação abaixo dos botões', 'text', 'Valores e condições confirmados no momento da contratação.'],

        ['Faixa de destaques', 'strip.items', 'Destaques (um por linha; até 4)', 'textarea', "Empresa de Eunápolis\nAcompanhamento pelo celular\nInstalação pela equipe OctorLink\nAtendimento pelo WhatsApp"],

        ['Planos', 'plans.kicker', 'Selo acima do título', 'text', 'Rastreador veicular em Eunápolis'],
        ['Planos', 'plans.title', 'Título (use *asteriscos* para destacar)', 'text', 'Planos para *Eunápolis*'],
        ['Planos', 'plans.subtitle', 'Subtítulo', 'textarea', 'Rastreamento para carro, moto, linha pesada, veículos elétricos, pessoas, pets e objetos. No carro e na moto, cliente de internet fibra OctorLink tem mensalidade menor e instalação gratuita.'],
        ['Planos', 'plans.price_label', 'Rótulo do preço', 'text', 'A partir de'],
        ['Planos', 'plans.fiber_label', 'Rótulo do preço para cliente fibra', 'text', 'Cliente fibra OctorLink'],
        ['Planos', 'plans.button', 'Texto do botão dos planos', 'text', 'Contratar pelo WhatsApp'],
        ['Planos', 'plans.callout_title', 'Quadro abaixo dos planos: título (vazio para esconder)', 'text', 'Já é cliente da internet OctorLink?'],
        ['Planos', 'plans.callout_text', 'Quadro abaixo dos planos: texto', 'text', 'Mensalidade menor e instalação grátis para quem tem a fibra OctorLink ativa.'],
        ['Planos', 'plans.callout_label', 'Quadro abaixo dos planos: rótulo do preço', 'text', 'Cliente fibra OctorLink'],
        ['Planos', 'plans.no_price', 'Texto no lugar do preço quando o plano não tem valor', 'text', 'Sob consulta'],
        ['Planos', 'plans.callout2_title', 'Segundo quadro (ex.: plano com bloqueio): título. Preencha título e preço para exibir', 'text', ''],
        ['Planos', 'plans.callout2_text', 'Segundo quadro: texto', 'text', 'Qualquer veículo com bloqueio remoto, para mais segurança.'],
        ['Planos', 'plans.callout2_label', 'Segundo quadro: rótulo do preço', 'text', 'Qualquer veículo com bloqueio'],
        ['Planos', 'plans.callout2_price', 'Segundo quadro: preço (ex.: R$ 00,00)', 'text', ''],
        ['Planos', 'plans.footnote', 'Observação abaixo dos planos', 'textarea', 'Carro e moto: equipamento em comodato, conforme contrato. Demais categorias: valores sob consulta. Condições confirmadas no momento da contratação.'],

        ['Como funciona', 'how.kicker', 'Selo acima do título', 'text', 'Simples assim'],
        ['Como funciona', 'how.title', 'Título (use *asteriscos* para destacar)', 'text', 'Como funciona em *3 passos*'],
        ['Como funciona', 'how.subtitle', 'Subtítulo', 'textarea', 'Do primeiro contato à instalação, tudo é combinado com a nossa equipe.'],
        ['Como funciona', 'how.step1_title', 'Passo 1: título', 'text', 'Chame no WhatsApp'],
        ['Como funciona', 'how.step1_text', 'Passo 1: texto', 'textarea', 'Conte qual é o seu veículo e se você já é cliente da internet OctorLink. Nossa equipe confirma os valores e envia o contrato.'],
        ['Como funciona', 'how.step2_title', 'Passo 2: título', 'text', 'Agendamento e instalação'],
        ['Como funciona', 'how.step2_text', 'Passo 2: texto', 'textarea', 'Um técnico da OctorLink instala o equipamento no dia e horário combinados com você.'],
        ['Como funciona', 'how.step3_title', 'Passo 3: título', 'text', 'Acompanhe pelo app'],
        ['Como funciona', 'how.step3_text', 'Passo 3: texto', 'textarea', 'Você recebe o acesso ao aplicativo e passa a acompanhar a localização do seu veículo pelo celular.'],
        ['Como funciona', 'how.step4_title', 'Passo 4: título (opcional)', 'text', ''],
        ['Como funciona', 'how.step4_text', 'Passo 4: texto (opcional)', 'textarea', ''],

        ['Diferenciais', 'why.kicker', 'Selo acima do título', 'text', 'Diferenciais'],
        ['Diferenciais', 'why.title', 'Título (use *asteriscos* para destacar)', 'text', 'Por que escolher o *OctorLink Tracker?*'],
        ['Diferenciais', 'why.subtitle', 'Subtítulo', 'textarea', 'Rastreamento veicular com atendimento de uma empresa da sua cidade.'],
        ['Diferenciais', 'why.items', 'Diferenciais (um por linha, no formato Título | Texto)', 'textarea', "Equipe em Eunápolis | Instalação e suporte feitos pela própria OctorLink, sem intermediários.\nAtendimento humano | Você fala com a nossa equipe pelo WhatsApp.\nMesma empresa da sua internet | Cliente fibra OctorLink paga {preco_fibra}/mês e não paga instalação.\nInstalação agendada | O técnico vai no dia e horário combinados com você.\nCondições claras | Valores no site e equipamento em comodato, conforme contrato."],

        ['Depoimentos', 'testimonials.title', 'Título', 'text', 'O que dizem nossos *clientes*'],

        ['Chamada final', 'cta.kicker', 'Selo acima do título', 'text', 'Resposta pelo WhatsApp'],
        ['Chamada final', 'cta.title', 'Título', 'text', 'Atendimento em Eunápolis'],
        ['Chamada final', 'cta.text', 'Texto', 'textarea', 'Mande o modelo do seu veículo e o seu bairro que a nossa equipe responde com o plano e a data de instalação.'],
        ['Chamada final', 'cta.button', 'Texto do botão', 'text', 'Falar no WhatsApp agora'],

        ['Cobertura', 'coverage.title', 'Título', 'text', 'Onde atendemos'],
        ['Cobertura', 'coverage.text', 'Texto', 'textarea', 'A instalação do OctorLink Tracker é feita em Eunápolis (BA). Mora em outra cidade da região? Chame no WhatsApp e consulte a disponibilidade.'],
        ['Cobertura', 'coverage.areas', 'Cidades ou bairros atendidos (um por linha)', 'textarea', 'Eunápolis (BA)'],
        ['Cobertura', 'coverage.areas_more_label', 'Rótulo da segunda lista (vazio para esconder)', 'text', ''],
        ['Cobertura', 'coverage.areas_more', 'Segunda lista: cidades vizinhas (uma por linha)', 'textarea', ''],

        ['Perguntas frequentes', 'faq.kicker', 'Selo acima do título', 'text', 'Dúvidas comuns'],
        ['Perguntas frequentes', 'faq.title', 'Título', 'text', 'Perguntas *frequentes*'],
        ['Perguntas frequentes', 'faq.subtitle', 'Subtítulo', 'text', 'Respostas diretas para você decidir com segurança.'],

        ['Contato', 'contact.kicker', 'Selo acima do título', 'text', 'Fale com a gente'],
        ['Contato', 'contact.title', 'Título', 'text', 'Contato *direto*'],
        ['Contato', 'contact.subtitle', 'Subtítulo', 'textarea', 'Atendemos Eunápolis pelos canais abaixo, e a instalação é feita pela equipe da OctorLink.'],
    ];
    $i = 0;
    foreach ($blocks as $b) {
        DB::insert('content_blocks', [
            'group_name' => $b[0], 'block_key' => $b[1], 'label' => $b[2], 'type' => $b[3], 'value' => $b[4], 'sort_order' => $i++,
        ]);
    }

    // -----------------------------------------------------------------
    // Recursos (seção Benefícios)
    // Ativos: fatos já confirmados. Inativos: textos do site institucional
    // que precisam de confirmação antes de serem exibidos.
    // -----------------------------------------------------------------
    $features = [
        ['Localização pelo aplicativo', 'Consulte onde o seu veículo está pelo celular.', 'map-pin', 1],
        ['Instalação por técnico OctorLink', 'O equipamento é instalado pela equipe técnica da OctorLink.', 'tool', 1],
        ['Equipamento em comodato', 'O rastreador é cedido em comodato, conforme o contrato.', 'shield', 1],
        ['Desconto para cliente fibra', 'Quem tem internet OctorLink ativa paga menos e não paga instalação.', 'wifi', 1],
        ['Atendimento local', 'Empresa de Eunápolis, com atendimento pelo WhatsApp.', 'message', 1],
        // Publicados no site institucional - confirmar antes de ativar
        ['Rastreamento em tempo real', 'Acompanhe a localização do seu veículo 24h por dia, com atualização contínua.', 'radar', 0],
        ['Bloqueio remoto', 'Em caso de roubo ou furto, bloqueie o veículo direto do app.', 'lock', 0],
        ['Histórico de trajetos', 'Consulte rotas, paradas e velocidade dos últimos dias.', 'route', 0],
        ['Cerca virtual', 'Receba alertas quando o veículo entrar ou sair de áreas definidas.', 'target', 0],
        ['Botão de pânico', 'Acionamento de emergência integrado à central de monitoramento.', 'alert', 0],
        ['Aplicativo para iOS e Android', 'App fácil de usar para toda a família.', 'phone', 0],
        ['Central 24h', 'Equipe disponível dia e noite para emergências e suporte.', 'clock', 0],
        ['Alertas inteligentes', 'Notificações de velocidade, ignição, movimentação e bateria baixa.', 'bell', 0],
        ['Gestão de frota', 'Controle da operação em um único painel, com relatórios consolidados.', 'truck', 0],
        ['Identificação de motorista', 'Saiba quem está dirigindo cada veículo.', 'user', 0],
        ['Manutenção preventiva', 'Alertas de manutenção por quilometragem e horas de uso.', 'tool', 0],
    ];
    foreach ($features as $i => $f) {
        DB::insert('features', ['title' => $f[0], 'description' => $f[1], 'icon' => $f[2], 'active' => $f[3], 'sort_order' => $i]);
    }

    // -----------------------------------------------------------------
    // Plano inicial (condições comerciais de 18/12/2026)
    // -----------------------------------------------------------------
    // Mesmas condições para carro e moto; um card para cada tipo de veículo.
    $seedPlans = [
        ['Moto', 'rastreador-para-moto', 'moto', 'Para a moto de trabalho ou de passeio em Eunápolis e região.'],
        ['Carro', 'rastreador-para-carro', 'carro', 'Para o carro do dia a dia, com a localização na palma da mão.'],
    ];
    $benefits = [
        'Acompanhamento do veículo pelo aplicativo',
        'Instalação feita pela equipe técnica da OctorLink',
        'Atendimento local em Eunápolis',
    ];
    foreach ($seedPlans as $order => $sp) {
        $planId = DB::insert('plans', [
            'name'               => $sp[0],
            'slug'               => $sp[1],
            'description'        => $sp[3],
            'category'           => 'veiculos',
            'vehicle_type'       => $sp[2],
            'price_monthly'      => 60.00,
            'price_promo'        => null,
            'price_fiber_client' => 50.00,
            'install_fee'        => 100.00,
            'install_fee_fiber'  => 0.00,
            'fiber_conditions'   => 'Para clientes com internet fibra OctorLink ativa.',
            'comodato_text'      => 'Equipamento em comodato, conforme contrato.',
            'badge'              => $sp[2] === 'carro' ? 'Destaque' : '',
            'is_featured'        => $sp[2] === 'carro' ? 1 : 0,
            'whatsapp_message'   => '',
            'status'             => 'published',
            'sort_order'         => $order,
        ]);
        foreach ($benefits as $i => $b) {
            DB::insert('plan_benefits', ['plan_id' => $planId, 'text' => $b, 'sort_order' => $i]);
        }
    }

    // Demais categorias: publicadas sem preço definido (aparecem como "Sob consulta").
    // Preencha preço, instalação e condições no painel quando a OctorLink definir os valores.
    $extraPlans = [
        ['Linha Pesada', 'rastreador-linha-pesada', 'linha-pesada', 'Para caminhões e veículos de carga que rodam pela região.',
            ['Localização do veículo pelo aplicativo', 'Indicado para caminhões e utilitários', 'Proposta conforme o tipo de veículo']],
        ['Bicicleta Elétrica', 'rastreador-bicicleta-eletrica', 'bike-eletrica', 'Para quem usa a bike elétrica no dia a dia.',
            ['Localização pelo celular', 'Equipamento discreto', 'Mais tranquilidade contra furtos']],
        ['Moto Elétrica', 'rastreador-moto-eletrica', 'moto-eletrica', 'Para motos elétricas e scooters.',
            ['Localização pelo celular', 'Equipamento discreto', 'Mais tranquilidade contra furtos']],
        ['Monitoramento de Pessoas', 'monitoramento-de-pessoas', 'pessoas', 'Para acompanhar idosos e familiares que precisam de atenção.',
            ['Localização pelo celular', 'Acompanhamento no dia a dia', 'Tranquilidade para a família']],
        ['Monitoramento Infantil', 'monitoramento-infantil', 'infantil', 'Para saber onde as crianças estão no caminho da escola e de casa.',
            ['Localização pelo celular', 'Pode ir na mochila', 'Tranquilidade para os pais']],
        ['Monitoramento de Pets', 'monitoramento-de-pets', 'pets', 'Para cães, gatos e outros animais da família.',
            ['Localização pelo celular', 'Pode ir na coleira', 'Ajuda a evitar perdas e fugas']],
        ['Monitoramento de Objetos', 'monitoramento-de-objetos', 'objetos', 'Para bolsas, ferramentas, equipamentos e cargas.',
            ['Localização pelo celular', 'Pode ficar escondido no objeto', 'Ajuda a evitar furtos e perdas']],
    ];
    foreach ($extraPlans as $k => $pp) {
        $planId = DB::insert('plans', [
            'name' => $pp[0], 'slug' => $pp[1], 'description' => $pp[3], 'vehicle_type' => $pp[2],
            'category' => in_array($pp[2], ['pessoas', 'infantil'], true) ? 'pessoas' : ($pp[2] === 'pets' ? 'pets' : ($pp[2] === 'objetos' ? 'objetos' : 'veiculos')),
            'price_monthly' => null, 'price_promo' => null, 'price_fiber_client' => null, 'install_fee' => null, 'install_fee_fiber' => null,
            'fiber_conditions' => '', 'comodato_text' => '', 'badge' => '', 'is_featured' => 0, 'whatsapp_message' => '',
            'status' => 'published', 'sort_order' => 10 + $k,
        ]);
        foreach ($pp[4] as $i => $b) {
            DB::insert('plan_benefits', ['plan_id' => $planId, 'text' => $b, 'sort_order' => $i]);
        }
    }

    // -----------------------------------------------------------------
    // Páginas
    // -----------------------------------------------------------------
    $pages = require __DIR__ . '/seed_pages.php';
    $pageIds = [];
    foreach ($pages as $p) {
        $pageIds[$p['slug']] = DB::insert('pages', $p);
    }
    // Endereço antigo da página de Eunápolis (versão 1.x)
    DB::insert('redirects', ['from_path' => '/rastreador-veicular/eunapolis/', 'to_url' => '/rastreador-veicular-em-eunapolis/', 'status_code' => 301, 'active' => 1]);

    // -----------------------------------------------------------------
    // Banner principal da página inicial
    // -----------------------------------------------------------------
    DB::insert('banners', [
        'title'       => 'Rastreador veicular · Eunápolis - BA',
        'subtitle'    => 'Acompanhe a localização do seu carro ou moto pelo aplicativo, com instalação feita pelos técnicos da OctorLink. Cliente de internet OctorLink paga {preco_fibra}/mês e não paga instalação.',
        'button_text' => 'Falar com a equipe no WhatsApp',
        'button_link' => '',
        'page_id'     => null,
        'active'      => 1,
        'sort_order'  => 0,
    ]);

    // -----------------------------------------------------------------
    // Perguntas frequentes (gerais)
    // -----------------------------------------------------------------
    $faqs = [
        ['Quanto custa o rastreador OctorLink Tracker?', 'Os valores atualizados estão na seção de planos desta página. Clientes com internet fibra OctorLink ativa têm mensalidade menor e instalação gratuita.'],
        ['Preciso ser cliente da internet OctorLink para contratar?', 'Não. Qualquer pessoa pode contratar o OctorLink Tracker. Quem já é cliente da internet fibra OctorLink tem condições especiais.'],
        ['O equipamento é meu?', 'O equipamento fica em comodato, ou seja, é cedido pela OctorLink durante o contrato, conforme as condições descritas nele.'],
        ['Quem faz a instalação?', 'A instalação é feita por um técnico da OctorLink, com dia e horário combinados pelo WhatsApp.'],
        ['Como acompanho meu veículo?', 'Depois da instalação, você recebe o acesso ao aplicativo de rastreamento e acompanha a localização do veículo pelo celular.'],
        ['O rastreador funciona em carro e moto?', 'Sim. O OctorLink Tracker atende carros e motos. Para frotas de empresas, fale com a nossa equipe e peça uma proposta.'],
        ['Quais cidades são atendidas?', 'A instalação é feita em Eunápolis (BA). Para outras cidades da região, consulte a disponibilidade pelo WhatsApp.'],
        ['Como faço para contratar?', 'Clique em qualquer botão de WhatsApp deste site, informe o tipo de veículo e se você é cliente OctorLink. Nossa equipe envia as condições e agenda a instalação.'],
    ];
    foreach ($faqs as $i => $f) {
        DB::insert('faqs', ['question' => $f[0], 'answer' => $f[1], 'page_id' => null, 'active' => 1, 'sort_order' => $i]);
    }

    // Artigos iniciais do blog
    foreach (require __DIR__ . '/seed_posts.php' as $post) {
        DB::insert('posts', $post + ['author_name' => 'Equipe OctorLink', 'status' => 'published', 'robots_index' => 1, 'robots_follow' => 1]);
    }

    // FAQ específica de frotas
    if (isset($pageIds['rastreamento-de-frotas'])) {
        $fleetFaqs = [
            ['O OctorLink Tracker atende empresas?', 'Sim. Para frotas, a proposta é montada conforme a quantidade e o tipo de veículos. Fale com a nossa equipe pelo WhatsApp.'],
            ['Os valores para frota são os mesmos do plano individual?', 'As condições para frotas são combinadas na proposta comercial, conforme o número de veículos e a necessidade da empresa.'],
            ['Quem instala os rastreadores da frota?', 'A equipe técnica da OctorLink faz a instalação, com agenda combinada para não atrapalhar a operação da empresa.'],
        ];
        foreach ($fleetFaqs as $i => $f) {
            DB::insert('faqs', ['question' => $f[0], 'answer' => $f[1], 'page_id' => $pageIds['rastreamento-de-frotas'], 'active' => 1, 'sort_order' => $i]);
        }
    }
};
