-- Versão 2.5: reativa as modalidades que uma versão de teste da atualização 008 deixou
-- desativadas e sem nenhum valor. Não define nem altera preços: sem preço cadastrado,
-- o site mostra "Consulte condições" até o administrador publicar os valores no painel.
UPDATE plans SET status = 'published', updated_at = NOW() WHERE status = 'inactive' AND price_monthly IS NULL AND price_fiber_client IS NULL AND price_promo IS NULL AND fiber_conditions = '' AND slug IN ('rastreador-linha-pesada', 'rastreador-bicicleta-eletrica', 'rastreador-moto-eletrica', 'monitoramento-de-pessoas', 'monitoramento-infantil', 'monitoramento-de-pets', 'monitoramento-de-objetos');
