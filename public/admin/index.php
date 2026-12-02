<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
verificarLogin();

$pdo = conectar();
$disp = $pdo->query("SELECT COUNT(*) FROM animais WHERE status = 'disponivel'")->fetchColumn();
$adoc = $pdo->query("SELECT COUNT(*) FROM solicitacoes_adocao WHERE status = 'pendente'")->fetchColumn();
$vol = $pdo->query("SELECT COUNT(*) FROM voluntarios WHERE status = 'pendente'")->fetchColumn();
$res = $pdo->query("SELECT COUNT(*) FROM pedidos_resgate WHERE status IN ('aberto', 'em_atendimento')")->fetchColumn();

$ultimas = $pdo->query(
    "SELECT s.*, a.nome AS animal_nome
     FROM solicitacoes_adocao s
     JOIN animais a ON a.id = s.animal_id
     ORDER BY s.criado_em DESC LIMIT 5"
)->fetchAll();

$tituloPagina = 'Painel Admin - APAD';
$adminAtivo = 'dashboard';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/admin_nav.php';
?>

<section class="secao">
    <div class="container">
        <div class="titulo-secao">
            <h2>Painel Administrativo</h2>
            <a href="/admin/animais.php?acao=novo" class="btn btn-verde">+ Novo Animal</a>
        </div>

        <div class="numeros" style="margin-bottom: 25px; grid-template-columns: repeat(4, 1fr);">
            <div class="numero-box">
                <strong><?php echo (int)$disp; ?></strong>
                <span>Animais Disponíveis</span>
            </div>
            <div class="numero-box">
                <strong><?php echo (int)$adoc; ?></strong>
                <span>Adoções Pendentes</span>
            </div>
            <div class="numero-box">
                <strong><?php echo (int)$vol; ?></strong>
                <span>Voluntários Pendentes</span>
            </div>
            <div class="numero-box">
                <strong><?php echo (int)$res; ?></strong>
                <span>Resgates Abertos</span>
            </div>
        </div>

        <h3 style="margin-bottom: 10px;">Últimas Solicitações de Adoção</h3>
        <div class="tabela-caixa">
            <table>
                <thead>
                    <tr>
                        <th>Animal</th>
                        <th>Interessado</th>
                        <th>Bairro</th>
                        <th>Status</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($ultimas) == 0): ?>
                        <tr><td colspan="5">Nenhuma solicitação encontrada.</td></tr>
                    <?php else: ?>
                        <?php foreach ($ultimas as $u): ?>
                            <tr>
                                <td><?php echo limpar($u['animal_nome']); ?></td>
                                <td><?php echo limpar($u['nome_adotante']); ?> (<?php echo limpar($u['telefone']); ?>)</td>
                                <td><?php echo limpar($u['cidade']); ?> - <?php echo limpar($u['bairro']); ?></td>
                                <td><?php echo limpar($u['status']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($u['criado_em'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
