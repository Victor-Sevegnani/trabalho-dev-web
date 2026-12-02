<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
verificarLogin();

$pdo = conectar();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $status = $_POST['status'] ?? 'pendente';
    if ($id > 0) {
        $pdo->prepare('UPDATE voluntarios SET status = :status WHERE id = :id')
            ->execute(array(':status' => $status, ':id' => $id));
        $_SESSION['msg'] = 'Voluntário atualizado.';
        $_SESSION['msg_tipo'] = 'sucesso';
        header('Location: /admin/voluntarios.php');
        exit;
    }
}

$voluntarios = $pdo->query('SELECT * FROM voluntarios ORDER BY criado_em DESC')->fetchAll();

$tituloPagina = 'Voluntários - Admin APAD';
$adminAtivo = 'voluntarios';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/admin_nav.php';
?>

<section class="secao">
    <div class="container">
        <h2 style="margin-bottom: 15px;">Voluntários e Lares Temporários</h2>
        <div class="tabela-caixa">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Bairro</th>
                        <th>Ajuda</th>
                        <th>Disponibilidade</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($voluntarios as $v): ?>
                        <tr>
                            <td><?php echo limpar($v['nome']); ?><br><small><?php echo limpar($v['telefone']); ?></small></td>
                            <td><?php echo limpar($v['cidade']); ?> - <?php echo limpar($v['bairro']); ?></td>
                            <td><?php echo nomeAjuda($v['tipo_ajuda']); ?></td>
                            <td><?php echo limpar($v['disponibilidade']); ?></td>
                            <td>
                                <form method="POST" style="display:flex; gap:5px;">
                                    <input type="hidden" name="id" value="<?php echo (int)$v['id']; ?>">
                                    <select name="status" style="padding:4px;">
                                        <option value="pendente" <?php echo $v['status'] == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                                        <option value="ativo" <?php echo $v['status'] == 'ativo' ? 'selected' : ''; ?>>Ativo</option>
                                        <option value="inativo" <?php echo $v['status'] == 'inativo' ? 'selected' : ''; ?>>Inativo</option>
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
