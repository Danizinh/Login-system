<?php

declare(strict_types=1);

require_once __DIR__ . '/../Services/csrf.php';
require_once __DIR__ . '/../Services/connection.php';
require_once __DIR__ . '/../DAO/Username.php';

startSecureSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$csrfToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
    ? $_POST['csrf_token']
    : null;

if (!isValidCsrfToken($csrfToken)) {
    http_response_code(403);
    exit('Solicitação inválida. Atualize a página e tente novamente.');
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if (!is_string($email) || !is_string($password) || $password === '') {
    header('Location: ../Views/assets/public/login.php?erro=1');
    exit;
}

try {
    $database = new Database();
    $usernameDAO = new UsernameDAO($database->getConnection());
    $user = $usernameDAO->findByEmail($email);

    if (
        $user === null
        || $user->getPass() === null
        || !password_verify($password, $user->getPass())
        || $user->isActive() !== '1'
    ) {
        header('Location: ../Views/assets/public/login.php?erro=1');
        exit;
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user->getId();
    $_SESSION['name'] = $user->getName();
    $_SESSION['last_name'] = $user->getlastName();
    $_SESSION['email'] = $user->getEmail();

    $usernameDAO->updateLastLogin((int) $user->getId());

    // O token é renovado após a autenticação.
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    header('Location: ../Views/assets/public/login.php?sucesso=1');
    exit;
} catch (Throwable $exception) {
    error_log('[Login] ' . $exception->getMessage());
    http_response_code(500);
    exit('Não foi possível concluir o login. Tente novamente mais tarde.');
}
