function abrirMenu() {
    var menu = document.getElementById('menuPrincipal');
    if (menu) {
        menu.classList.toggle('aberto');
    }
}

function copiarPix(botao) {
    var chave = '11.356.234/0001-92';
    if (navigator.clipboard) {
        navigator.clipboard.writeText(chave).then(function() {
            botao.textContent = 'Copiado!';
            setTimeout(function() {
                botao.textContent = 'Copiar';
            }, 2000);
        });
    } else {
        alert('Chave PIX (CNPJ): ' + chave);
    }
}
