-- Versão 2.3: links do aplicativo de rastreamento no rodapé (editáveis em WhatsApp e links).
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('app_android_url', 'https://play.google.com/store/apps/details?id=br.com.rs.painel', NOW()) ON DUPLICATE KEY UPDATE setting_key = setting_key;
INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('app_ios_url', '', NOW()) ON DUPLICATE KEY UPDATE setting_key = setting_key;
