<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/helpers.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: /adocao.php');
    exit;
}

$pdo = conectar();
$stmt = $pdo->prepare('SELECT * FROM animais WHERE id = :id');
$stmt->execute(array(':id' => $id));
$animal = $stmt->fetch();

if (!$animal) {
    $_SESSION['msg'] = 'Animal não encontrado.';
    $_SESSION['msg_tipo'] = 'aviso';
    header('Location: /adocao.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome_adotante'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $cidade = trim($_POST['cidade'] ?? 'Rio do Sul');
    $bairro = trim($_POST['bairro'] ?? '');
    $moradia = $_POST['tipo_moradia'] ?? 'casa_fechada';
    $outros = isset($_POST['possui_outros_animais']) ? 'true' : 'false';
    $motivo = trim($_POST['motivo'] ?? '');

    if ($nome == '' || $email == '' || $telefone == '' || $bairro == '' || $motivo == '') {
        $_SESSION['msg'] = 'Preencha todos os campos obrigatórios.';
        $_SESSION['msg_tipo'] = 'erro';
    } else {
        $sql = 'INSERT INTO solicitacoes_adocao (animal_id, nome_adotante, email, telefone, cidade, bairro, tipo_moradia, possui_outros_animais, motivo)
                VALUES (:animal_id, :nome, :email, :telefone, :cidade, :bairro, :moradia, :outros, :motivo)';
        $ins = $pdo->prepare($sql);
        $ins->execute(array(
            ':animal_id' => $id,
            ':nome' => $nome,
            ':email' => $email,
            ':telefone' => $telefone,
            ':cidade' => $cidade,
            ':bairro' => $bairro,
            ':moradia' => $moradia,
            ':outros' => $outros,
            ':motivo' => $motivo
        ));

        $_SESSION['msg'] = 'Solicitação enviada! Uma voluntária entrará em contato.';
        $_SESSION['msg_tipo'] = 'sucesso';
        header("Location: /animal.php?id=$id");
        exit;
    }
}

$tituloPagina = $animal['nome'] . ' - APAD Rio do Sul';
$menuAtivo = 'adocao';
require_once dirname(__DIR__) . '/includes/header.php';
?>

<section class="secao">
    <div class="container">
        <p style="margin-bottom: 15px;"><a href="/adocao.php">← Voltar para a lista</a></p>

        <div class="grade-2">
            <div class="card">
                <img src="<?php echo limpar($animal['foto_url'] ? $animal['foto_url'] : fotoPadrao($animal['especie'])); ?>" alt="<?php echo limpar($animal['nome']); ?>" style="height: 350px;">
                <div class="card-conteudo">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <h2><?php echo limpar($animal['nome']); ?></h2>
                        <span class="tag <?php echo corStatus($animal['status']); ?>"><?php echo textoStatus($animal['status']); ?></span>
                    </div>
                    <p>
                        <?php echo nomeEspecie($animal['especie']); ?> | <?php echo limpar($animal['raca']); ?> | <?php echo nomeSexo($animal['sexo']); ?> | Porte <?php echo nomePorte($animal['porte']); ?> | <?php echo limpar($animal['idade_aproximada']); ?>
                    </p>
                    <p>
                        <span class="tag <?php echo $animal['castrado'] ? 'verde' : ''; ?>"><?php echo $animal['castrado'] ? 'Castrado' : 'Não castrado'; ?></span>
                        <span class="tag <?php echo $animal['vacinado'] ? 'verde' : ''; ?>"><?php echo $animal['vacinado'] ? 'Vacinado' : 'Não vacinado'; ?></span>
                        <span class="tag <?php echo $animal['vermifugado'] ? 'verde' : ''; ?>"><?php echo $animal['vermifugado'] ? 'Vermifugado' : 'Não vermifugado'; ?></span>
                    </p>
                    <p><?php echo nl2br(limpar($animal['historia'])); ?></p>
                    <p><strong>Lar temporário:</strong> <?php echo limpar($animal['lar_temporario_bairro']); ?></p>
                </div>
            </div>

            <div class="caixa">
                <h2 style="margin-bottom: 10px;">Formulário de Adoção</h2>
                <?php if ($animal['status'] == 'adotado'): ?>
                    <div class="alerta info">Este animal já foi adotado!</div>
                <?php else: ?>
                    <form method="POST">
                        <div class="campo">
                            <label>Seu Nome *</label>
                            <input type="text" name="nome_adotante" required>
                        </div>
                        <div class="campo">
                            <label>E-mail *</label>
                            <input type="email" name="email" required>
                        </div>
                        <div class="campo">
                            <label>Telefone / WhatsApp *</label>
                            <input type="text" name="telefone" required>
                        </div>
                        <div class="campo">
                            <label>Cidade *</label>
                            <input type="text" name="cidade" value="Rio do Sul" required>
                        </div>
                        <div class="campo">
                            <label>Bairro *</label>
                            <input type="text" name="bairro" required>
                        </div>
                        <div class="campo">
                            <label>Tipo de moradia *</label>
                            <select name="tipo_moradia">
                                <option value="casa_fechada">Casa com muro/cerca</option>
                                <option value="apartamento">Apartamento</option>
                                <option value="casa_aberta">Casa aberta</option>
                                <option value="sitio">Sítio / Chácara</option>
                            </select>
                        </div>
                        <div class="campo">
                            <label><input type="checkbox" name="possui_outros_animais" style="width:auto;"> Já possuo outros animais</label>
                        </div>
                        <div class="campo">
                            <label>Por que deseja adotar? *</label>
                            <textarea name="motivo" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-laranja" style="width:100%;">Enviar Solicitação</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
