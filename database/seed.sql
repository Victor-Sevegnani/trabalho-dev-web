
INSERT INTO usuarios (nome, email, senha_hash, perfil, ativo)
VALUES (
    'Coordenação APAD',
    'admin@apad.com.br',
    '$2y$12$caeCMcpU0UvbhiAr0RsSQ.XPpLkWBXAdXFNJeHHEKE9GSAjhD8V3K',
    'admin',
    TRUE
) ON CONFLICT (email) DO NOTHING;

INSERT INTO animais (nome, especie, raca, sexo, porte, idade_aproximada, cor, castrado, vacinado, vermifugado, historia, lar_temporario_bairro, foto_url, status)
VALUES
('Thor', 'cachorro', 'SRD (Vira-lata)', 'macho', 'medio', '2 anos', 'Caramelo', TRUE, TRUE, TRUE,
 'Resgatado próximo à BR-470 após abandono. Muito dócil, adora crianças e passeios tranquilos. Está saudável e pronto para um lar definitivo.',
 'Canta Galo - Rio do Sul', 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=800&q=80', 'disponivel'),

('Luna', 'gato', 'SRD', 'femea', 'pequeno', '8 meses', 'Rajada', TRUE, TRUE, TRUE,
 'Encontrada ainda filhote no bairro Fundo Canoas. É carinhosa, usa caixa de areia perfeitamente e convive bem com outros gatos.',
 'Fundo Canoas - Rio do Sul', 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=800&q=80', 'disponivel'),

('Bento', 'cachorro', 'SRD', 'macho', 'pequeno', '4 anos', 'Preto e Branco', TRUE, TRUE, TRUE,
 'Cãozinho calmo, ideal para apartamento ou casa com pátio cercado. Foi tratado de uma alergia de pele e hoje está 100% recuperado.',
 'Centro - Rio do Sul', 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&w=800&q=80', 'disponivel'),

('Amora', 'gato', 'Siamês Mix', 'femea', 'pequeno', '1 ano', 'Creme e Marrom', TRUE, TRUE, TRUE,
 'Muito curiosa e companheira. Gosta de dormir perto de pessoas e se adapta rápido a ambientes internos telados.',
 'Budag - Rio do Sul', 'https://images.unsplash.com/photo-1573865526739-10659fec78a5?auto=format&fit=crop&w=800&q=80', 'em_processo'),

('Rex', 'cachorro', 'Pastor Mix', 'macho', 'grande', '3 anos', 'Preto e Canela', TRUE, TRUE, TRUE,
 'Cão protetor, leal e muito inteligente. Precisa de espaço para correr e família ativa que goste de caminhadas.',
 'Taboão - Rio do Sul', 'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=800&q=80', 'disponivel'),

('Mel', 'cachorro', 'SRD', 'femea', 'medio', '1 ano e meio', 'Dourada', FALSE, TRUE, TRUE,
 'Resgatada recentemente em situação de maus-tratos. Passou por avaliação na Clínica Pet Rio e já está em lar temporário aguardando castração.',
 'Progresso - Rio do Sul', 'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?auto=format&fit=crop&w=800&q=80', 'em_tratamento');

INSERT INTO voluntarios (nome, email, telefone, cidade, bairro, tipo_ajuda, disponibilidade, experiencia, status)
VALUES
('Mariana Souza', 'mariana.souza@exemplo.com', '(47) 99123-4567', 'Rio do Sul', 'Fundo Canoas', 'lar_temporario', 'Tempo integral (casa com pátio fechado)', 'Já acolhi 3 gatos filhotes anteriormente.', 'ativo'),
('Carlos Eduardo', 'carlos.edu@exemplo.com', '(47) 98877-6655', 'Rio do Sul', 'Canta Galo', 'transporte', 'Finais de semana e noites', 'Tenho carro e caixa de transporte grande.', 'ativo');

INSERT INTO pedidos_resgate (nome_solicitante, telefone, endereco_ocorrencia, bairro, descricao_situacao, urgencia, status)
VALUES
('Fernanda Lima', '(47) 99988-1122', 'Rua dos Vereadores, próximo ao nº 240', 'Santana', 'Cão de porte médio mancando da pata traseira, aparentemente abandonado há 2 dias.', 'alta', 'em_atendimento');
