<?php
session_start();
require_once 'usuarios.php'; 

$erros = [];
$dados_preenchidos = [
    'nome' => '', 
    'username' => '', 
    'email' => '', 
    'data_nasc' => '', 
    'genero' => ''
];
$sucesso = false;

function sanitizar($dado) {
    return filter_var(trim($dado), FILTER_SANITIZE_SPECIAL_CHARS);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nome = sanitizar($_POST['nome'] ?? '');
    $username = sanitizar($_POST['username'] ?? '');
    $email = sanitizar($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmacao_senha = $_POST['confirmacao_senha'] ?? '';
    $data_nasc = sanitizar($_POST['data_nasc'] ?? '');
    $genero = sanitizar($_POST['genero'] ?? '');

    $dados_preenchidos = [
        'nome' => $nome, 
        'username' => $username, 
        'email' => $email, 
        'data_nasc' => $data_nasc, 
        'genero' => $genero
    ];

    if (empty($nome) || empty($username) || empty($email) || empty($senha) || empty($confirmacao_senha) || empty($data_nasc) || empty($genero)) {
        $erros[] = "Todos os campos obrigatórios devem ser preenchidos.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "O e-mail fornecido não é válido.";
    }

    if (strlen($senha) < 6) {
        $erros[] = "A senha deve ter no mínimo 6 caracteres.";
    } elseif (!preg_match('/[A-Z]/', $senha)) {
        $erros[] = "A senha deve conter pelo menos 1 letra maiúscula.";
    } elseif (!preg_match('/[0-9]/', $senha)) {
        $erros[] = "A senha deve conter pelo menos 1 número.";
    }

    if ($senha !== $confirmacao_senha) {
        $erros[] = "A senha e a confirmação de senha não coincidem.";
    }
    
    if (!empty($data_nasc)) {
        $data_objeto = DateTime::createFromFormat('Y-m-d', $data_nasc);
        if (!$data_objeto || $data_objeto->format('Y-m-d') !== $data_nasc || $data_objeto > new DateTime()) {
            $erros[] = "A data de nascimento não é válida.";
        }
    }

    $generos_validos = ['Feminino', 'Masculino', 'Outro'];
    if (!in_array($genero, $generos_validos)) {
        $erros[] = "O gênero selecionado não é válido.";
    }
    
    $usuarios = carregar_usuarios();
    foreach ($usuarios as $u) {
        if ($u['email'] === $email) {
            $erros[] = "Este e-mail já está cadastrado.";
        }
        if ($u['username'] === $username) {
            $erros[] = "Nome de usuário já em uso.";
        }
    }
    
    if (empty($erros)) {
        $novo_usuario = [
            'nome_completo' => $nome,
            'username' => $username,
            'email' => $email,
            'senha' => $senha,
            'data_nasc' => $data_nasc,
            'genero' => $genero
        ];
        
        if (adicionar_usuario($novo_usuario)) {
            $_SESSION['cadastro_sucesso'] = "Cadastro realizado com sucesso! Faça login com seu e-mail e senha.";
            header('Location: index.php');
            exit;
        } else {
            $erros[] = "Erro ao salvar o usuário. Tente novamente.";
        }
    } 
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clone X - Cadastro</title> 
    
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

        #tela-central-cadastro {
            padding: 2rem 2.5rem;
            max-width: 600px;
            width: 100%;
            background-color: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        #tela-central-cadastro input:not([type="radio"]), 
        #tela-central-cadastro select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            margin-top: 5px;
        }

        #tela-central-cadastro label {
            display: block;
            margin-bottom: 5px;
        }

        #tela-central-cadastro button {
            background-color: #000;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-right: 15px; 
        }
        
        #tela-central-cadastro a {
            color: #000;
            text-decoration: none;
        }

        * {
            box-sizing: border-box;
        }
    </style>
</head>
<body>

<div id="tela-central-cadastro">
    <h2>Cadastro de Usuário</h2>

    <?php 
    if (!empty($erros)) {
        echo '<div style="color: red; background-color: #ffe0e0; padding: 10px; border-radius: 5px; margin-bottom: 15px;">';
        foreach ($erros as $erro) {
            echo "<p>{$erro}</p>";
        }
        echo '</div>';
    }
    ?>

    <form method="POST" action="cadastro.php">
        
        <div style="margin-bottom: 15px;">
            <label for="nome">Nome Completo:</label>
            <input type="text" id="nome" name="nome" required 
                   value="<?php echo htmlspecialchars($dados_preenchidos['nome']); ?>">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="username">Nome de Usuário:</label>
            <input type="text" id="username" name="username" required 
                   value="<?php echo htmlspecialchars($dados_preenchidos['username']); ?>">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required 
                   value="<?php echo htmlspecialchars($dados_preenchidos['email']); ?>">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="confirmacao_senha">Confirmação de Senha:</label>
            <input type="password" id="confirmacao_senha" name="confirmacao_senha" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="data_nasc">Data de Nascimento:</label>
            <input type="date" id="data_nasc" name="data_nasc" required 
                   value="<?php echo htmlspecialchars($dados_preenchidos['data_nasc']); ?>">
        </div>

        <div style="margin-bottom: 25px;">
            <label for="genero">Gênero:</label>
            <select id="genero" name="genero" required>
                <option value="">Selecione...</option>
                <option value="Feminino" <?php echo ($dados_preenchidos['genero'] === 'Feminino') ? 'selected' : ''; ?>>Feminino</option>
                <option value="Masculino" <?php echo ($dados_preenchidos['genero'] === 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                <option value="Outro" <?php echo ($dados_preenchidos['genero'] === 'Outro') ? 'selected' : ''; ?>>Outro</option>
            </select>
        </div>

        <button type="submit">
            Cadastrar
        </button>
        <a href="index.php">Já tenho conta</a>
    </form>
</div>

</body>
</html>