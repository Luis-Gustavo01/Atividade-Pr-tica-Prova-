<?php
session_start();
require_once 'posts.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$user_info = $_SESSION['user_info'];
$nome_usuario = $user_info['nome_completo'] ?? "Usuário Desconhecido";
$arroba_usuario = "@" . ($user_info['username'] ?? "default_user");
$username_logado = $user_info['username'] ?? '';

$imagem_perfil_padrao = 'img/Imagem1.jpg'; 

$mensagem_erro = '';
$mensagem_sucesso = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'criar_post') {
        $conteudo = trim($_POST['conteudo'] ?? '');
        
        if (empty($conteudo)) {
            $mensagem_erro = "O campo de post não pode estar vazio.";
        } else {
            $novo_post_data = [
                'usuario_nome' => $nome_usuario,
                'usuario_arroba' => $arroba_usuario,
                'usuario_username' => $username_logado,
                'conteudo' => $conteudo,
                'imagem_perfil' => $imagem_perfil_padrao
            ];
            
            if (adicionar_post($novo_post_data)) {
                header('Location: feed.php');
                exit;
            } else {
                $mensagem_erro = "Erro ao salvar o post.";
            }
        }
    } 
    
    elseif ($acao === 'curtir') {
        $post_id = $_POST['post_id'] ?? '';
        
        if (curtir_post($post_id)) {
            header('Location: feed.php');
            exit;
        } else {
            $mensagem_erro = "Erro ao curtir post. Tente novamente.";
        }
    }
    
    elseif ($acao === 'excluir') {
        $post_id = $_POST['post_id'] ?? '';
        
        if (excluir_post($post_id, $username_logado)) {
            header('Location: feed.php');
            exit;
        } else {
            $mensagem_erro = "Erro ao excluir o post ou você não tem permissão.";
        }
    }
}

$posts = carregar_posts();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clone X - Feed</title>
    <link rel="stylesheet" href="style/style.css"> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    
    <style>
        .post-header {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 0.5rem;
        }
        
        .delete-form {
            margin-left: auto;
            display: flex;
            align-items: center;
        }
        
        .delete-form button {
            background: none;
            border: none;
            cursor: pointer;
            color: #777 !important;
            padding: 0;
            margin: 0;
            font-size: 1.2em;
        }
    </style>
</head>
<body>
<header>
    <nav id="navbar">
        <div id="navbar-inner">
            <ul>
                <li class="item-menu">
                    <a href="feed.php"><span class="icon"><i class="bi bi-house" title="Home"></i></span></a>
                </li>
                <li class="item-menu">
                    <a href="Pesquisa"><span class="icon"><i class="bi bi-search" title="Pesquisa"></i></span></a>
                </li>
                <li class="item-menu">
                    <a href="Adicionar-Post"><span class="icon"><i class="bi bi-plus-circle-fill" title="Adicionar Post"></i></span></a>
                </li>
                <li class="item-menu">
                    <a href="Perfil"><span class="icon"><i class="bi bi-person-circle" title="Perfil"></i></span></a>
                </li>
                <li class="item-menu">
                    <a href="logout.php"><span class="icon"><i class="bi bi-box-arrow-right" title="Logout"></i></span></a>
                </li>
            </ul>
        </div>
    </nav>
</header>

<div id="tela-central">
    <div id="perfil">
        <img src="<?php echo $imagem_perfil_padrao; ?>" alt="Imagem de perfil">
        <div id="perfil-info">
            <h3><?php echo htmlspecialchars($nome_usuario); ?></h3>
            <p><?php echo htmlspecialchars($arroba_usuario); ?></p>
        </div>
        <button><a href="#">Editar Perfil</a></button>
    </div>

    <?php if ($mensagem_erro): ?>
        <div style="color: red; background-color: #ffe0e0; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            <?php echo $mensagem_erro; ?>
        </div>
    <?php elseif (isset($_SESSION['post_sucesso'])): ?>
        <div style="color: green; background-color: #e0ffe0; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            <?php echo $_SESSION['post_sucesso']; unset($_SESSION['post_sucesso']); ?>
        </div>
    <?php endif; ?>

    <form id="new_post" method="POST" action="feed.php">
        <input type="hidden" name="acao" value="criar_post">
        <textarea name="conteudo" placeholder="Quais são as novidades?" required></textarea>
        <button type="submit">Postar</button>
    </form>

    <div id="posts">
        <?php if (empty($posts)): ?>
            <p style="text-align: center; margin-top: 50px;">Nenhum post encontrado. Seja o primeiro a postar!</p>
        <?php endif; ?>

        <?php foreach ($posts as $post): ?>
            <div class="post">
                <div class="post-header">
                    <img src="<?php echo htmlspecialchars($post['imagem_perfil'] ?? $imagem_perfil_padrao); ?>" alt="Imagem de perfil da postagem"> 
                    <div class="post-info">
                        <h3><?php echo htmlspecialchars($post['usuario_nome']); ?></h3>
                        <p class="arroba"><?php echo htmlspecialchars($post['usuario_arroba']); ?></p>
                    </div>
                    
                    <?php if (($post['usuario_username'] ?? '') === $username_logado): ?>
                        <form method="POST" action="feed.php" onsubmit="return confirm('Tem certeza que deseja excluir este post?');" 
                              class="delete-form">
                            <input type="hidden" name="acao" value="excluir">
                            <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                            <button type="submit">
                                <i class="bi bi-trash"></i> 
                            </button>
                        </form>
                    <?php endif; ?>

                </div>
                <p class="postagem"><?php echo nl2br(htmlspecialchars($post['conteudo'])); ?></p>
                <div class="reacoes">
                    <form method="POST" action="feed.php" style="display: inline-block; margin-right: 15px;">
                        <input type="hidden" name="acao" value="curtir">
                        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                        <button type="submit" id="coracao" style="background: none; border: none; cursor: pointer; color: red;">
                            <i class="bi bi-heart-fill"></i>
                        </button>
                    </form>
                    
                    <p class="reacao" style="display: inline-block; margin-left: 5px;"><?php echo $post['curtidas']; ?> curtidas</p>
                    
                    <button><i class="bi bi-chat"></i></button>
                    <p class="reacao">0 comentários</p> 
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>