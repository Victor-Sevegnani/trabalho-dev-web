
CREATE TABLE IF NOT EXISTS usuarios (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    perfil VARCHAR(30) NOT NULL DEFAULT 'voluntario' CHECK (perfil IN ('admin', 'voluntario')),
    ativo BOOLEAN NOT NULL DEFAULT TRUE,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS animais (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(80) NOT NULL,
    especie VARCHAR(20) NOT NULL CHECK (especie IN ('cachorro', 'gato', 'outro')),
    raca VARCHAR(80) NOT NULL DEFAULT 'SRD (Sem Raça Definida)',
    sexo VARCHAR(10) NOT NULL CHECK (sexo IN ('macho', 'femea')),
    porte VARCHAR(15) NOT NULL CHECK (porte IN ('pequeno', 'medio', 'grande')),
    idade_aproximada VARCHAR(40) NOT NULL,
    cor VARCHAR(60) DEFAULT NULL,
    castrado BOOLEAN NOT NULL DEFAULT FALSE,
    vacinado BOOLEAN NOT NULL DEFAULT FALSE,
    vermifugado BOOLEAN NOT NULL DEFAULT FALSE,
    historia TEXT NOT NULL,
    lar_temporario_bairro VARCHAR(100) DEFAULT 'Centro - Rio do Sul',
    foto_url VARCHAR(255) DEFAULT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'disponivel' CHECK (status IN ('disponivel', 'em_processo', 'adotado', 'em_tratamento')),
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS solicitacoes_adocao (
    id SERIAL PRIMARY KEY,
    animal_id INTEGER NOT NULL REFERENCES animais(id) ON DELETE CASCADE,
    nome_adotante VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefone VARCHAR(30) NOT NULL,
    cidade VARCHAR(80) NOT NULL DEFAULT 'Rio do Sul',
    bairro VARCHAR(80) NOT NULL,
    tipo_moradia VARCHAR(40) NOT NULL CHECK (tipo_moradia IN ('casa_fechada', 'casa_aberta', 'apartamento', 'sitio')),
    possui_outros_animais BOOLEAN NOT NULL DEFAULT FALSE,
    motivo TEXT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pendente' CHECK (status IN ('pendente', 'em_analise', 'aprovada', 'recusada')),
    observacoes_admin TEXT DEFAULT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS voluntarios (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefone VARCHAR(30) NOT NULL,
    cidade VARCHAR(80) NOT NULL DEFAULT 'Rio do Sul',
    bairro VARCHAR(80) NOT NULL,
    tipo_ajuda VARCHAR(40) NOT NULL CHECK (tipo_ajuda IN ('lar_temporario', 'transporte', 'eventos', 'veterinario', 'divulgacao')),
    disponibilidade VARCHAR(120) NOT NULL,
    experiencia TEXT DEFAULT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pendente' CHECK (status IN ('pendente', 'ativo', 'inativo')),
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pedidos_resgate (
    id SERIAL PRIMARY KEY,
    nome_solicitante VARCHAR(120) NOT NULL,
    telefone VARCHAR(30) NOT NULL,
    endereco_ocorrencia VARCHAR(200) NOT NULL,
    bairro VARCHAR(80) NOT NULL,
    descricao_situacao TEXT NOT NULL,
    urgencia VARCHAR(20) NOT NULL DEFAULT 'media' CHECK (urgencia IN ('baixa', 'media', 'alta', 'emergencia')),
    status VARCHAR(20) NOT NULL DEFAULT 'aberto' CHECK (status IN ('aberto', 'em_atendimento', 'resolvido', 'arquivado')),
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_animais_status ON animais(status);
CREATE INDEX IF NOT EXISTS idx_animais_especie ON animais(especie);
CREATE INDEX IF NOT EXISTS idx_adocoes_status ON solicitacoes_adocao(status);
CREATE INDEX IF NOT EXISTS idx_voluntarios_tipo ON voluntarios(tipo_ajuda);
CREATE INDEX IF NOT EXISTS idx_resgates_status ON pedidos_resgate(status);
