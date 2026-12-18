<?php
/**
 * Planos iniciais do OctorLink Tracker.
 *
 * Condições comerciais informadas pela OctorLink (18/12/2026), para todos os planos:
 *   - cliente sem fibra OctorLink: R$ 60,00/mês + instalação R$ 100,00;
 *   - cliente com fibra OctorLink ativa: R$ 50,00/mês + instalação R$ 50,00.
 * As demais modalidades entram com o mesmo valor inicial (R$ 60,00 / R$ 50,00 com fibra),
 * a pedido da OctorLink, para ajuste posterior em Preços e Condições Comerciais.
 * Benefícios: só os confirmados (bloqueio remoto, cerca eletrônica, telemetria,
 * câmeras e controle de combustível ficam de fora até confirmação técnica).
 *
 * Depois da instalação, tudo é editado pelo painel: valores e condições em
 * "Preços e Condições Comerciais"; nome, descrição e benefícios em "Planos".
 */
$confirmado = [
    'price_monthly' => 60.00, 'price_fiber_client' => 50.00,
    'install_fee' => 100.00, 'install_fee_fiber' => 50.00,
    'fiber_conditions' => 'Para clientes com internet fibra OctorLink ativa.',
    'comodato_text' => 'Equipamento em comodato, conforme contrato.',
    'status' => 'published',
];
// Demais modalidades: mesmo valor inicial (R$ 60,00 / R$ 50,00 com fibra), a ajustar no
// painel (instalação R$ 100,00; R$ 50,00 com fibra).
$aguardando = [
    'price_monthly' => 60.00, 'price_fiber_client' => 50.00,
    'install_fee' => 100.00, 'install_fee_fiber' => 50.00,
    'fiber_conditions' => 'Para clientes com internet fibra OctorLink ativa.', 'comodato_text' => '',
    'status' => 'published',
];

$plans = [
    ['name' => 'Moto', 'slug' => 'rastreador-para-moto', 'vehicle_type' => 'moto', 'category' => 'veiculos', 'icon' => '🏍️',
     'description' => 'Para as motos de entrega e aplicativo que rodam em Eunápolis todo dia.', 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Localização em tempo real', 'Acompanhamento pelo aplicativo']] + $confirmado,
    ['name' => 'Carro', 'slug' => 'rastreador-para-carro', 'vehicle_type' => 'carro', 'category' => 'veiculos', 'icon' => '🚙',
     'description' => 'Para carros de passeio circulando pela BR-101 (norte–sul).', 'badge' => 'Mais procurado', 'is_featured' => 1,
     'benefits' => ['Localização em tempo real', 'Histórico de rotas e paradas', 'Acompanhamento pelo aplicativo']] + $confirmado,
    ['name' => 'Linha Pesada', 'slug' => 'rastreador-linha-pesada', 'vehicle_type' => 'linha-pesada', 'category' => 'veiculos', 'icon' => '🚚',
     'description' => 'Para caminhões de carga em trânsito no eixo da BR-101 (norte–sul) e BR-367 (acesso a Porto Seguro e ao litoral).', 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Localização em tempo real']] + $confirmado,
    ['name' => 'Bicicleta Elétrica', 'slug' => 'rastreador-bicicleta-eletrica', 'vehicle_type' => 'bike-eletrica', 'category' => 'veiculos', 'icon' => '🚲',
     'description' => 'Sistema de localização para bike elétrica.', 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Sistema de localização', 'Discreto e compacto', 'Evita furtos']] + $aguardando,
    ['name' => 'Moto Elétrica', 'slug' => 'rastreador-moto-eletrica', 'vehicle_type' => 'moto-eletrica', 'category' => 'veiculos', 'icon' => '🛵',
     'description' => 'Sistema de localização para moto elétrica.', 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Sistema de localização', 'Discreto e compacto', 'Evita furtos']] + $aguardando,
    ['name' => 'Monitoramento de Pessoas', 'slug' => 'monitoramento-de-pessoas', 'vehicle_type' => 'pessoas', 'category' => 'pessoas', 'icon' => '👵',
     'description' => 'Idosos e pessoas com Alzheimer.', 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Localização via tag', 'Acompanhamento diário', 'Fácil de usar', 'Controle pelo celular']] + $aguardando,
    ['name' => 'Monitoramento Infantil', 'slug' => 'monitoramento-infantil', 'vehicle_type' => 'infantil', 'category' => 'pessoas', 'icon' => '🧒',
     'description' => 'Via mochila ou acessórios em calçados.', 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Localização da criança', 'Instalação em mochila ou calçados', 'Tranquilidade para os pais', 'Controle pelo celular']] + $aguardando,
    ['name' => 'Monitoramento de Pets', 'slug' => 'monitoramento-de-pets', 'vehicle_type' => 'pets', 'category' => 'pets', 'icon' => '🐶',
     'description' => 'Cachorros, gatos e animais de qualquer porte.', 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Localização do pet', 'Instalado na coleira', 'Leve e resistente', 'Evita perdas e fugas']] + $aguardando,
    ['name' => 'Monitoramento de Objetos', 'slug' => 'monitoramento-de-objetos', 'vehicle_type' => 'objetos', 'category' => 'objetos', 'icon' => '🎒',
     'description' => 'Compacto como uma moeda — escondido em qualquer objeto.', 'badge' => '', 'is_featured' => 0,
     'benefits' => ['Bolsas, ferramentas e maquinários', 'Materiais de construção e cargas', 'Evita furtos e perdas', 'Acompanhamento pelo celular']] + $aguardando,
];

foreach ($plans as $i => &$p) {
    $p['sort_order'] = $i;
}
unset($p);
return $plans;
