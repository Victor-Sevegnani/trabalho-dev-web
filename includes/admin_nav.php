<?php
$adminAtivo = isset($adminAtivo) ? $adminAtivo : '';
?>
<div class="barra-admin">
    <div class="container barra-admin-conteudo">
        <div class="links-admin">
            <a href="/admin/index.php" class="<?php echo $adminAtivo == 'dashboard' ? 'ativo' : ''; ?>">Dashboard</a>
            <a href="/admin/animais.php" class="<?php echo $adminAtivo == 'animais' ? 'ativo' : ''; ?>">Animais</a>
            <a href="/admin/adocoes.php" class="<?php echo $adminAtivo == 'adocoes' ? 'ativo' : ''; ?>">Adoções</a>
            <a href="/admin/voluntarios.php" class="<?php echo $adminAtivo == 'voluntarios' ? 'ativo' : ''; ?>">Voluntários</a>
            <a href="/admin/resgates.php" class="<?php echo $adminAtivo == 'resgates' ? 'ativo' : ''; ?>">Resgates</a>
        </div>
        <div>
            <span>Voluntário: <strong><?php echo limpar($_SESSION['usuario_nome'] ?? ''); ?></strong></span>
            <a href="/admin/logout.php" class="btn-sair">Sair</a>
        </div>
    </div>
</div>
