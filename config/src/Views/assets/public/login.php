<?php
require_once __DIR__ . '/../../../Services/csrf.php';

startSecureSession();
$csrfToken = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sign in to your account securely.">
    <link rel="stylesheet" href="../css/all.css">
    <link rel="icon" href="./img/Cartoon-Lâmpada-PNG.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bitter:wght@100&display=swap" rel="stylesheet">
    <title>Sign in to your account</title>
</head>
<body>
    <div class="div-container">
        <div class="div-contact-box">
            <div class="div-left"></div>

            <div class="div-right">
                <div class="title-login">
                    <h2>Login</h2>
                </div>

                <form action="../../../Controllers/login.php" method="POST">
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <input
                        type="email"
                        name="email"
                        class="div-field"
                        placeholder="Email address"
                        aria-label="Email address"
                        autocomplete="email"
                        required
                    >

                    <div class="div-paragraph">
                        <a href="../api/forgot.php" class="_97w4">Forgot password?</a>
                    </div>

                    <input
                        type="password"
                        name="password"
                        class="div-field"
                        placeholder="Password"
                        aria-label="Password"
                        autocomplete="current-password"
                        required
                    >

                    <button type="submit" class="btn div-success" name="submit">
                        Log in
                    </button>

                    <div class="divider-text">
                        <span></span>
                        <p>Or sign in with</p>
                        <span></span>
                    </div>

                    <div class="sign-google-apple">
                        <div>
                            <button type="button" class="btn div-succ" aria-label="Sign in with Google">
                                <img src="../image/google.png" alt="" class="img-google">
                                <span>Google</span>
                            </button>
                        </div>

                        <div>
                            <button type="button" class="btn div-succ" aria-label="Sign in with Apple">
                                <img src="../image/apple.png" alt="" class="img-google">
                                <span>Apple</span>
                            </button>
                        </div>
                    </div>

                    <?php if (isset($_GET['erro'])): ?>
                        <?php if ($_GET['erro'] == 1): ?>
                            <p class="paragraph" role="alert">Incorrect email or password. Please try again.</p>
                        <?php elseif ($_GET['erro'] == 2): ?>
                            <p class="paragraph" role="alert">Password update failed. Please try again.</p>
                        <?php elseif ($_GET['erro'] == 3): ?>
                            <p class="paragraph" role="status">Email sent successfully.</p>
                        <?php endif; ?>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
