<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
session_destroy();
session_start();
$_SESSION['msg'] = 'Você saiu do sistema.';
$_SESSION['msg_tipo'] = 'info';
header('Location: /admin/login.php');
exit;
