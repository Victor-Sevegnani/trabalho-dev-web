<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';

if (estaLogado()) {
    header('Location: /admin/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    try {
        $pdo = conectar();
        $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute(array(':email' => $email));
        $usuario = $stmt->fetch();

        if ($usuario && $usuario['ativo'] && password_verify($senha, $usuario['senha_hash'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['msg'] = 'Login realizado com sucesso.';
            $_SESSION['msg_tipo'] = 'sucesso';
            header('Location: /admin/index.php');
            exit;
        } else {
            $_SESSION['msg'] = 'E-mail ou senha inválidos.';
            $_SESSION['msg_tipo'] = 'erro';
        }
    } catch (Exception $e) {
        $_SESSION['msg'] = 'Erro ao conectar no banco de dados.';
        $_SESSION['msg_tipo'] = 'erro';
    }
}

$tituloPagina = 'Login - APAD Rio do Sul';
require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<section class="secao">
    <div class="container" style="max-width: 420px;">
        <div class="caixa">
            <h2 style="margin-bottom: 10px;">Área de Voluntários</h2>
            <p style="margin-bottom: 15px; font-size: 14px;">Entre com seu e-mail e senha.</p>
            <form method="POST">
                <div class="campo">
                    <label>E-mail</label>
                    <input type="email" name="email" required>
                </div>
                <div class="campo">
                    <label>Senha</label>
                    <input type="password" name="senha" required>
                </div>
                <button type="submit" class="btn btn-verde" style="width:100%;">Entrar</button>
            </form>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
