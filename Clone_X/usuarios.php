<?php
define('USUARIOS_FILE', 'dados_usuarios.json');

function carregar_usuarios() {
    if (file_exists(USUARIOS_FILE)) {
        $json = file_get_contents(USUARIOS_FILE);
        return json_decode($json, true) ?: [];
    }
    return [];
}

function salvar_usuarios($usuarios) {
    $json = json_encode($usuarios, JSON_PRETTY_PRINT);
    return file_put_contents(USUARIOS_FILE, $json);
}

function adicionar_usuario($novo_usuario) {
    $usuarios = carregar_usuarios();
    
    $novo_usuario['id'] = uniqid(); 
    
    $novo_usuario['senha'] = password_hash($novo_usuario['senha'], PASSWORD_DEFAULT);
    
    $usuarios[] = $novo_usuario;
    return salvar_usuarios($usuarios);
}
?>