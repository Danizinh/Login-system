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

$name = trim((string) ($_POST['name'] ?? ''));
$lastName = trim((string) ($_POST['last_name'] ?? ''));
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';
$passwordConfirmation = $_POST['password_confirmation'] ?? '';
$acceptedTerms = isset($_POST['accept_terms']);

if (
    $name === ''
    || $lastName === ''
    || !is_string($email)
    || !is_string($password)
    || !is_string($passwordConfirmation)
    || $password === ''
    || strlen($password) < 6
    || strlen($password) > 12
    || $password !== $passwordConfirmation
    || !$acceptedTerms
) {
    header('Location: ../Views/assets/public/registre.php?erro=1');
    exit;
}

try {
    $database = new Database();
    $usernameDAO = new UsernameDAO($database->getConnection());

    if ($usernameDAO->findByEmail($email) !== null) {
        header('Location: ../Views/assets/public/registre.php?erro=4');
        exit;
    }

    $now = date('Y-m-d H:i:s');

    $user = new Username(
        null,
        $name,
        $lastName,
        $email,
        null,
        'user',
        '1',
        null,
        null,
        $now,
        $now
    );

    // O DAO já aplica password_hash(). Enviamos a senha original uma única vez.
    $usernameDAO->create($user, $password);

    header('Location: ../Views/assets/public/login.php?cadastro=1');
    exit;
} catch (Throwable $exception) {
    error_log('[Registration] ' . $exception->getMessage());
    http_response_code(500);
    exit('Não foi possível concluir o cadastro. Tente novamente mais tarde.');
}
