<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/helpers.php';

$tituloPagina = 'Voluntariado - APAD Rio do Sul';
$menuAtivo = 'voluntario';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $cidade = trim($_POST['cidade'] ?? 'Rio do Sul');
    $bairro = trim($_POST['bairro'] ?? '');
    $tipo = $_POST['tipo_ajuda'] ?? 'lar_temporario';
    $disp = trim($_POST['disponibilidade'] ?? '');
    $exp = trim($_POST['experiencia'] ?? '');

    if ($nome == '' || $email == '' || $telefone == '' || $bairro == '' || $disp == '') {
        $_SESSION['msg'] = 'Preencha todos os campos obrigatórios.';
        $_SESSION['msg_tipo'] = 'erro';
    } else {
        $pdo = conectar();
        $stmt = $pdo->prepare('INSERT INTO voluntarios (nome, email, telefone, cidade, bairro, tipo_ajuda, disponibilidade, experiencia) VALUES (:nome, :email, :telefone, :cidade, :bairro, :tipo, :disp, :exp)');
        $stmt->execute(array(
            ':nome' => $nome,
            ':email' => $email,
            ':telefone' => $telefone,
            ':cidade' => $cidade,
            ':bairro' => $bairro,
            ':tipo' => $tipo,
            ':disp' => $disp,
            ':exp' => $exp
        ));
        $_SESSION['msg'] = 'Cadastro enviado com sucesso!';
        $_SESSION['msg_tipo'] = 'sucesso';
        header('Location: /voluntariado.php');
        exit;
    }
}

require_once dirname(__DIR__) . '/includes/header.php';
?>

<section class="secao">
    <div class="container">
        <div class="grade-2">
            <div>
                <h2>Seja Voluntário ou Lar Temporário</h2>
                <p style="margin: 10px 0;">Como a APAD não possui abrigo físico, o lar temporário é fundamental para salvar os animais resgatados.</p>
                <div class="caixa">
                    <h4>Como você pode ajudar:</h4>
                    <ul style="padding-left: 20px; margin-top: 8px;">
                        <li>Acolher cães ou gatos temporariamente em casa</li>
                        <li>Ajudar no transporte até clínicas veterinárias</li>
                        <li>Trabalhar em feiras, brechós e pasteladas</li>
                        <li>Divulgar animais nas redes sociais</li>
                    </ul>
                </div>
            </div>

            <div class="caixa">
                <h3 style="margin-bottom: 12px;">Cadastro de Voluntário</h3>
                <form method="POST">
                    <div class="campo">
                        <label>Nome completo *</label>
                        <input type="text" name="nome" required>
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
                        <label>Tipo de ajuda *</label>
                        <select name="tipo_ajuda">
                            <option value="lar_temporario">Lar Temporário</option>
                            <option value="transporte">Transporte Solidário</option>
                            <option value="eventos">Apoio em Eventos</option>
                            <option value="veterinario">Apoio Veterinário</option>
                            <option value="divulgacao">Divulgação</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label>Disponibilidade *</label>
                        <input type="text" name="disponibilidade" required>
                    </div>
                    <div class="campo">
                        <label>Experiência com animais</label>
                        <textarea name="experiencia" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-verde" style="width:100%;">Enviar Cadastro</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
