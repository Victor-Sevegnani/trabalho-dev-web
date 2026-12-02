<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
verificarLogin();

$pdo = conectar();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $status = $_POST['status'] ?? 'pendente';
    $obs = trim($_POST['observacoes_admin'] ?? '');
    $animalId = isset($_POST['animal_id']) ? (int)$_POST['animal_id'] : 0;

    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE solicitacoes_adocao SET status = :status, observacoes_admin = :obs WHERE id = :id');
        $stmt->execute(array(':status' => $status, ':obs' => $obs, ':id' => $id));

        if ($status == 'aprovada' && $animalId > 0) {
            $pdo->prepare("UPDATE animais SET status = 'adotado' WHERE id = :aid")->execute(array(':aid' => $animalId));
        }

        $_SESSION['msg'] = 'Solicitação atualizada.';
        $_SESSION['msg_tipo'] = 'sucesso';
        header('Location: /admin/adocoes.php');
        exit;
    }
}

$lista = $pdo->query(
    "SELECT s.*, a.nome AS animal_nome
     FROM solicitacoes_adocao s
     JOIN animais a ON a.id = s.animal_id
     ORDER BY s.criado_em DESC"
)->fetchAll();

$tituloPagina = 'Adoções - Admin APAD';
$adminAtivo = 'adocoes';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/admin_nav.php';
?>

<section class="secao">
    <div class="container">
        <h2 style="margin-bottom: 15px;">Solicitações de Adoção</h2>
        <div class="tabela-caixa">
            <table>
                <thead>
                    <tr>
                        <th>Animal</th>
                        <th>Interessado</th>
                        <th>Motivo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($lista) == 0): ?>
                        <tr><td colspan="4">Nenhuma solicitação encontrada.</td></tr>
                    <?php else: ?>
                        <?php foreach ($lista as $s): ?>
                            <tr>
                                <td><strong><?php echo limpar($s['animal_nome']); ?></strong><br><small><?php echo date('d/m/Y', strtotime($s['criado_em'])); ?></small></td>
                                <td><?php echo limpar($s['nome_adotante']); ?><br><small><?php echo limpar($s['telefone']); ?> - <?php echo limpar($s['bairro']); ?></small></td>
                                <td><?php echo limpar($s['motivo']); ?></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>">
                                        <input type="hidden" name="animal_id" value="<?php echo (int)$s['animal_id']; ?>">
                                        <select name="status" style="padding:4px; margin-bottom:4px; width:100%;">
                                            <option value="pendente" <?php echo $s['status'] == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                                            <option value="em_analise" <?php echo $s['status'] == 'em_analise' ? 'selected' : ''; ?>>Em Análise</option>
                                            <option value="aprovada" <?php echo $s['status'] == 'aprovada' ? 'selected' : ''; ?>>Aprovada</option>
                                            <option value="recusada" <?php echo $s['status'] == 'recusada' ? 'selected' : ''; ?>>Recusada</option>
                                        </select>
                                        <input type="text" name="observacoes_admin" placeholder="Observação" value="<?php echo limpar($s['observacoes_admin'] ?? ''); ?>" style="padding:4px; margin-bottom:4px; width:100%;">
                                        <button type="submit" class="btn btn-pequeno btn-verde">Salvar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
