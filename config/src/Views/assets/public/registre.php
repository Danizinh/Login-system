<?php
require_once __DIR__ . '/../../../Services/csrf.php';
startSecureSession();
$csrfToken = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="../css/all.css">
    <link rel="icon" href="./img/Cartoon-Lâmpada-PNG.png">
    <link href="https://fonts.googleapis.com/css2?family=Bitter:wght@100&display=swap" rel="stylesheet">
    <meta name="description"
        content="Bem-vindos(a). Faça seu registration para conferir as grandes novidade obtidas esse semestre.">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0">
    <script src="../js/pass.js" defer></script>
    <title>Create an Account</title>
</head> 
<body>
    <div class="div-container">
        <div class="div-contact-box">
            <div class="div-left">
            </div>
            <div class="div-right">
                <div class="title-subtitle">
<h2>
                    Create an account
                </h2>
                <h3>Already have an account? <a href="../public/login.php">Sign in</a></h3>
                </div>
                
                <form action="../../../Controllers/register.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
                    
                <div class="field-name-last">
                <div class="field-name">
                        <label for="name"></label>
                        <input type="text" name="name" class="div-field" required placeholder="Name">
                    </div>
                    <div class="field-last-name">
                        <label for="name"></label>
                        <input type="text" name="last_name" id="last_name" class="div-field" required
                            placeholder="Last Name">

                    </div>
                </div>
                    <div class="all-input">
                        <label for="email"></label>
                        <input type="email" name="email" class="div-field" placeholder="Email" required>
                    </div>
                    <div class="all-input">
                        <label></label>
                        <input type="password" name="password" id="password" required autocomplete="new-password" minlength="6" maxlength="12"
                            onKeyUp="forcedVerification();" class="div-field" placeholder="Enter your password" />
                        <span id="password-status"></span>
                    </div>

                    <div class="all-input">
                        <label for=""></label for="">
                        <input type="password" name="password_confirmation" id="confirmation" required autocomplete="new-password" class="div-field"
                            placeholder="Confirm your password" required>
                    </div>                    
                    <div class="terms-box">
                    <input type="checkbox" id="accept-terms" name="accept_terms" required>
                    <label for="accept-terms">
                        Eu li e aceito os <a href="/terms.php" target="_blank" rel="noopener noreferrer">Termos de Uso</a> e a <a href="/privacy.php" target="_blank" rel="noopener noreferrer">Política de Privacidade</a>.
                    </label>
                    </div>
                    
                    <button type="submit" class="btn div-success" name="submit">Create Account</button>
                        <div class="divider-text">
                        <span></span>
                        <p>Or register with</p>
                        <span></span>
                        </div>

                     <div class="sign-google-apple"> 
                        <div>
                            <button type="submit" class="btn div-succ" name="submit">
                            <img src="../image/google.png" alt="Google" class="img-google">
                            <span>Google</span>
                            </button> </div>
                             <div>
                            <button type="submit" class="btn div-succ" name="submit">
                            <img src="../image/apple.png" alt="Apple" class="img-google">
                            <span>Apple</span>
                            </button> </div>

                     </div>
                    <div class="div-paragraph">
                        <?php
                        if (isset($_GET["erro"])) {
                            if ($_GET["erro"] == 4) {
                                echo '<p class="paragraph" style="color: red !important; display: flex;
                            justify-content: center;">Email já cadastrado ! Tente novamante!</p>';
                            }
                        }
                        ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>