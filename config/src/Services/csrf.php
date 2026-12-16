<?php

declare(strict_types=1);

/**
 * Inicia uma sessão com configurações básicas de segurança.
 */
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    if (session_status() !== PHP_SESSION_NONE) {
        throw new RuntimeException('Não foi possível iniciar a sessão.');
    }

    $isHttps = (
        isset($_SERVER['HTTPS'])
        && $_SERVER['HTTPS'] !== ''
        && strtolower((string) $_SERVER['HTTPS']) !== 'off'
    ) || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'httponly' => true,
        'secure' => $isHttps,
        'samesite' => 'Lax',
        'path' => '/',
    ]);

    if (!session_start()) {
        throw new RuntimeException('Não foi possível iniciar a sessão.');
    }
}

/**
 * Cria ou recupera o token CSRF da sessão atual.
 */
function getCsrfToken(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        throw new RuntimeException('A sessão precisa estar ativa para gerar o token CSRF.');
    }

    if (
        !isset($_SESSION['csrf_token'])
        || !is_string($_SESSION['csrf_token'])
        || $_SESSION['csrf_token'] === ''
    ) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Verifica se o token recebido corresponde ao token guardado na sessão.
 */
function isValidCsrfToken(?string $submittedToken): bool
{
    if (
        session_status() !== PHP_SESSION_ACTIVE
        || !isset($_SESSION['csrf_token'])
        || !is_string($_SESSION['csrf_token'])
        || !is_string($submittedToken)
        || $submittedToken === ''
    ) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $submittedToken);
}
