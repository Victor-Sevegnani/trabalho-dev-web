<?php
require_once __DIR__ . '/helpers.php';
$tituloPagina = isset($tituloPagina) ? $tituloPagina : 'APAD Rio do Sul';
$menuAtivo = isset($menuAtivo) ? $menuAtivo : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo limpar($tituloPagina); ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="topo">
    <div class="container topo-conteudo">
        <a href="/index.php" class="logo">
            🐾 APAD Rio do Sul
        </a>

        <button class="btn-menu" type="button" onclick="abrirMenu()">Menu</button>

        <nav class="menu" id="menuPrincipal">
            <a href="/index.php" class="<?php echo $menuAtivo == 'home' ? 'ativo' : ''; ?>">Início</a>
            <a href="/adocao.php" class="<?php echo $menuAtivo == 'adocao' ? 'ativo' : ''; ?>">Adotar</a>
            <a href="/como-ajudar.php" class="<?php echo $menuAtivo == 'ajudar' ? 'ativo' : ''; ?>">Como Ajudar</a>
            <a href="/voluntariado.php" class="<?php echo $menuAtivo == 'voluntario' ? 'ativo' : ''; ?>">Lar Temporário</a>
            <a href="/resgate.php" class="<?php echo $menuAtivo == 'resgate' ? 'ativo' : ''; ?>">Pedir Resgate</a>
            <a href="/admin/index.php" class="link-admin">Área Voluntários</a>
        </nav>
    </div>
</header>

<?php if (isset($_SESSION['msg'])): ?>
    <div class="container" style="margin-top: 15px;">
        <div class="alerta <?php echo limpar($_SESSION['msg_tipo'] ?? 'sucesso'); ?>">
            <?php
            echo limpar($_SESSION['msg']);
            unset($_SESSION['msg'], $_SESSION['msg_tipo']);
            ?>
        </div>
    </div>
<?php endif; ?>
