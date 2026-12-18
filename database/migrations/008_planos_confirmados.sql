-- Versão 2.5: textos e benefícios. NÃO altera nenhum preço ou condição comercial:
-- valores são cadastrados e editados só pelo painel (Preços e Condições Comerciais).

-- Benefícios sem confirmação técnica saem dos cards (só os textos de fábrica)
DELETE FROM plan_benefits WHERE text IN ('Bloqueio remoto', 'Cercas eletrônicas', 'Controle de combustível', 'Telemetria e câmeras') AND plan_id IN (SELECT id FROM plans WHERE slug IN ('rastreador-para-moto', 'rastreador-para-carro', 'rastreador-linha-pesada'));
INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT p.id, 'Acompanhamento pelo aplicativo', 90 FROM plans p WHERE p.slug IN ('rastreador-para-moto', 'rastreador-para-carro') AND NOT EXISTS (SELECT 1 FROM (SELECT plan_id, text FROM plan_benefits) b WHERE b.plan_id = p.id AND b.text = 'Acompanhamento pelo aplicativo');

-- Textos que citavam recursos não confirmados ou "instalação grátis" (só se ainda forem os de fábrica)
UPDATE content_blocks SET value = 'Rastreamento para carro, moto e outras modalidades, com instalação feita pela equipe da OctorLink. Cliente de internet fibra OctorLink tem condições especiais.' WHERE block_key = 'plans.subtitle' AND value = 'Rastreamento para carro, moto, linha pesada, veículos elétricos, pessoas, pets e objetos. Cliente de internet fibra OctorLink tem mensalidade menor em todos os planos.';
UPDATE content_blocks SET value = '' WHERE block_key = 'plans.callout2_text' AND value = 'Qualquer veículo com bloqueio remoto, para mais segurança.';
UPDATE content_blocks SET value = '' WHERE block_key = 'plans.callout2_label' AND value = 'Qualquer veículo com bloqueio';
UPDATE content_blocks SET label = 'Segundo quadro: título. Preencha título e valor para exibir' WHERE block_key = 'plans.callout2_title';
UPDATE content_blocks SET value = 'Condição especial para quem tem a fibra OctorLink ativa: mensalidade menor e instalação {instalacao_fibra}.' WHERE block_key = 'plans.callout_text' AND value = 'Mensalidade menor e instalação {instalacao_fibra} para quem tem a fibra OctorLink ativa.';
UPDATE posts SET body = REPLACE(body, '<strong>Instalação {instalacao_fibra}</strong> do rastreador.', '<strong>Instalação {instalacao_fibra}</strong> para quem tem a fibra ativa.');
