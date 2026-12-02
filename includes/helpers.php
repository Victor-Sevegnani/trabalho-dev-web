<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function limpar($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

function nomeEspecie($especie) {
    if ($especie == 'cachorro') return 'Cachorro';
    if ($especie == 'gato') return 'Gato';
    return 'Outro';
}

function nomePorte($porte) {
    if ($porte == 'pequeno') return 'Pequeno';
    if ($porte == 'medio') return 'Médio';
    if ($porte == 'grande') return 'Grande';
    return $porte;
}

function nomeSexo($sexo) {
    if ($sexo == 'macho') return 'Macho';
    return 'Fêmea';
}

function textoStatus($status) {
    if ($status == 'disponivel') return 'Disponível';
    if ($status == 'em_processo') return 'Em Processo';
    if ($status == 'adotado') return 'Adotado';
    if ($status == 'em_tratamento') return 'Em Tratamento';
    return $status;
}

function corStatus($status) {
    if ($status == 'disponivel') return 'verde';
    if ($status == 'em_processo') return 'amarelo';
    if ($status == 'adotado') return 'azul';
    if ($status == 'em_tratamento') return 'vermelho';
    return '';
}

function nomeAjuda($tipo) {
    if ($tipo == 'lar_temporario') return 'Lar Temporário';
    if ($tipo == 'transporte') return 'Transporte Solidário';
    if ($tipo == 'eventos') return 'Apoio em Eventos';
    if ($tipo == 'veterinario') return 'Apoio Veterinário';
    if ($tipo == 'divulgacao') return 'Divulgação';
    return $tipo;
}

function fotoPadrao($especie) {
    if ($especie == 'gato') {
        return 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=800&q=80';
    }
    return 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=800&q=80';
}
