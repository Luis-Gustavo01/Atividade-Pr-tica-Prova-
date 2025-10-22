<?php
session_start();
require_once 'usuarios.php'; 

$erro_login = '';
$email_preenchido = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $senha_digitada = $_POST['senha'] ?? '';
    $email_preenchido = $email;
    $usuario_encontrado = null;

    $usuarios = carregar_usuarios();
    
    foreach ($usuarios as $user) {
        if ($user['email'] === $email) {
            if (password_verify($senha_digitada, $user['senha'])) {
                $usuario_encontrado = $user;
                break;
            }
        }
    }

    if (!$usuario_encontrado) {
        $erro_login = "E-mail ou senha incorretos. Verifique suas credenciais.";
    }
    
    if (empty($erro_login)) {
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_info'] = [
            'nome_completo' => $usuario_encontrado['nome_completo'],
            'username' => $usuario_encontrado['username'],
            'email' => $usuario_encontrado['email']
        ];
        
        header('Location: feed.php');
        exit;
    }
}

$sucesso_cadastro = $_SESSION['cadastro_sucesso'] ?? null;
unset($_SESSION['cadastro_sucesso']); 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clone X - Login</title> 
    
    <style>
        body {
            height: 100vh;
            background-color: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            font-family: Georgia;
            box-sizing: border-box;
        }

        #tela-central-login {
            padding: 2rem 2.5rem;
            max-width: 400px;
            width: 100%;
            background-color: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        #tela-central-login button {
            background-color: #000;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-right: 15px;
        }
        
        #tela-central-login a {
            color: #000;
            text-decoration: none;
        }
        
        #tela-central-login input[type="email"], 
        #tela-central-login input[type="password"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        #tela-central-login label {
            display: block;
            margin-bottom: 5px;
        }

        * {
            box-sizing: border-box;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>

<div id="tela-central-login">
    <h2>Login</h2>
    
    <?php 
    if ($sucesso_cadastro) {
        echo '<div style="color: green; background-color: #e0ffe0; padding: 10px; border-radius: 5px; margin-bottom: 15px;">';
        echo $sucesso_cadastro;
        echo '</div>';
    }
    if (!empty($erro_login)) {
        echo '<div style="color: red; background-color: #ffe0e0; padding: 10px; border-radius: 5px; margin-bottom: 15px;">';
        echo $erro_login;
        echo '</div>';
    }
    ?>

    <form method="POST" action="index.php">
        
        <div style="margin-bottom: 15px;">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($email_preenchido); ?>">
        </div>

        <div style="margin-bottom: 25px;">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
        </div>

        <button type="submit">
            Entrar
        </button>
        <a href="cadastro.php">Cadastre-se</a>
    </form>
</div>

</body>
</html>