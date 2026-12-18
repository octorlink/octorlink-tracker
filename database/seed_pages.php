<?php
/**
 * Páginas iniciais do site (conteúdo original + SEO individual).
 * Tudo pode ser alterado depois em Painel > Páginas e Painel > SEO.
 */

$base = [
    'menu_label' => '', 'show_in_menu' => 0, 'menu_order' => 0, 'intro' => '', 'body' => '',
    'template' => 'landing', 'plan_filter' => 'todos',
    'show_plans' => 1, 'show_features' => 1, 'show_app' => 0, 'show_how' => 1, 'show_faq' => 1,
    'show_coverage' => 1, 'show_testimonials' => 1, 'status' => 'published',
    'canonical_url' => '', 'robots_index' => 1, 'in_sitemap' => 1,
    'og_title' => '', 'og_description' => '', 'schema_type' => 'WebPage',
];

$pages = [];

// ---------------------------------------------------------------------
$pages[] = array_merge($base, [
    'slug' => '', 'title' => 'Início', 'menu_label' => 'Início', 'show_in_menu' => 0,
    'template' => 'home', 'show_app' => 1,
    'h1' => 'Rastreador para Carro e Moto em Eunápolis',
    'intro' => 'Acompanhe seu carro ou moto pelo aplicativo, com instalação feita pela OctorLink.',
    'seo_title' => 'OctorLink Tracker | Rastreador para Carro e Moto em Eunápolis',
    'meta_description' => 'Rastreador para carro e moto em Eunápolis com instalação feita pela OctorLink. Cliente de internet fibra OctorLink paga menos e não paga instalação. Contrate pelo WhatsApp.',
    'schema_type' => 'WebPage',
]);

// ---------------------------------------------------------------------
$pages[] = array_merge($base, [
    'slug' => 'rastreador-veicular', 'title' => 'Rastreador veicular', 'menu_label' => 'Rastreador veicular',
    'show_in_menu' => 1, 'menu_order' => 1, 'show_app' => 1,
    'h1' => 'Rastreador veicular OctorLink Tracker',
    'intro' => 'Monitoramento veicular para carros e motos, com equipamento em comodato e instalação feita por técnicos da OctorLink.',
    'body' => <<<'HTML'
<h2>O que é um rastreador veicular</h2>
<p>O rastreador veicular é um pequeno equipamento instalado no carro ou na moto que usa GPS para identificar a posição do veículo. Essa informação é enviada para uma plataforma de rastreamento, e você consulta onde o veículo está pelo aplicativo no celular.</p>
<p>No OctorLink Tracker, o equipamento é fornecido em comodato, conforme o contrato, e a instalação é feita pela equipe técnica da OctorLink. Você não precisa comprar o aparelho nem procurar outra empresa para instalar.</p>
<h2>Para quem é o rastreamento veicular</h2>
<ul>
<li><strong>Quem usa o carro todos os dias</strong> e quer mais tranquilidade ao estacionar na rua, no trabalho ou na faculdade.</li>
<li><strong>Motociclistas e entregadores</strong>, que dependem da moto para trabalhar.</li>
<li><strong>Famílias</strong> que compartilham o mesmo veículo.</li>
<li><strong>Empresas</strong> que precisam de rastreamento de frotas, com proposta sob medida.</li>
</ul>
<h2>Monitoramento veicular com atendimento local</h2>
<p>A OctorLink é uma empresa de Eunápolis. Isso significa contratação pelo WhatsApp, instalação agendada com a nossa equipe e suporte de quem conhece a cidade. Se você já é cliente da internet fibra OctorLink, tem mensalidade menor e não paga a instalação.</p>
HTML
    ,
    'seo_title' => 'Rastreador Veicular para Carro e Moto | OctorLink Tracker',
    'meta_description' => 'Rastreamento GPS para carros e motos com acompanhamento pelo aplicativo, equipamento em comodato e instalação pela OctorLink. Veja os planos e contrate pelo WhatsApp.',
    'schema_type' => 'Service',
]);

// ---------------------------------------------------------------------
$pages[] = array_merge($base, [
    'slug' => 'rastreador-veicular/eunapolis', 'title' => 'Rastreador veicular em Eunápolis', 'menu_label' => 'Eunápolis',
    'h1' => 'Rastreador veicular em Eunápolis (BA)',
    'intro' => 'Rastreamento veicular em Eunápolis com instalação feita por técnicos da OctorLink, empresa da cidade.',
    'body' => <<<'HTML'
<h2>Rastreamento veicular em Eunápolis feito por quem é daqui</h2>
<p>O OctorLink Tracker é o serviço de rastreamento veicular da OctorLink, provedor de internet fibra óptica de Eunápolis. A mesma equipe que leva internet às casas da cidade agora instala rastreadores em carros e motos.</p>
<p>Você chama no WhatsApp, escolhe o plano e agenda a instalação. Um técnico da OctorLink instala o equipamento e você passa a acompanhar a localização do veículo pelo aplicativo.</p>
<h2>Vantagens de contratar um rastreador em Eunápolis com a OctorLink</h2>
<ul>
<li><strong>Atendimento local:</strong> a equipe está na cidade, o que facilita o agendamento da instalação e o suporte.</li>
<li><strong>Equipamento em comodato:</strong> o rastreador é cedido conforme o contrato, sem custo de compra do aparelho.</li>
<li><strong>Condição especial para cliente fibra:</strong> quem tem internet OctorLink ativa paga uma mensalidade menor e não paga instalação.</li>
<li><strong>Contratação simples:</strong> tudo é combinado pelo WhatsApp.</li>
</ul>
<h2>Carros, motos e frotas</h2>
<p>O OctorLink Tracker atende carros e motos de uso pessoal. Para empresas de Eunápolis com vários veículos, montamos uma proposta de rastreamento de frotas conforme a necessidade.</p>
HTML
    ,
    'seo_title' => 'Rastreador Veicular em Eunápolis (BA) | OctorLink Tracker',
    'meta_description' => 'Rastreamento veicular em Eunápolis com instalação pela OctorLink, empresa da cidade. Planos para carro e moto, condição especial para cliente fibra. Fale no WhatsApp.',
    'schema_type' => 'Service',
]);

// ---------------------------------------------------------------------
$pages[] = array_merge($base, [
    'slug' => 'rastreador-para-carro', 'title' => 'Rastreador para carro', 'menu_label' => 'Carros',
    'show_in_menu' => 1, 'menu_order' => 2, 'plan_filter' => 'carro',
    'h1' => 'Rastreador para carro',
    'intro' => 'Acompanhe a localização do seu carro pelo celular, com instalação feita pela OctorLink em Eunápolis.',
    'body' => <<<'HTML'
<h2>Mais tranquilidade para quem depende do carro</h2>
<p>Seja para ir ao trabalho, levar as crianças à escola ou viajar pela região, o carro faz parte da rotina. Com o rastreador para carro do OctorLink Tracker, você consulta pelo aplicativo onde o veículo está, a qualquer momento que precisar.</p>
<h2>Como funciona o rastreador no carro</h2>
<p>O equipamento é instalado por um técnico da OctorLink em um ponto discreto do veículo. Ele usa GPS para identificar a posição do carro e envia essa informação para a plataforma de rastreamento. Depois da instalação, você recebe o acesso ao aplicativo.</p>
<h2>Sem comprar o equipamento</h2>
<p>O rastreador fica em comodato, conforme o contrato. Você paga apenas a mensalidade do plano e, se não for cliente da internet OctorLink, a taxa de instalação. Clientes com fibra OctorLink ativa não pagam instalação.</p>
HTML
    ,
    'seo_title' => 'Rastreador para Carro em Eunápolis | OctorLink Tracker',
    'meta_description' => 'Rastreador para carro com acompanhamento pelo aplicativo e instalação feita pela OctorLink. Equipamento em comodato. Veja o plano e contrate pelo WhatsApp.',
    'schema_type' => 'Service',
]);

// ---------------------------------------------------------------------
$pages[] = array_merge($base, [
    'slug' => 'rastreador-para-moto', 'title' => 'Rastreador para moto', 'menu_label' => 'Motos',
    'show_in_menu' => 1, 'menu_order' => 3, 'plan_filter' => 'moto',
    'h1' => 'Rastreador para moto',
    'intro' => 'Rastreamento GPS para sua moto, com acompanhamento pelo aplicativo e instalação pela OctorLink.',
    'body' => <<<'HTML'
<h2>Rastreador para moto em Eunápolis</h2>
<p>A moto é o meio de transporte e a ferramenta de trabalho de muita gente em Eunápolis. Com o rastreador para moto do OctorLink Tracker, você acompanha pelo celular onde a moto está, seja estacionada em casa, no trabalho ou durante as entregas.</p>
<h2>Ideal para quem trabalha com a moto</h2>
<p>Entregadores, mototaxistas e profissionais que passam o dia na rua sabem quanto a moto vale. O rastreamento veicular ajuda a manter o controle do veículo pelo aplicativo, com o suporte de uma empresa da cidade.</p>
<h2>Instalação feita pela OctorLink</h2>
<p>A instalação é agendada pelo WhatsApp e feita por um técnico da OctorLink. O equipamento fica em comodato, conforme o contrato, e clientes da internet fibra OctorLink têm mensalidade menor e instalação gratuita.</p>
HTML
    ,
    'seo_title' => 'Rastreador para Moto em Eunápolis | OctorLink Tracker',
    'meta_description' => 'Rastreador para moto com GPS e acompanhamento pelo aplicativo. Instalação pela OctorLink em Eunápolis e equipamento em comodato. Contrate pelo WhatsApp.',
    'schema_type' => 'Service',
]);

// ---------------------------------------------------------------------
$pages[] = array_merge($base, [
    'slug' => 'rastreamento-de-frotas', 'title' => 'Rastreamento de frotas', 'menu_label' => 'Frotas',
    'show_in_menu' => 1, 'menu_order' => 4, 'plan_filter' => 'frota', 'show_plans' => 0,
    'h1' => 'Rastreamento de frotas',
    'intro' => 'Rastreamento veicular para empresas de Eunápolis e região, com proposta sob medida.',
    'body' => <<<'HTML'
<h2>Rastreamento de frotas para empresas</h2>
<p>Empresas que dependem de carros, motos ou utilitários precisam saber onde estão os seus veículos. O OctorLink Tracker oferece rastreamento de frotas com acompanhamento pela plataforma de rastreamento e instalação feita pela equipe técnica da OctorLink.</p>
<h2>Proposta montada para a sua operação</h2>
<p>Cada frota tem uma realidade diferente. Por isso, as condições para empresas são definidas em uma proposta comercial, de acordo com a quantidade e o tipo de veículos. Fale com a nossa equipe pelo WhatsApp e conte como é a sua operação.</p>
<h2>Para quem é</h2>
<ul>
<li>Empresas de entrega e logística.</li>
<li>Prestadores de serviço com equipe na rua.</li>
<li>Comércios com veículos próprios.</li>
<li>Empresas com motos de entrega.</li>
</ul>
HTML
    ,
    'seo_title' => 'Rastreamento de Frotas em Eunápolis | OctorLink Tracker',
    'meta_description' => 'Rastreamento de frotas para empresas de Eunápolis e região, com instalação pela OctorLink e proposta sob medida. Solicite pelo WhatsApp.',
    'schema_type' => 'Service',
]);

// ---------------------------------------------------------------------
$pages[] = array_merge($base, [
    'slug' => 'como-funciona', 'title' => 'Como funciona', 'menu_label' => 'Como funciona',
    'show_in_menu' => 1, 'menu_order' => 5, 'show_features' => 0, 'show_app' => 1,
    'h1' => 'Como funciona o OctorLink Tracker',
    'intro' => 'Veja como contratar, instalar e começar a acompanhar seu veículo pelo aplicativo.',
    'body' => <<<'HTML'
<h2>Do WhatsApp ao aplicativo</h2>
<p>Contratar o OctorLink Tracker é simples. Você fala com a nossa equipe pelo WhatsApp, recebe as condições do plano, agenda a instalação e, depois que o técnico instala o equipamento, passa a acompanhar o veículo pelo celular.</p>
<h2>O que acontece na instalação</h2>
<p>Um técnico da OctorLink vai até o local combinado e instala o rastreador no veículo. Ao final, nossa equipe ajuda você a acessar o aplicativo de rastreamento.</p>
<h2>Comodato do equipamento</h2>
<p>O rastreador é cedido em comodato. Isso quer dizer que o equipamento pertence à OctorLink e fica com você enquanto o contrato estiver ativo, conforme as condições descritas nele.</p>
<h2>Condições para clientes da internet OctorLink</h2>
<p>Quem tem internet fibra OctorLink ativa tem mensalidade menor e não paga a instalação. Os valores atualizados estão na seção de planos.</p>
HTML
    ,
    'seo_title' => 'Como Funciona o Rastreador Veicular | OctorLink Tracker',
    'meta_description' => 'Entenda como contratar o OctorLink Tracker: atendimento pelo WhatsApp, instalação por técnico da OctorLink, equipamento em comodato e acompanhamento pelo aplicativo.',
    'schema_type' => 'WebPage',
]);

// ---------------------------------------------------------------------
$pages[] = array_merge($base, [
    'slug' => 'politica-de-privacidade', 'title' => 'Política de privacidade', 'template' => 'simple',
    'show_plans' => 0, 'show_features' => 0, 'show_how' => 0, 'show_faq' => 0, 'show_coverage' => 0, 'show_testimonials' => 0,
    'h1' => 'Política de privacidade',
    'intro' => 'Como este site trata as informações dos visitantes.',
    'body' => <<<'HTML'
<h2>Informações coletadas</h2>
<p>Este site não possui formulários de cadastro. Quando você clica em um botão de WhatsApp, registramos, sem identificar você, a página, o botão clicado, o plano escolhido e o tipo de dispositivo. Essas informações servem apenas para medir quais páginas e planos geram mais contatos.</p>
<p>A conversa pelo WhatsApp acontece no aplicativo do WhatsApp e segue as regras de privacidade desse serviço.</p>
<h2>Ferramentas de análise</h2>
<p>Se estiverem ativadas, ferramentas de análise de audiência podem usar cookies para medir as visitas ao site de forma agregada.</p>
<h2>Contato</h2>
<p>Para dúvidas sobre privacidade e proteção de dados, fale com a OctorLink pelos canais informados no rodapé.</p>
HTML
    ,
    'seo_title' => 'Política de Privacidade | OctorLink Tracker',
    'meta_description' => 'Saiba como o site do OctorLink Tracker trata as informações dos visitantes.',
    'robots_index' => 0, 'in_sitemap' => 0,
]);

return $pages;
