-- Versão 2.4: link do aplicativo OctorLink Tracker na App Store (só preenche se ainda estiver vazio).
UPDATE settings SET setting_value = 'https://apps.apple.com/br/app/octorlink-tracker/id6761153144', updated_at = NOW() WHERE setting_key = 'app_ios_url' AND (setting_value = '' OR setting_value IS NULL);
