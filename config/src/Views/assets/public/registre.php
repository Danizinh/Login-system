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
    <meta name="description" content="Create a new account.">
    <link rel="stylesheet" href="../css/all.css">
    <link rel="icon" href="./img/Cartoon-Lâmpada-PNG.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bitter:wght@100&display=swap" rel="stylesheet">
    <script src="../js/pass.js" defer></script>
    <title>Create an account</title>
</head>
<body>
    <div class="div-container">
        <div class="div-contact-box">
            <div class="div-left"></div>

            <div class="div-right">
                <div class="title-subtitle">
                    <h2>Create an account</h2>
                    <h3>Already have an account? <a href="login.php">Sign in</a></h3>
                </div>

                <form action="../../../Controllers/register.php" method="POST">
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <div class="field-name-last">
                        <div class="field-name">
                            <input
                                type="text"
                                name="name"
                                class="div-field"
                                placeholder="First name"
                                aria-label="First name"
                                autocomplete="given-name"
                                required
                            >
                        </div>

                        <div class="field-last-name">
                            <input
                                type="text"
                                name="last_name"
                                id="last_name"
                                class="div-field"
                                placeholder="Last name"
                                aria-label="Last name"
                                autocomplete="family-name"
                                required
                            >
                        </div>
                    </div>

                    <div class="all-input">
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="div-field"
                            placeholder="Email address"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="all-input">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="div-field"
                            placeholder="Enter your password"
                            autocomplete="new-password"
                            minlength="6"
                            maxlength="12"
                            aria-label="Password"
                            onkeyup="forcedVerification();"
                            required
                        >
                        <span id="password-status"></span>
                    </div>

                    <div class="all-input">
                        <input
                            type="password"
                            name="password_confirmation"
                            id="confirmation"
                            class="div-field"
                            placeholder="Confirm your password"
                            autocomplete="new-password"
                            aria-label="Confirm password"
                            required
                        >
                    </div>

                    <div class="terms-box">
                        <input type="checkbox" id="accept-terms" name="accept_terms" required>
                        <label for="accept-terms">
                            I have read and agree to the
                            <a href="/terms.php" target="_blank" rel="noopener noreferrer">Terms of Service</a>
                            and
                            <a href="/privacy.php" target="_blank" rel="noopener noreferrer">Privacy Policy</a>.
                        </label>
                    </div>

                    <button type="submit" class="btn div-success" name="submit">
                        Create account
                    </button>

                    <div class="divider-text">
                        <span></span>
                        <p>Or sign up with</p>
                        <span></span>
                    </div>

                    <div class="sign-google-apple">
                        <div>
                            <button type="button" class="btn div-succ" aria-label="Sign up with Google">
                                <img src="../image/google.png" alt="" class="img-google">
                                <span>Google</span>
                            </button>
                        </div>

                        <div>
                            <button type="button" class="btn div-succ" aria-label="Sign up with Apple">
                                <img src="../image/apple.png" alt="" class="img-google">
                                <span>Apple</span>
                            </button>
                        </div>
                    </div>

                    <div class="div-paragraph">
                        <?php if (isset($_GET['erro']) && $_GET['erro'] == 4): ?>
                            <p class="paragraph" role="alert">
                                This email address is already registered. Please try another one.
                            </p>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
