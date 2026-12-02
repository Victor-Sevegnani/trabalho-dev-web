<?php
require_once dirname(__DIR__) . '/includes/helpers.php';
$tituloPagina = 'Como Ajudar - APAD Rio do Sul';
$menuAtivo = 'ajudar';
require_once dirname(__DIR__) . '/includes/header.php';
?>

<section class="secao">
    <div class="container">
        <h2 style="margin-bottom: 15px;">Como Ajudar a APAD</h2>

        <div class="grade-2">
            <div class="caixa">
                <h3>Doação via PIX</h3>
                <p style="margin: 10px 0;">Qualquer valor ajuda no pagamento de clínicas veterinárias, castrações e ração.</p>
                <div class="pix-linha">
                    <span>CNPJ: 11.356.234/0001-92</span>
                    <button type="button" class="btn btn-verde btn-pequeno" onclick="copiarPix(this)">Copiar</button>
                </div>
                <p><strong>Associação Protetora dos Animais Desamparados - APAD</strong></p>
            </div>

            <div class="caixa">
                <h3>Convênio CELESC</h3>
                <p style="margin: 10px 0;">Você pode ajudar com um valor mensal descontado diretamente na conta de energia elétrica.</p>
                <ol style="padding-left: 20px; margin-bottom: 12px;">
                    <li>Preencha a Ficha de Autorização com sua Unidade Consumidora.</li>
                    <li>Escolha o valor mensal da doação.</li>
                    <li>Entregue nos locais parceiros: <strong>Petshop Boutikão</strong> ou <strong>Clínica Pet Rio</strong>.</li>
                </ol>
            </div>
        </div>

        <div class="grade-2" style="margin-top: 20px;">
            <div class="caixa">
                <h3>Lar Temporário</h3>
                <p style="margin: 8px 0;">Acolha um animal em casa até ele encontrar um adotante.</p>
                <a href="/voluntariado.php" class="btn btn-borda">Cadastrar</a>
            </div>
            <div class="caixa">
                <h3>Doação de Ração</h3>
                <p style="margin: 8px 0;">Entre em contato pelo e-mail apadriodosul@gmail.com.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
