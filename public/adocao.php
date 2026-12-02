<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/helpers.php';

$tituloPagina = 'Adotar - APAD Rio do Sul';
$menuAtivo = 'adocao';

$especie = $_GET['especie'] ?? '';
$porte = $_GET['porte'] ?? '';
$sexo = $_GET['sexo'] ?? '';
$busca = trim($_GET['busca'] ?? '');

$animais = array();

try {
    $pdo = conectar();
    $sql = "SELECT * FROM animais WHERE status IN ('disponivel', 'em_processo', 'em_tratamento')";
    $params = array();

    if ($especie != '') {
        $sql .= " AND especie = :especie";
        $params[':especie'] = $especie;
    }
    if ($porte != '') {
        $sql .= " AND porte = :porte";
        $params[':porte'] = $porte;
    }
    if ($sexo != '') {
        $sql .= " AND sexo = :sexo";
        $params[':sexo'] = $sexo;
    }
    if ($busca != '') {
        $sql .= " AND (LOWER(nome) LIKE :busca OR LOWER(historia) LIKE :busca OR LOWER(lar_temporario_bairro) LIKE :busca)";
        $params[':busca'] = '%' . mb_strtolower($busca) . '%';
    }

    $sql .= " ORDER BY criado_em DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $animais = $stmt->fetchAll();
} catch (Exception $e) {
    $_SESSION['msg'] = 'Erro ao buscar animais.';
    $_SESSION['msg_tipo'] = 'erro';
}

require_once dirname(__DIR__) . '/includes/header.php';
?>

<section class="secao">
    <div class="container">
        <h2 style="margin-bottom: 15px;">Animais para Adoção</h2>

        <form method="GET" action="/adocao.php" class="filtros">
            <div class="campo">
                <label>Buscar</label>
                <input type="text" name="busca" placeholder="Nome ou bairro" value="<?php echo limpar($busca); ?>">
            </div>
            <div class="campo">
                <label>Espécie</label>
                <select name="especie">
                    <option value="">Todas</option>
                    <option value="cachorro" <?php echo $especie == 'cachorro' ? 'selected' : ''; ?>>Cachorro</option>
                    <option value="gato" <?php echo $especie == 'gato' ? 'selected' : ''; ?>>Gato</option>
                </select>
            </div>
            <div class="campo">
                <label>Porte</label>
                <select name="porte">
                    <option value="">Todos</option>
                    <option value="pequeno" <?php echo $porte == 'pequeno' ? 'selected' : ''; ?>>Pequeno</option>
                    <option value="medio" <?php echo $porte == 'medio' ? 'selected' : ''; ?>>Médio</option>
                    <option value="grande" <?php echo $porte == 'grande' ? 'selected' : ''; ?>>Grande</option>
                </select>
            </div>
            <div class="campo">
                <label>Sexo</label>
                <select name="sexo">
                    <option value="">Todos</option>
                    <option value="macho" <?php echo $sexo == 'macho' ? 'selected' : ''; ?>>Macho</option>
                    <option value="femea" <?php echo $sexo == 'femea' ? 'selected' : ''; ?>>Fêmea</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-verde">Filtrar</button>
                <a href="/adocao.php" class="btn btn-borda">Limpar</a>
            </div>
        </form>

        <?php if (count($animais) == 0): ?>
            <div class="caixa">
                <p>Nenhum animal encontrado.</p>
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
                            <p>
                                <?php if ($a['castrado']) echo '<span class="tag azul">Castrado</span> '; ?>
                                <?php if ($a['vacinado']) echo '<span class="tag azul">Vacinado</span>'; ?>
                            </p>
                            <p style="flex:1;"><?php echo limpar(mb_strimwidth($a['historia'], 0, 110, '...')); ?></p>
                            <p><small>Bairro: <?php echo limpar($a['lar_temporario_bairro']); ?></small></p>
                            <a href="/animal.php?id=<?php echo (int)$a['id']; ?>" class="btn btn-verde">Quero Adotar</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
