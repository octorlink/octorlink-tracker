-- Versão 2.5: as modalidades além de carro e moto voltam ao site com o valor inicial de
-- R$ 60,00 (R$ 50,00 com fibra), para ajuste no painel.
-- Só age nos planos que a primeira versão da atualização 008 deixou desativados e sem nenhum
-- valor (não mexe em plano que tenha preço ou condição cadastrada depois).
UPDATE plans SET status = 'published', price_monthly = 60.00, price_fiber_client = 50.00, fiber_conditions = 'Para clientes com internet fibra OctorLink ativa.', updated_at = NOW() WHERE status = 'inactive' AND price_monthly IS NULL AND price_fiber_client IS NULL AND price_promo IS NULL AND fiber_conditions = '' AND slug IN ('rastreador-linha-pesada', 'rastreador-bicicleta-eletrica', 'rastreador-moto-eletrica', 'monitoramento-de-pessoas', 'monitoramento-infantil', 'monitoramento-de-pets', 'monitoramento-de-objetos');
UPDATE plans SET install_fee = 100.00, install_fee_fiber = 50.00, comodato_text = 'Equipamento em comodato, conforme contrato.' WHERE slug = 'rastreador-linha-pesada' AND install_fee IS NULL AND install_fee_fiber IS NULL AND comodato_text = '';
UPDATE plans SET install_fee = 100.00, install_fee_fiber = 50.00 WHERE install_fee IS NULL AND install_fee_fiber IS NULL AND slug IN ('rastreador-bicicleta-eletrica', 'rastreador-moto-eletrica', 'monitoramento-de-pessoas', 'monitoramento-infantil', 'monitoramento-de-pets', 'monitoramento-de-objetos');
UPDATE plans SET install_fee_fiber = 50.00 WHERE install_fee_fiber = 0.00 AND install_free = 0 AND slug IN ('rastreador-para-moto', 'rastreador-para-carro', 'rastreador-linha-pesada');
