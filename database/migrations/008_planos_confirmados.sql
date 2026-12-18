-- Versão 2.5 (correção): condições comerciais confirmadas pela OctorLink.
-- Carro e moto: R$ 60,00 sem fibra / R$ 50,00 com fibra OctorLink ativa; instalação R$ 100,00 / grátis.
-- SEGURO para sites já instalados: cada valor só é trocado se ainda for o valor
-- antigo de fábrica. Preço ou condição alterado à mão no painel não é tocado.
UPDATE plans SET price_monthly = 60.00, updated_at = NOW() WHERE slug = 'rastreador-para-moto' AND price_monthly = 39.90;
UPDATE plans SET price_fiber_client = 50.00, updated_at = NOW() WHERE slug = 'rastreador-para-moto' AND price_fiber_client = 29.90;
UPDATE plans SET price_monthly = 60.00, updated_at = NOW() WHERE slug = 'rastreador-para-carro' AND price_monthly = 49.90;
UPDATE plans SET price_fiber_client = 50.00, updated_at = NOW() WHERE slug = 'rastreador-para-carro' AND price_fiber_client = 39.90;
UPDATE plans SET install_fee = 100.00 WHERE slug IN ('rastreador-para-moto', 'rastreador-para-carro') AND install_fee IS NULL;
UPDATE plans SET install_fee_fiber = 0.00 WHERE slug IN ('rastreador-para-moto', 'rastreador-para-carro') AND install_fee_fiber IS NULL;

-- Modalidades sem confirmação comercial: desativadas e sem preço (só se ainda estiverem com os valores de fábrica)
UPDATE plans SET status = 'inactive', price_monthly = NULL, price_fiber_client = NULL, fiber_conditions = '', comodato_text = '', install_fee = NULL, install_fee_fiber = NULL, updated_at = NOW() WHERE slug = 'rastreador-linha-pesada' AND price_monthly = 59.90 AND price_fiber_client = 49.90;
UPDATE plans SET status = 'inactive', price_monthly = NULL, price_fiber_client = NULL, fiber_conditions = '', updated_at = NOW() WHERE slug = 'rastreador-bicicleta-eletrica' AND price_monthly = 24.90 AND price_fiber_client = 14.90;
UPDATE plans SET status = 'inactive', price_monthly = NULL, price_fiber_client = NULL, fiber_conditions = '', updated_at = NOW() WHERE slug = 'rastreador-moto-eletrica' AND price_monthly = 29.90 AND price_fiber_client = 19.90;
UPDATE plans SET status = 'inactive', price_monthly = NULL, price_fiber_client = NULL, fiber_conditions = '', updated_at = NOW() WHERE slug = 'monitoramento-de-pessoas' AND price_monthly = 24.90 AND price_fiber_client = 14.90;
UPDATE plans SET status = 'inactive', price_monthly = NULL, price_fiber_client = NULL, fiber_conditions = '', updated_at = NOW() WHERE slug = 'monitoramento-infantil' AND price_monthly = 24.90 AND price_fiber_client = 14.90;
UPDATE plans SET status = 'inactive', price_monthly = NULL, price_fiber_client = NULL, fiber_conditions = '', updated_at = NOW() WHERE slug = 'monitoramento-de-pets' AND price_monthly = 24.90 AND price_fiber_client = 14.90;
UPDATE plans SET status = 'inactive', price_monthly = NULL, price_fiber_client = NULL, fiber_conditions = '', updated_at = NOW() WHERE slug = 'monitoramento-de-objetos' AND price_monthly = 24.90 AND price_fiber_client = 14.90;

-- Benefícios sem confirmação técnica saem dos cards (só os textos de fábrica)
DELETE FROM plan_benefits WHERE text IN ('Bloqueio remoto', 'Cercas eletrônicas', 'Controle de combustível', 'Telemetria e câmeras') AND plan_id IN (SELECT id FROM plans WHERE slug IN ('rastreador-para-moto', 'rastreador-para-carro', 'rastreador-linha-pesada'));
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT p.id, 'Acompanhamento pelo aplicativo', 90 FROM plans p WHERE p.slug IN ('rastreador-para-moto', 'rastreador-para-carro') AND NOT EXISTS (SELECT 1 FROM (SELECT plan_id, text FROM plan_benefits) b WHERE b.plan_id = p.id AND b.text = 'Acompanhamento pelo aplicativo');

-- Textos que citavam modalidades e recursos não confirmados (só se ainda forem os de fábrica)
UPDATE content_blocks SET value = 'Rastreamento para carro e moto, com instalação feita pela equipe da OctorLink. Cliente de internet fibra OctorLink tem mensalidade menor e instalação {instalacao_fibra}.' WHERE block_key = 'plans.subtitle' AND value = 'Rastreamento para carro, moto, linha pesada, veículos elétricos, pessoas, pets e objetos. Cliente de internet fibra OctorLink tem mensalidade menor em todos os planos.';
UPDATE content_blocks SET value = '' WHERE block_key = 'plans.callout2_text' AND value = 'Qualquer veículo com bloqueio remoto, para mais segurança.';
UPDATE content_blocks SET value = '' WHERE block_key = 'plans.callout2_label' AND value = 'Qualquer veículo com bloqueio';
UPDATE content_blocks SET label = 'Segundo quadro: título. Preencha título e valor para exibir' WHERE block_key = 'plans.callout2_title';
INSERT INTO audit_log (user_id, action, entity, entity_id, summary) VALUES (NULL, 'update', 'pricing', NULL, 'Atualização 008: carro e moto R$ 60/R$ 50; demais modalidades desativadas');
