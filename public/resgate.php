<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/helpers.php';

$tituloPagina = 'Pedir Resgate - APAD Rio do Sul';
$menuAtivo = 'resgate';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome_solicitante'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco_ocorrencia'] ?? '');
    $bairro = trim($_POST['bairro'] ?? '');
    $urgencia = $_POST['urgencia'] ?? 'media';
    $descricao = trim($_POST['descricao_situacao'] ?? '');

    if ($nome == '' || $telefone == '' || $endereco == '' || $bairro == '' || $descricao == '') {
        $_SESSION['msg'] = 'Preencha todos os campos obrigatórios.';
        $_SESSION['msg_tipo'] = 'erro';
    } else {
        $pdo = conectar();
        $stmt = $pdo->prepare('INSERT INTO pedidos_resgate (nome_solicitante, telefone, endereco_ocorrencia, bairro, descricao_situacao, urgencia) VALUES (:nome, :telefone, :endereco, :bairro, :descricao, :urgencia)');
        $stmt->execute(array(
            ':nome' => $nome,
            ':telefone' => $telefone,
            ':endereco' => $endereco,
            ':bairro' => $bairro,
            ':descricao' => $descricao,
            ':urgencia' => $urgencia
        ));
        $_SESSION['msg'] = 'Pedido de resgate registrado com sucesso!';
        $_SESSION['msg_tipo'] = 'sucesso';
        header('Location: /resgate.php');
        exit;
    }
}

require_once dirname(__DIR__) . '/includes/header.php';
?>

<section class="secao">
    <div class="container">
        <div class="grade-2">
            <div>
                <h2>Solicitar Resgate ou Denúncia</h2>
                <p style="margin: 10px 0;">Informe casos de animais abandonados, atropelados ou sofrendo maus-tratos em Rio do Sul e região.</p>
                <div class="alerta aviso">
                    Em casos urgentes de maus-tratos, acione também a Polícia Militar (190) ou Polícia Civil (181).
                </div>
            </div>

            <div class="caixa">
                <h3 style="margin-bottom: 12px;">Registrar Ocorrência</h3>
                <form method="POST">
                    <div class="campo">
                        <label>Seu nome *</label>
                        <input type="text" name="nome_solicitante" required>
                    </div>
                    <div class="campo">
                        <label>Telefone / WhatsApp *</label>
                        <input type="text" name="telefone" required>
                    </div>
                    <div class="campo">
                        <label>Endereço / Ponto de referência *</label>
                        <input type="text" name="endereco_ocorrencia" required>
                    </div>
                    <div class="campo">
                        <label>Bairro *</label>
                        <input type="text" name="bairro" required>
                    </div>
                    <div class="campo">
                        <label>Urgência *</label>
                        <select name="urgencia">
                            <option value="emergencia">Emergência</option>
                            <option value="alta">Alta</option>
                            <option value="media" selected>Média</option>
                            <option value="baixa">Baixa</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label>Descrição da situação *</label>
                        <textarea name="descricao_situacao" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-laranja" style="width:100%;">Enviar Pedido</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
