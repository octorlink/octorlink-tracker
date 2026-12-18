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
        ['Cabeçalho e rodapé', 'header.cta', 'Botão do cabeçalho', 'text', 'Contratar'],
        ['Cabeçalho e rodapé', 'footer.about', 'Texto sobre a empresa no rodapé', 'textarea', 'O OctorLink Tracker é o serviço de rastreamento veicular da OctorLink, provedor de internet fibra óptica de Eunápolis (BA).'],
        ['Cabeçalho e rodapé', 'footer.copyright', 'Texto de direitos autorais', 'text', 'Todos os direitos reservados.'],

        ['Página inicial: apresentação', 'home.intro_kicker', 'Chamada acima do título', 'text', 'Rastreamento veicular'],
        ['Página inicial: apresentação', 'home.intro_title', 'Título da apresentação', 'text', 'Saiba onde seu veículo está, direto do celular'],
        ['Página inicial: apresentação', 'home.intro_text', 'Texto da apresentação', 'textarea', "O OctorLink Tracker é um rastreador veicular instalado no seu carro ou moto por técnicos da OctorLink. Com ele, você acompanha a localização do veículo pelo aplicativo, no celular.\n\nA contratação é feita pelo WhatsApp, a instalação é agendada com a nossa equipe e o equipamento fica em comodato, conforme o contrato."],

        ['Página inicial: aplicativo', 'app.title', 'Título da demonstração do aplicativo', 'text', 'Acompanhe tudo pelo aplicativo'],
        ['Página inicial: aplicativo', 'app.text', 'Texto da demonstração', 'textarea', 'Depois da instalação, você recebe o acesso ao aplicativo de rastreamento e passa a consultar a localização do seu veículo pelo celular.'],
        ['Página inicial: aplicativo', 'app.points', 'Tópicos (um por linha)', 'textarea', "Acesso pelo celular\nLocalização do veículo no mapa\nSuporte da equipe OctorLink para configurar o acesso"],
        ['Página inicial: aplicativo', 'app.image', 'Imagem do aplicativo (captura de tela)', 'image', ''],

        ['Página inicial: benefícios', 'features.title', 'Título da seção de benefícios', 'text', 'Por que escolher o OctorLink Tracker'],
        ['Página inicial: benefícios', 'features.subtitle', 'Subtítulo da seção de benefícios', 'textarea', 'Rastreamento veicular com atendimento de uma empresa da sua cidade.'],

        ['Página inicial: tipos de veículo', 'vehicles.title', 'Título da seção', 'text', 'Rastreamento para cada tipo de veículo'],
        ['Página inicial: tipos de veículo', 'vehicles.subtitle', 'Subtítulo da seção', 'textarea', 'Escolha a opção que combina com você.'],
        ['Página inicial: tipos de veículo', 'vehicles.car_title', 'Carros: título', 'text', 'Rastreador para carro'],
        ['Página inicial: tipos de veículo', 'vehicles.car_text', 'Carros: texto', 'textarea', 'Mais tranquilidade no dia a dia: acompanhe a localização do seu carro pelo aplicativo.'],
        ['Página inicial: tipos de veículo', 'vehicles.car_image', 'Carros: imagem', 'image', ''],
        ['Página inicial: tipos de veículo', 'vehicles.moto_title', 'Motos: título', 'text', 'Rastreador para moto'],
        ['Página inicial: tipos de veículo', 'vehicles.moto_text', 'Motos: texto', 'textarea', 'Ideal para quem usa a moto para trabalhar ou se locomover em Eunápolis e região.'],
        ['Página inicial: tipos de veículo', 'vehicles.moto_image', 'Motos: imagem', 'image', ''],
        ['Página inicial: tipos de veículo', 'vehicles.fleet_title', 'Frotas: título', 'text', 'Rastreamento de frotas'],
        ['Página inicial: tipos de veículo', 'vehicles.fleet_text', 'Frotas: texto', 'textarea', 'Para empresas com vários veículos. Fale com a nossa equipe e receba uma proposta sob medida.'],
        ['Página inicial: tipos de veículo', 'vehicles.fleet_image', 'Frotas: imagem', 'image', ''],

        ['Planos', 'plans.title', 'Título da seção de planos', 'text', 'Planos do OctorLink Tracker'],
        ['Planos', 'plans.subtitle', 'Subtítulo da seção de planos', 'textarea', 'Cliente de internet fibra OctorLink tem mensalidade menor e instalação gratuita.'],
        ['Planos', 'plans.footnote', 'Observação abaixo dos planos', 'textarea', 'Equipamento em comodato, conforme contrato. Valores e condições sujeitos à confirmação no momento da contratação.'],
        ['Planos', 'plans.button', 'Texto do botão dos planos', 'text', 'Contratar pelo WhatsApp'],
        ['Planos', 'plans.fiber_label', 'Rótulo do preço para cliente fibra', 'text', 'Cliente fibra OctorLink'],
        ['Planos', 'plans.regular_label', 'Rótulo do preço padrão', 'text', 'Sem internet OctorLink'],

        ['Como funciona', 'how.title', 'Título', 'text', 'Como contratar o OctorLink Tracker'],
        ['Como funciona', 'how.subtitle', 'Subtítulo', 'textarea', 'Do primeiro contato à instalação, tudo é combinado com a nossa equipe.'],
        ['Como funciona', 'how.step1_title', 'Passo 1: título', 'text', 'Chame no WhatsApp'],
        ['Como funciona', 'how.step1_text', 'Passo 1: texto', 'textarea', 'Conte qual é o seu veículo e se você já é cliente da internet OctorLink.'],
        ['Como funciona', 'how.step2_title', 'Passo 2: título', 'text', 'Escolha o plano'],
        ['Como funciona', 'how.step2_text', 'Passo 2: texto', 'textarea', 'Nossa equipe confirma valores, condições e envia o contrato.'],
        ['Como funciona', 'how.step3_title', 'Passo 3: título', 'text', 'Agende a instalação'],
        ['Como funciona', 'how.step3_text', 'Passo 3: texto', 'textarea', 'Um técnico da OctorLink instala o equipamento no dia e horário combinados.'],
        ['Como funciona', 'how.step4_title', 'Passo 4: título', 'text', 'Acompanhe pelo app'],
        ['Como funciona', 'how.step4_text', 'Passo 4: texto', 'textarea', 'Você recebe o acesso ao aplicativo e passa a acompanhar seu veículo.'],

        ['Perguntas frequentes', 'faq.title', 'Título', 'text', 'Perguntas frequentes'],

        ['Cobertura', 'coverage.title', 'Título', 'text', 'Onde atendemos'],
        ['Cobertura', 'coverage.text', 'Texto', 'textarea', 'A instalação do OctorLink Tracker é feita em Eunápolis (BA). Mora em outra cidade da região? Chame no WhatsApp e consulte a disponibilidade.'],
        ['Cobertura', 'coverage.areas', 'Cidades ou bairros atendidos (um por linha)', 'textarea', 'Eunápolis (BA)'],

        ['Depoimentos', 'testimonials.title', 'Título', 'text', 'O que dizem nossos clientes'],

        ['Chamada final', 'cta.title', 'Título', 'text', 'Proteja seu veículo com o OctorLink Tracker'],
        ['Chamada final', 'cta.text', 'Texto', 'textarea', 'Fale com a nossa equipe pelo WhatsApp e tire suas dúvidas.'],
        ['Chamada final', 'cta.button', 'Texto do botão', 'text', 'Falar no WhatsApp'],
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
    $planId = DB::insert('plans', [
        'name'               => 'Rastreador Veicular',
        'slug'               => 'rastreador-veicular',
        'description'        => 'Rastreador para carro ou moto, com acompanhamento pelo aplicativo e instalação feita pela OctorLink.',
        'vehicle_type'       => 'todos',
        'price_monthly'      => 60.00,
        'price_promo'        => null,
        'price_fiber_client' => 50.00,
        'install_fee'        => 100.00,
        'install_fee_fiber'  => 0.00,
        'fiber_conditions'   => 'Para clientes com internet fibra OctorLink ativa.',
        'comodato_text'      => 'Equipamento em comodato, conforme contrato.',
        'badge'              => '',
        'is_featured'        => 1,
        'whatsapp_message'   => '',
        'status'             => 'published',
        'sort_order'         => 0,
    ]);
    $benefits = [
        'Acompanhamento do veículo pelo aplicativo',
        'Instalação feita pela equipe técnica da OctorLink',
        'Atendimento local em Eunápolis',
    ];
    foreach ($benefits as $i => $b) {
        DB::insert('plan_benefits', ['plan_id' => $planId, 'text' => $b, 'sort_order' => $i]);
    }

    // -----------------------------------------------------------------
    // Páginas
    // -----------------------------------------------------------------
    $pages = require __DIR__ . '/seed_pages.php';
    $pageIds = [];
    foreach ($pages as $p) {
        $pageIds[$p['slug']] = DB::insert('pages', $p);
    }

    // -----------------------------------------------------------------
    // Banner principal da página inicial
    // -----------------------------------------------------------------
    DB::insert('banners', [
        'title'       => 'Acompanhe seu carro ou moto pelo celular',
        'subtitle'    => 'Instalação feita pela OctorLink. Cliente de internet OctorLink paga a partir de {preco_fibra}/mês e não paga instalação.',
        'button_text' => 'Quero contratar',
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
