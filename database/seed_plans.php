<?php
/**
 * Planos do OctorLink Tracker (condições comerciais de 18/12/2026, definidas pela OctorLink).
 * Ordem, descrições, benefícios e valores conforme enviados pela empresa.
 * Cliente fibra OctorLink: R$ 10,00 a menos na mensalidade (FIBRA_DESCONTO).
 * Tudo pode ser alterado depois pelo painel (Planos).
 */
const FIBRA_DESCONTO = 10.00;

$fiber = function ($price) { return round($price - FIBRA_DESCONTO, 2); };
$veiculo = [
    'install_fee' => 100.00, 'install_fee_fiber' => 0.00,
    'fiber_conditions' => 'Para clientes com internet fibra OctorLink ativa.',
    'comodato_text' => 'Equipamento em comodato, conforme contrato.',
];
$outros = [
    'install_fee' => null, 'install_fee_fiber' => null,
    'fiber_conditions' => 'Para clientes com internet fibra OctorLink ativa.',
    'comodato_text' => '',
];

$plans = [
    ['name' => 'Moto', 'slug' => 'rastreador-para-moto', 'vehicle_type' => 'moto', 'category' => 'veiculos', 'icon' => '🏍️',
     'description' => 'Para as motos de entrega e aplicativo que rodam em Eunápolis todo dia.', 'price_monthly' => 39.90, 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Localização em tempo real', 'Bloqueio remoto', 'Cercas eletrônicas']] + $veiculo,
    ['name' => 'Carro', 'slug' => 'rastreador-para-carro', 'vehicle_type' => 'carro', 'category' => 'veiculos', 'icon' => '🚙',
     'description' => 'Para carros de passeio circulando pela BR-101 (norte–sul).', 'price_monthly' => 49.90, 'badge' => 'Mais procurado', 'is_featured' => 1,
     'benefits' => ['Localização em tempo real', 'Bloqueio remoto', 'Cercas eletrônicas', 'Controle de combustível', 'Histórico de rotas e paradas', 'Telemetria e câmeras']] + $veiculo,
    ['name' => 'Linha Pesada', 'slug' => 'rastreador-linha-pesada', 'vehicle_type' => 'linha-pesada', 'category' => 'veiculos', 'icon' => '🚚',
     'description' => 'Para caminhões de carga em trânsito no eixo da BR-101 (norte–sul) e BR-367 (acesso a Porto Seguro e ao litoral).', 'price_monthly' => 59.90, 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Localização em tempo real', 'Bloqueio remoto', 'Controle de combustível', 'Telemetria e câmeras']] + $veiculo,
    ['name' => 'Bicicleta Elétrica', 'slug' => 'rastreador-bicicleta-eletrica', 'vehicle_type' => 'bike-eletrica', 'category' => 'veiculos', 'icon' => '🚲',
     'description' => 'Sistema de localização para bike elétrica.', 'price_monthly' => 24.90, 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Sistema de localização', 'Discreto e compacto', 'Evita furtos']] + $outros,
    ['name' => 'Moto Elétrica', 'slug' => 'rastreador-moto-eletrica', 'vehicle_type' => 'moto-eletrica', 'category' => 'veiculos', 'icon' => '🛵',
     'description' => 'Sistema de localização para moto elétrica.', 'price_monthly' => 29.90, 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Sistema de localização', 'Discreto e compacto', 'Evita furtos']] + $outros,
    ['name' => 'Monitoramento de Pessoas', 'slug' => 'monitoramento-de-pessoas', 'vehicle_type' => 'pessoas', 'category' => 'pessoas', 'icon' => '👵',
     'description' => 'Idosos e pessoas com Alzheimer.', 'price_monthly' => 24.90, 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Localização via tag', 'Acompanhamento diário', 'Fácil de usar', 'Controle pelo celular']] + $outros,
    ['name' => 'Monitoramento Infantil', 'slug' => 'monitoramento-infantil', 'vehicle_type' => 'infantil', 'category' => 'pessoas', 'icon' => '🧒',
     'description' => 'Via mochila ou acessórios em calçados.', 'price_monthly' => 24.90, 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Localização da criança', 'Instalação em mochila ou calçados', 'Tranquilidade para os pais', 'Controle pelo celular']] + $outros,
    ['name' => 'Monitoramento de Pets', 'slug' => 'monitoramento-de-pets', 'vehicle_type' => 'pets', 'category' => 'pets', 'icon' => '🐶',
     'description' => 'Cachorros, gatos e animais de qualquer porte.', 'price_monthly' => 24.90, 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Localização do pet', 'Instalado na coleira', 'Leve e resistente', 'Evita perdas e fugas']] + $outros,
    ['name' => 'Monitoramento de Objetos', 'slug' => 'monitoramento-de-objetos', 'vehicle_type' => 'objetos', 'category' => 'objetos', 'icon' => '🎒',
     'description' => 'Compacto como uma moeda — escondido em qualquer objeto.', 'price_monthly' => 24.90, 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Bolsas, ferramentas e maquinários', 'Materiais de construção e cargas', 'Evita furtos e perdas', 'Acompanhamento pelo celular']] + $outros,
];

foreach ($plans as $i => &$p) {
    $p['price_fiber_client'] = $fiber($p['price_monthly']);
    $p['sort_order'] = $i;
}
unset($p);
return $plans;
