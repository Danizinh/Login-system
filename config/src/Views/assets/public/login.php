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
    <meta name="description" content="Bem-vindos(a). Faça login para conferir as grandes novidade obtidas esse semestre.">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0">
    <title>Sign in to your accounts</title>
</head>
<body>
    <div class="div-container">
        <div class="div-contact-box">
            <div class="div-left">
            </div>
            <div class="div-right">
        <div class="title-login">
        <h2>
        Login
        </h2>
                </div>
                <form action="../../../Controllers/login.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
                    <input type="email" name="email" required autocomplete="email" class="div-field" placeholder="email@email.com">
                    <div class="div-paragraph">
                        <a href="../api/forgot.php" class="_97w4">forget password?</a>
                       
                    </div>
                    <input type="password" name="password" required autocomplete="current-password" class="div-field" placeholder="*********">
                    <button type="submit" class="btn div-success" name="submit">Log in</button>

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

                    <?php
                    if (isset($_GET["erro"])) {
                        if ($_GET["erro"] == 1) {
                            echo '<p class="paragraph" style="color: red !important;">email ou senha incorretos, tente novamente!</p>';
                        }
                        if ($_GET["erro"] == 2) {
                            echo '<p class="paragraph" style="color: red !important;">Troca de senha falhou, tente novamente!</p>';
                        }
                        if ($_GET["erro"] == 3) {
                            echo '<p class="paragraph" style="color: green !important;">Email enviado com sucesso!</p>';
                        }
                    }

                    ?>
                    
                </form>
            </div>
        </div>
    </div>
</body>

</html>