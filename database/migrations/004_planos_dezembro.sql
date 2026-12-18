-- Versão 2.2: planos com ordem, descrições, benefícios e valores definidos pela OctorLink em 18/12/2026.
-- Cliente fibra: R$ 10,00 a menos (editável por plano no painel). Formulário de contato desligado (religa em Empresa e contato).
-- Aplicada pelo painel (Backup e atualização) ou por: php bin/migrate.php

UPDATE plans SET name = 'Moto', vehicle_type = 'moto', category = 'veiculos', icon = '🏍️', description = 'Para as motos de entrega e aplicativo que rodam em Eunápolis todo dia.', price_monthly = 39.90, badge = '', is_featured = 0, install_fee = 100.00, install_fee_fiber = 0.00, fiber_conditions = 'Para clientes com internet fibra OctorLink ativa.', comodato_text = 'Equipamento em comodato, conforme contrato.', price_fiber_client = 29.90, sort_order = 0, status = 'published', updated_at = NOW() WHERE slug = 'rastreador-para-moto';
DELETE FROM plan_benefits WHERE plan_id = (SELECT id FROM plans WHERE slug = 'rastreador-para-moto');
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Localização em tempo real', 0 FROM plans WHERE slug = 'rastreador-para-moto';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Bloqueio remoto', 1 FROM plans WHERE slug = 'rastreador-para-moto';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Cercas eletrônicas', 2 FROM plans WHERE slug = 'rastreador-para-moto';

UPDATE plans SET name = 'Carro', vehicle_type = 'carro', category = 'veiculos', icon = '🚙', description = 'Para carros de passeio circulando pela BR-101 (norte–sul).', price_monthly = 49.90, badge = 'Mais procurado', is_featured = 1, install_fee = 100.00, install_fee_fiber = 0.00, fiber_conditions = 'Para clientes com internet fibra OctorLink ativa.', comodato_text = 'Equipamento em comodato, conforme contrato.', price_fiber_client = 39.90, sort_order = 1, status = 'published', updated_at = NOW() WHERE slug = 'rastreador-para-carro';
DELETE FROM plan_benefits WHERE plan_id = (SELECT id FROM plans WHERE slug = 'rastreador-para-carro');
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Localização em tempo real', 0 FROM plans WHERE slug = 'rastreador-para-carro';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Bloqueio remoto', 1 FROM plans WHERE slug = 'rastreador-para-carro';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Cercas eletrônicas', 2 FROM plans WHERE slug = 'rastreador-para-carro';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Controle de combustível', 3 FROM plans WHERE slug = 'rastreador-para-carro';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Histórico de rotas e paradas', 4 FROM plans WHERE slug = 'rastreador-para-carro';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Telemetria e câmeras', 5 FROM plans WHERE slug = 'rastreador-para-carro';

UPDATE plans SET name = 'Linha Pesada', vehicle_type = 'linha-pesada', category = 'veiculos', icon = '🚚', description = 'Para caminhões de carga em trânsito no eixo da BR-101 (norte–sul) e BR-367 (acesso a Porto Seguro e ao litoral).', price_monthly = 59.90, badge = '', is_featured = 0, install_fee = 100.00, install_fee_fiber = 0.00, fiber_conditions = 'Para clientes com internet fibra OctorLink ativa.', comodato_text = 'Equipamento em comodato, conforme contrato.', price_fiber_client = 49.90, sort_order = 2, status = 'published', updated_at = NOW() WHERE slug = 'rastreador-linha-pesada';
DELETE FROM plan_benefits WHERE plan_id = (SELECT id FROM plans WHERE slug = 'rastreador-linha-pesada');
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Localização em tempo real', 0 FROM plans WHERE slug = 'rastreador-linha-pesada';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Bloqueio remoto', 1 FROM plans WHERE slug = 'rastreador-linha-pesada';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Controle de combustível', 2 FROM plans WHERE slug = 'rastreador-linha-pesada';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Telemetria e câmeras', 3 FROM plans WHERE slug = 'rastreador-linha-pesada';

UPDATE plans SET name = 'Bicicleta Elétrica', vehicle_type = 'bike-eletrica', category = 'veiculos', icon = '🚲', description = 'Sistema de localização para bike elétrica.', price_monthly = 24.90, badge = '', is_featured = 0, install_fee = NULL, install_fee_fiber = NULL, fiber_conditions = 'Para clientes com internet fibra OctorLink ativa.', comodato_text = '', price_fiber_client = 14.90, sort_order = 3, status = 'published', updated_at = NOW() WHERE slug = 'rastreador-bicicleta-eletrica';
DELETE FROM plan_benefits WHERE plan_id = (SELECT id FROM plans WHERE slug = 'rastreador-bicicleta-eletrica');
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Sistema de localização', 0 FROM plans WHERE slug = 'rastreador-bicicleta-eletrica';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Discreto e compacto', 1 FROM plans WHERE slug = 'rastreador-bicicleta-eletrica';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Evita furtos', 2 FROM plans WHERE slug = 'rastreador-bicicleta-eletrica';

UPDATE plans SET name = 'Moto Elétrica', vehicle_type = 'moto-eletrica', category = 'veiculos', icon = '🛵', description = 'Sistema de localização para moto elétrica.', price_monthly = 29.90, badge = '', is_featured = 0, install_fee = NULL, install_fee_fiber = NULL, fiber_conditions = 'Para clientes com internet fibra OctorLink ativa.', comodato_text = '', price_fiber_client = 19.90, sort_order = 4, status = 'published', updated_at = NOW() WHERE slug = 'rastreador-moto-eletrica';
DELETE FROM plan_benefits WHERE plan_id = (SELECT id FROM plans WHERE slug = 'rastreador-moto-eletrica');
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Sistema de localização', 0 FROM plans WHERE slug = 'rastreador-moto-eletrica';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Discreto e compacto', 1 FROM plans WHERE slug = 'rastreador-moto-eletrica';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Evita furtos', 2 FROM plans WHERE slug = 'rastreador-moto-eletrica';

UPDATE plans SET name = 'Monitoramento de Pessoas', vehicle_type = 'pessoas', category = 'pessoas', icon = '👵', description = 'Idosos e pessoas com Alzheimer.', price_monthly = 24.90, badge = '', is_featured = 0, install_fee = NULL, install_fee_fiber = NULL, fiber_conditions = 'Para clientes com internet fibra OctorLink ativa.', comodato_text = '', price_fiber_client = 14.90, sort_order = 5, status = 'published', updated_at = NOW() WHERE slug = 'monitoramento-de-pessoas';
DELETE FROM plan_benefits WHERE plan_id = (SELECT id FROM plans WHERE slug = 'monitoramento-de-pessoas');
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Localização via tag', 0 FROM plans WHERE slug = 'monitoramento-de-pessoas';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Acompanhamento diário', 1 FROM plans WHERE slug = 'monitoramento-de-pessoas';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Fácil de usar', 2 FROM plans WHERE slug = 'monitoramento-de-pessoas';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Controle pelo celular', 3 FROM plans WHERE slug = 'monitoramento-de-pessoas';

UPDATE plans SET name = 'Monitoramento Infantil', vehicle_type = 'infantil', category = 'pessoas', icon = '🧒', description = 'Via mochila ou acessórios em calçados.', price_monthly = 24.90, badge = '', is_featured = 0, install_fee = NULL, install_fee_fiber = NULL, fiber_conditions = 'Para clientes com internet fibra OctorLink ativa.', comodato_text = '', price_fiber_client = 14.90, sort_order = 6, status = 'published', updated_at = NOW() WHERE slug = 'monitoramento-infantil';
DELETE FROM plan_benefits WHERE plan_id = (SELECT id FROM plans WHERE slug = 'monitoramento-infantil');
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Localização da criança', 0 FROM plans WHERE slug = 'monitoramento-infantil';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Instalação em mochila ou calçados', 1 FROM plans WHERE slug = 'monitoramento-infantil';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Tranquilidade para os pais', 2 FROM plans WHERE slug = 'monitoramento-infantil';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Controle pelo celular', 3 FROM plans WHERE slug = 'monitoramento-infantil';

UPDATE plans SET name = 'Monitoramento de Pets', vehicle_type = 'pets', category = 'pets', icon = '🐶', description = 'Cachorros, gatos e animais de qualquer porte.', price_monthly = 24.90, badge = '', is_featured = 0, install_fee = NULL, install_fee_fiber = NULL, fiber_conditions = 'Para clientes com internet fibra OctorLink ativa.', comodato_text = '', price_fiber_client = 14.90, sort_order = 7, status = 'published', updated_at = NOW() WHERE slug = 'monitoramento-de-pets';
DELETE FROM plan_benefits WHERE plan_id = (SELECT id FROM plans WHERE slug = 'monitoramento-de-pets');
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Localização do pet', 0 FROM plans WHERE slug = 'monitoramento-de-pets';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Instalado na coleira', 1 FROM plans WHERE slug = 'monitoramento-de-pets';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Leve e resistente', 2 FROM plans WHERE slug = 'monitoramento-de-pets';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Evita perdas e fugas', 3 FROM plans WHERE slug = 'monitoramento-de-pets';

UPDATE plans SET name = 'Monitoramento de Objetos', vehicle_type = 'objetos', category = 'objetos', icon = '🎒', description = 'Compacto como uma moeda — escondido em qualquer objeto.', price_monthly = 24.90, badge = '', is_featured = 0, install_fee = NULL, install_fee_fiber = NULL, fiber_conditions = 'Para clientes com internet fibra OctorLink ativa.', comodato_text = '', price_fiber_client = 14.90, sort_order = 8, status = 'published', updated_at = NOW() WHERE slug = 'monitoramento-de-objetos';
DELETE FROM plan_benefits WHERE plan_id = (SELECT id FROM plans WHERE slug = 'monitoramento-de-objetos');
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Bolsas, ferramentas e maquinários', 0 FROM plans WHERE slug = 'monitoramento-de-objetos';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Materiais de construção e cargas', 1 FROM plans WHERE slug = 'monitoramento-de-objetos';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Evita furtos e perdas', 2 FROM plans WHERE slug = 'monitoramento-de-objetos';
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT id, 'Acompanhamento pelo celular', 3 FROM plans WHERE slug = 'monitoramento-de-objetos';

-- Textos com o preço de cliente fibra passam a dizer "a partir de"
UPDATE content_blocks SET value = REPLACE(value, 'paga {preco_fibra}/mês', 'paga a partir de {preco_fibra}/mês') WHERE value LIKE '%paga {preco_fibra}/mês%';
UPDATE banners SET subtitle = REPLACE(subtitle, 'paga {preco_fibra}/mês', 'paga a partir de {preco_fibra}/mês') WHERE subtitle LIKE '%paga {preco_fibra}/mês%';
UPDATE content_blocks SET value = 'Cliente fibra, a partir de' WHERE block_key = 'plans.callout_label' AND value = 'Cliente fibra OctorLink';

-- Formulário "Prefere que a gente entre em contato?" fora do site
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('lead_form_enabled', '0', NOW()) ON DUPLICATE KEY UPDATE setting_value = '0', updated_at = NOW();

-- Textos da seção de planos
UPDATE content_blocks SET value = 'Rastreamento para carro, moto, linha pesada, veículos elétricos, pessoas, pets e objetos. Cliente de internet fibra OctorLink tem mensalidade menor em todos os planos.' WHERE block_key = 'plans.subtitle' AND value = 'Rastreamento para carro, moto, linha pesada, veículos elétricos, pessoas, pets e objetos. No carro e na moto, cliente de internet fibra OctorLink tem mensalidade menor e instalação gratuita.';
UPDATE content_blocks SET value = 'Carro, moto e linha pesada: equipamento em comodato, conforme contrato. Instalação das demais categorias informada no atendimento. Condições confirmadas no momento da contratação.' WHERE block_key = 'plans.footnote' AND value = 'Carro e moto: equipamento em comodato, conforme contrato. Demais categorias: valores sob consulta. Condições confirmadas no momento da contratação.';
