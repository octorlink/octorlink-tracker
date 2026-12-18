<?php
/**
 * OctorLink Tracker - arquivo de configuração.
 *
 * 1. Copie este arquivo para "config.php" na mesma pasta.
 * 2. Preencha os dados do banco MySQL criado no painel da hospedagem.
 * 3. Nunca envie o config.php para repositórios públicos.
 */
return [
    // Endereço público do site, sem barra no final.
    'base_url' => 'https://octorlinktracker.com',

    // Banco de dados MySQL / MariaDB
    'db' => [
        'host'     => 'localhost',
        'port'     => 3306,
        'name'     => 'NOME_DO_BANCO',
        'user'     => 'USUARIO_DO_BANCO',
        'password' => 'SENHA_DO_BANCO',
    ],

    // production = esconde erros do visitante | development = mostra erros
    'env' => 'production',

    // Fuso horário usado nos relatórios
    'timezone' => 'America/Bahia',

    // Chave secreta usada para anonimizar IPs no bloqueio de login.
    // Gere uma sequência aleatória longa (ex.: 64 caracteres).
    'app_key' => 'TROQUE-ESTA-CHAVE-POR-UMA-SEQUENCIA-ALEATORIA-LONGA',

    // Forçar HTTPS (redireciona http -> https). Deixe true em produção.
    'force_https' => true,

    // Painel: minutos de inatividade até a sessão expirar
    'session_timeout_minutes' => 60,

    // Tamanho máximo de upload de imagens (MB)
    'max_upload_mb' => 5,
];
