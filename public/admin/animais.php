<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
verificarLogin();

$pdo = conectar();
$acao = $_GET['acao'] ?? 'listar';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($acao == 'excluir' && $id > 0) {
    $stmt = $pdo->prepare('DELETE FROM animais WHERE id = :id');
    $stmt->execute(array(':id' => $id));
    $_SESSION['msg'] = 'Animal excluído.';
    $_SESSION['msg_tipo'] = 'sucesso';
    header('Location: /admin/animais.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $editId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $nome = trim($_POST['nome'] ?? '');
    $especie = $_POST['especie'] ?? 'cachorro';
    $raca = trim($_POST['raca'] ?? 'SRD');
    $sexo = $_POST['sexo'] ?? 'macho';
    $porte = $_POST['porte'] ?? 'medio';
    $idade = trim($_POST['idade_aproximada'] ?? '');
    $cor = trim($_POST['cor'] ?? '');
    $bairro = trim($_POST['lar_temporario_bairro'] ?? 'Centro - Rio do Sul');
    $fotoUrl = trim($_POST['foto_url'] ?? '');
    $status = $_POST['status'] ?? 'disponivel';
    $historia = trim($_POST['historia'] ?? '');
    $castrado = isset($_POST['castrado']) ? 'true' : 'false';
    $vacinado = isset($_POST['vacinado']) ? 'true' : 'false';
    $vermifugado = isset($_POST['vermifugado']) ? 'true' : 'false';

    if (isset($_FILES['foto_arquivo']) && $_FILES['foto_arquivo']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['foto_arquivo']['name'], PATHINFO_EXTENSION));
        if ($ext == 'jpg' || $ext == 'jpeg' || $ext == 'png' || $ext == 'webp') {
            $nomeArquivo = uniqid('pet_') . '.' . $ext;
            $destino = dirname(__DIR__) . '/uploads/' . $nomeArquivo;
            if (move_uploaded_file($_FILES['foto_arquivo']['tmp_name'], $destino)) {
                $fotoUrl = '/uploads/' . $nomeArquivo;
            }
        }
    }

    if ($nome == '' || $idade == '' || $historia == '') {
        $_SESSION['msg'] = 'Preencha nome, idade e história.';
        $_SESSION['msg_tipo'] = 'erro';
    } elseif ($editId > 0) {
        $sql = 'UPDATE animais SET nome=:nome, especie=:especie, raca=:raca, sexo=:sexo, porte=:porte,
                idade_aproximada=:idade, cor=:cor, castrado=:castrado, vacinado=:vacinado, vermifugado=:vermifugado,
                historia=:historia, lar_temporario_bairro=:bairro, foto_url=:foto, status=:status, atualizado_em=CURRENT_TIMESTAMP
                WHERE id=:id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ':nome' => $nome, ':especie' => $especie, ':raca' => $raca, ':sexo' => $sexo,
            ':porte' => $porte, ':idade' => $idade, ':cor' => $cor, ':castrado' => $castrado,
            ':vacinado' => $vacinado, ':vermifugado' => $vermifugado, ':historia' => $historia,
            ':bairro' => $bairro, ':foto' => $fotoUrl != '' ? $fotoUrl : null, ':status' => $status, ':id' => $editId
        ));
        $_SESSION['msg'] = 'Animal atualizado!';
        $_SESSION['msg_tipo'] = 'sucesso';
        header('Location: /admin/animais.php');
        exit;
    } else {
        $sql = 'INSERT INTO animais (nome, especie, raca, sexo, porte, idade_aproximada, cor, castrado, vacinado, vermifugado, historia, lar_temporario_bairro, foto_url, status)
                VALUES (:nome, :especie, :raca, :sexo, :porte, :idade, :cor, :castrado, :vacinado, :vermifugado, :historia, :bairro, :foto, :status)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ':nome' => $nome, ':especie' => $especie, ':raca' => $raca, ':sexo' => $sexo,
            ':porte' => $porte, ':idade' => $idade, ':cor' => $cor, ':castrado' => $castrado,
            ':vacinado' => $vacinado, ':vermifugado' => $vermifugado, ':historia' => $historia,
            ':bairro' => $bairro, ':foto' => $fotoUrl != '' ? $fotoUrl : null, ':status' => $status
        ));
        $_SESSION['msg'] = 'Animal cadastrado!';
        $_SESSION['msg_tipo'] = 'sucesso';
        header('Location: /admin/animais.php');
        exit;
    }
}

$animalEdit = null;
if ($acao == 'editar' && $id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM animais WHERE id = :id');
    $stmt->execute(array(':id' => $id));
    $animalEdit = $stmt->fetch();
}

$animais = $pdo->query('SELECT * FROM animais ORDER BY criado_em DESC')->fetchAll();

$tituloPagina = 'Animais - Admin APAD';
$adminAtivo = 'animais';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/admin_nav.php';
?>

<section class="secao">
    <div class="container">
        <div class="titulo-secao">
            <h2>Gerenciar Animais</h2>
            <?php if ($acao == 'listar'): ?>
                <a href="/admin/animais.php?acao=novo" class="btn btn-verde">+ Novo Animal</a>
            <?php else: ?>
                <a href="/admin/animais.php" class="btn btn-borda">Voltar</a>
            <?php endif; ?>
        </div>

        <?php if ($acao == 'novo' || ($acao == 'editar' && $animalEdit)): ?>
            <div class="caixa">
                <h3 style="margin-bottom: 12px;"><?php echo $animalEdit ? 'Editar Animal' : 'Cadastrar Animal'; ?></h3>
                <form method="POST" enctype="multipart/form-data">
                    <?php if ($animalEdit): ?>
                        <input type="hidden" name="id" value="<?php echo (int)$animalEdit['id']; ?>">
                    <?php endif; ?>
                    <div class="grade-2">
                        <div class="campo">
                            <label>Nome *</label>
                            <input type="text" name="nome" value="<?php echo limpar($animalEdit['nome'] ?? ''); ?>" required>
                        </div>
                        <div class="campo">
                            <label>Espécie *</label>
                            <select name="especie">
                                <option value="cachorro" <?php echo ($animalEdit['especie'] ?? '') == 'cachorro' ? 'selected' : ''; ?>>Cachorro</option>
                                <option value="gato" <?php echo ($animalEdit['especie'] ?? '') == 'gato' ? 'selected' : ''; ?>>Gato</option>
                                <option value="outro" <?php echo ($animalEdit['especie'] ?? '') == 'outro' ? 'selected' : ''; ?>>Outro</option>
                            </select>
                        </div>
                        <div class="campo">
                            <label>Raça</label>
                            <input type="text" name="raca" value="<?php echo limpar($animalEdit['raca'] ?? 'SRD'); ?>">
                        </div>
                        <div class="campo">
                            <label>Sexo *</label>
                            <select name="sexo">
                                <option value="macho" <?php echo ($animalEdit['sexo'] ?? '') == 'macho' ? 'selected' : ''; ?>>Macho</option>
                                <option value="femea" <?php echo ($animalEdit['sexo'] ?? '') == 'femea' ? 'selected' : ''; ?>>Fêmea</option>
                            </select>
                        </div>
                        <div class="campo">
                            <label>Porte *</label>
                            <select name="porte">
                                <option value="pequeno" <?php echo ($animalEdit['porte'] ?? '') == 'pequeno' ? 'selected' : ''; ?>>Pequeno</option>
                                <option value="medio" <?php echo ($animalEdit['porte'] ?? '') == 'medio' ? 'selected' : ''; ?>>Médio</option>
                                <option value="grande" <?php echo ($animalEdit['porte'] ?? '') == 'grande' ? 'selected' : ''; ?>>Grande</option>
                            </select>
                        </div>
                        <div class="campo">
                            <label>Idade *</label>
                            <input type="text" name="idade_aproximada" value="<?php echo limpar($animalEdit['idade_aproximada'] ?? ''); ?>" required>
                        </div>
                        <div class="campo">
                            <label>Cor</label>
                            <input type="text" name="cor" value="<?php echo limpar($animalEdit['cor'] ?? ''); ?>">
                        </div>
                        <div class="campo">
                            <label>Bairro do Lar Temporário</label>
                            <input type="text" name="lar_temporario_bairro" value="<?php echo limpar($animalEdit['lar_temporario_bairro'] ?? 'Centro - Rio do Sul'); ?>">
                        </div>
                        <div class="campo">
                            <label>Status *</label>
                            <select name="status">
                                <option value="disponivel" <?php echo ($animalEdit['status'] ?? '') == 'disponivel' ? 'selected' : ''; ?>>Disponível</option>
                                <option value="em_processo" <?php echo ($animalEdit['status'] ?? '') == 'em_processo' ? 'selected' : ''; ?>>Em Processo</option>
                                <option value="em_tratamento" <?php echo ($animalEdit['status'] ?? '') == 'em_tratamento' ? 'selected' : ''; ?>>Em Tratamento</option>
                                <option value="adotado" <?php echo ($animalEdit['status'] ?? '') == 'adotado' ? 'selected' : ''; ?>>Adotado</option>
                            </select>
                        </div>
                        <div class="campo">
                            <label>URL da Foto</label>
                            <input type="text" name="foto_url" value="<?php echo limpar($animalEdit['foto_url'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="campo">
                        <label>Ou enviar foto do computador</label>
                        <input type="file" name="foto_arquivo" accept="image/*">
                    </div>

                    <div class="campo">
                        <label><input type="checkbox" name="castrado" style="width:auto;" <?php echo !empty($animalEdit['castrado']) ? 'checked' : ''; ?>> Castrado</label>
                        <label><input type="checkbox" name="vacinado" style="width:auto;" <?php echo !empty($animalEdit['vacinado']) ? 'checked' : ''; ?>> Vacinado</label>
                        <label><input type="checkbox" name="vermifugado" style="width:auto;" <?php echo !empty($animalEdit['vermifugado']) ? 'checked' : ''; ?>> Vermifugado</label>
                    </div>

                    <div class="campo">
                        <label>História *</label>
                        <textarea name="historia" rows="4" required><?php echo limpar($animalEdit['historia'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-verde">Salvar</button>
                </form>
            </div>
        <?php else: ?>
            <div class="tabela-caixa">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Espécie / Porte</th>
                            <th>Bairro</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($animais as $a): ?>
                            <tr>
                                <td><strong><?php echo limpar($a['nome']); ?></strong> (<?php echo limpar($a['idade_aproximada']); ?>)</td>
                                <td><?php echo nomeEspecie($a['especie']); ?> - <?php echo nomePorte($a['porte']); ?></td>
                                <td><?php echo limpar($a['lar_temporario_bairro']); ?></td>
                                <td><span class="tag <?php echo corStatus($a['status']); ?>"><?php echo textoStatus($a['status']); ?></span></td>
                                <td>
                                    <a href="/admin/animais.php?acao=editar&id=<?php echo (int)$a['id']; ?>" class="btn btn-pequeno btn-borda">Editar</a>
                                    <a href="/admin/animais.php?acao=excluir&id=<?php echo (int)$a['id']; ?>" class="btn btn-pequeno btn-vermelho" onclick="return confirm('Excluir este animal?')">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
