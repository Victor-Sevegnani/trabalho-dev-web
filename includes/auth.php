<?php
require_once __DIR__ . '/helpers.php';
require_once dirname(__DIR__) . '/config/database.php';

function estaLogado() {
    return isset($_SESSION['usuario_id']);
}

function verificarLogin() {
    if (!estaLogado()) {
        $_SESSION['msg'] = 'Faça login para acessar a área de voluntários.';
        $_SESSION['msg_tipo'] = 'aviso';
        header('Location: /admin/login.php');
        exit;
    }
}
