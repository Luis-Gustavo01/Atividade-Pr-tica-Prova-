<?php
define('POSTS_FILE', 'dados_posts.json');

function carregar_posts() {
    if (file_exists(POSTS_FILE)) {
        $json = file_get_contents(POSTS_FILE);
        return json_decode($json, true) ?: [];
    }
    return [];
}

function salvar_posts($posts) {
    $json = json_encode($posts, JSON_PRETTY_PRINT);
    return file_put_contents(POSTS_FILE, $json);
}

function adicionar_post($novo_post) {
    $posts = carregar_posts();
    
    $novo_post['id'] = uniqid();
    $novo_post['curtidas'] = 0;
    $novo_post['data'] = date('Y-m-d H:i:s');
    
    array_unshift($posts, $novo_post);
    
    return salvar_posts($posts);
}

function curtir_post($post_id) {
    $posts = carregar_posts();
    
    foreach ($posts as $key => $post) {
        if ($post['id'] === $post_id) {
            $posts[$key]['curtidas']++;
            salvar_posts($posts);
            return true;
        }
    }
    return false;
}

function excluir_post($post_id, $username_logado) {
    $posts = carregar_posts();
    $posts_atualizados = [];
    $excluido = false;

    foreach ($posts as $post) {
        if ($post['id'] === $post_id && $post['usuario_username'] === $username_logado) {
            $excluido = true;
        } else {
            $posts_atualizados[] = $post;
        }
    }

    if ($excluido) {
        return salvar_posts($posts_atualizados);
    }
    return false;
}
?>