<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
verificarLogin();

$pdo = conectar();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $status = $_POST['status'] ?? 'aberto';
    if ($id > 0) {
        $pdo->prepare('UPDATE pedidos_resgate SET status = :status WHERE id = :id')
            ->execute(array(':status' => $status, ':id' => $id));
        $_SESSION['msg'] = 'Pedido de resgate atualizado.';
        $_SESSION['msg_tipo'] = 'sucesso';
        header('Location: /admin/resgates.php');
        exit;
    }
}

$resgates = $pdo->query('SELECT * FROM pedidos_resgate ORDER BY criado_em DESC')->fetchAll();

$tituloPagina = 'Resgates - Admin APAD';
$adminAtivo = 'resgates';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/admin_nav.php';
?>

<section class="secao">
    <div class="container">
        <h2 style="margin-bottom: 15px;">Pedidos de Resgate</h2>
        <div class="tabela-caixa">
            <table>
                <thead>
                    <tr>
                        <th>Solicitante</th>
                        <th>Local</th>
                        <th>Descrição</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resgates as $r): ?>
                        <tr>
                            <td><?php echo limpar($r['nome_solicitante']); ?><br><small><?php echo limpar($r['telefone']); ?></small></td>
                            <td><?php echo limpar($r['endereco_ocorrencia']); ?><br><small><?php echo limpar($r['bairro']); ?></small></td>
                            <td><span class="tag vermelho"><?php echo strtoupper(limpar($r['urgencia'])); ?></span> <?php echo limpar($r['descricao_situacao']); ?></td>
                            <td>
                                <form method="POST" style="display:flex; gap:5px;">
                                    <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                                    <select name="status" style="padding:4px;">
                                        <option value="aberto" <?php echo $r['status'] == 'aberto' ? 'selected' : ''; ?>>Aberto</option>
                                        <option value="em_atendimento" <?php echo $r['status'] == 'em_atendimento' ? 'selected' : ''; ?>>Em Atendimento</option>
                                        <option value="resolvido" <?php echo $r['status'] == 'resolvido' ? 'selected' : ''; ?>>Resolvido</option>
                                        <option value="arquivado" <?php echo $r['status'] == 'arquivado' ? 'selected' : ''; ?>>Arquivado</option>
                                    </select>
                                    <button type="submit" class="btn btn-pequeno btn-verde">Salvar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
