<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/helpers.php';

$tituloPagina = 'APAD Rio do Sul - Proteção Animal';
$menuAtivo = 'home';

$totalDisponiveis = 0;
$totalAdotados = 0;
$totalVoluntarios = 0;
$animais = array();
$erroBanco = false;

try {
    $pdo = conectar();
    $totalDisponiveis = $pdo->query("SELECT COUNT(*) FROM animais WHERE status = 'disponivel'")->fetchColumn();
    $totalAdotados = $pdo->query("SELECT COUNT(*) FROM animais WHERE status = 'adotado'")->fetchColumn();
    $totalVoluntarios = $pdo->query("SELECT COUNT(*) FROM voluntarios WHERE status = 'ativo'")->fetchColumn();

    $animais = $pdo->query("SELECT * FROM animais WHERE status IN ('disponivel', 'em_processo') ORDER BY criado_em DESC LIMIT 3")->fetchAll();
} catch (Exception $e) {
    $erroBanco = true;
}

require_once dirname(__DIR__) . '/includes/header.php';
?>

<section class="banner">
    <div class="container banner-grid">
        <div>
            <h1>APAD Rio do Sul</h1>
            <p>Associação Protetora dos Animais Desamparados. Não possuímos sede física ou canil: cada animal resgatado é acolhido em lares temporários de voluntários.</p>
            <div class="botoes-banner">
                <a href="/adocao.php" class="btn btn-laranja">Quero Adotar</a>
                <a href="/voluntariado.php" class="btn btn-branco">Ser Lar Temporário</a>
                <a href="/resgate.php" class="btn btn-branco">Pedir Resgate</a>
            </div>
        </div>

        <div class="caixa-pix">
            <h3>Doe via PIX</h3>
            <p style="font-size: 14px;">Ajude a pagar consultas veterinárias, castrações e ração.</p>
            <div class="pix-linha">
                <span>11.356.234/0001-92</span>
                <button type="button" class="btn btn-verde btn-pequeno" onclick="copiarPix(this)">Copiar</button>
            </div>
            <p style="font-size: 13px;">CNPJ - APAD Rio do Sul</p>
            <a href="/como-ajudar.php" style="font-size: 14px;">Ver convênio CELESC →</a>
        </div>
    </div>
</section>

<div class="container">
    <?php if ($erroBanco): ?>
        <div class="alerta aviso" style="margin-top: 15px;">
            Erro ao conectar no PostgreSQL. Verifique se o banco apad_riodosul foi criado.
        </div>
    <?php endif; ?>

    <div class="numeros">
        <div class="numero-box">
            <strong><?php echo (int)$totalDisponiveis; ?></strong>
            <span>Para Adoção</span>
        </div>
        <div class="numero-box">
            <strong><?php echo (int)$totalAdotados; ?></strong>
            <span>Adotados</span>
        </div>
        <div class="numero-box">
            <strong><?php echo (int)$totalVoluntarios; ?></strong>
            <span>Voluntários Ativos</span>
        </div>
    </div>
</div>

<section class="secao">
    <div class="container">
        <div class="titulo-secao">
            <div>
                <h2>Animais esperando um lar</h2>
                <p>Conheça alguns cães e gatos acolhidos pelos nossos lares temporários.</p>
            </div>
            <a href="/adocao.php" class="btn btn-borda">Ver todos</a>
        </div>

        <?php if (count($animais) == 0): ?>
            <div class="caixa">
                <p>Nenhum animal cadastrado ainda.</p>
            </div>
        <?php else: ?>
            <div class="grade-3">
                <?php foreach ($animais as $a): ?>
                    <div class="card">
                        <img src="<?php echo limpar($a['foto_url'] ? $a['foto_url'] : fotoPadrao($a['especie'])); ?>" alt="<?php echo limpar($a['nome']); ?>">
                        <div class="card-conteudo">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                                <h3><?php echo limpar($a['nome']); ?></h3>
                                <span class="tag <?php echo corStatus($a['status']); ?>"><?php echo textoStatus($a['status']); ?></span>
                            </div>
                            <p>
                                <?php echo nomeEspecie($a['especie']); ?> | <?php echo nomeSexo($a['sexo']); ?> | Porte <?php echo nomePorte($a['porte']); ?> | <?php echo limpar($a['idade_aproximada']); ?>
                            </p>
                            <p style="flex:1;"><?php echo limpar(mb_strimwidth($a['historia'], 0, 110, '...')); ?></p>
                            <a href="/animal.php?id=<?php echo (int)$a['id']; ?>" class="btn btn-verde">Ver Detalhes</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="secao secao-cinza">
    <div class="container">
        <h2 style="margin-bottom: 15px;">Como funciona a APAD</h2>
        <div class="grade-3">
            <div class="caixa">
                <h3>1. Resgate</h3>
                <p>Atendemos animais vítimas de abandono e maus-tratos com apoio de clínicas parceiras como a Clínica Pet Rio.</p>
            </div>
            <div class="caixa">
                <h3>2. Lar Temporário</h3>
                <p>Voluntários cuidam do animal em casa até ele estar saudável e pronto para ser adotado.</p>
            </div>
            <div class="caixa">
                <h3>3. Doações e Parcerias</h3>
                <p>Os recursos vêm do convênio CELESC, PIX e parcerias locais como o Petshop Boutikão.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
