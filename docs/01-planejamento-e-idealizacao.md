# Planejamento e Idealização — Sistema Web APAD Rio do Sul

**Instituição:** Centro Universitário para o Desenvolvimento do Alto Vale do Itajaí (UNIDAVI)  
**Curso:** Sistemas de Informação  
**Disciplina:** Programação Web I — Estudo Dirigido  
**Professor:** Sandro Alencar Fernandes  
**Equipe:** Matheus Cordeiro, Thiago Eduardo Mallmann e Victor Joaquim Sevegnani  

---

## 1. Identificação da Entidade Beneficiada

- **Nome:** Associação Protetora dos Animais Desamparados (APAD) de Rio do Sul
- **Natureza:** Associação civil sem fins lucrativos e de utilidade pública municipal (fundada em 2009)
- **Área de Atuação:** Rio do Sul e região do Alto Vale do Itajaí (SC)
- **Site atual:** [https://apad.com.br/](https://apad.com.br/)
- **Canais oficiais:** `apadriodosul@gmail.com` | `@apadrsl` (Instagram/Facebook)
- **Chave PIX (CNPJ):** `11.356.234/0001-92`

### Vínculo com os Programas de Extensão da UNIDAVI
O projeto articula Ensino, Práticas Investigativas e Extensão ao atender diretamente os programas:
- **II. Desenvolvimento Regional**
- **III. Desenvolvimento e Cidadania**
- **V. Universidade Solidária**

---

## 2. Diagnóstico do Problema

A APAD de Rio do Sul **não possui sede física ou canil próprio**. Todo o trabalho de proteção animal depende de voluntários que acolhem cães e gatos em **lares temporários**, além de doações da comunidade e parcerias locais (como o convênio CELESC com entrega de fichas no Petshop Boutikão e Clínica Pet Rio).

Ao analisar o site atual (`https://apad.com.br/`), identificou-se que a página possui apenas conteúdo estático resumido (convênio CELESC e chave PIX), apresentando as seguintes limitações:
1. **Ausência de catálogo centralizado de adoção:** Os animais disponíveis ficam dispersos em postagens de redes sociais, dificultando a busca por porte, espécie ou bairro.
2. **Processo manual de triagem:** Interessados em adotar ou oferecer lar temporário precisam enviar mensagens informais sem padronização de dados (moradia, experiência, outros animais).
3. **Falta de canal estruturado para pedidos de resgate:** Ocorrências de abandono e maus-tratos não possuem registro centralizado com nível de urgência e localização.
4. **Dificuldade de gestão interna:** Voluntários não contam com um painel único para atualizar o status dos animais (disponível, em tratamento, em processo, adotado) e acompanhar solicitações.

---

## 3. Idealização da Solução

Desenvolvimento de um **Sistema Web completo em PHP 8 com persistência em Banco de Dados PostgreSQL**, dividido em duas interfaces integradas:

1. **Portal Público da Comunidade:**
   - Página inicial institucional com indicadores em tempo real e acesso rápido ao PIX (botão copiar CNPJ).
   - Catálogo interativo de Adoção Responsável com filtros e formulário online de interesse.
   - Página dedicada para inscrição de **Voluntários e Lares Temporários**.
   - Formulário de **Solicitação de Resgate / Denúncia** com classificação de urgência.
   - Seção **Como Ajudar** preservando e destacando o Convênio CELESC e parceiros locais.

2. **Painel Administrativo para Voluntários:**
   - Acesso autenticado por e-mail e senha criptografada.
   - Dashboard operacional com métricas diretas do banco PostgreSQL.
   - Gestão completa (CRUD) de animais, solicitações de adoção, voluntários e resgates.

---

## 4. Proposta de Carga Horária (40h)

| Etapa | Atividades | Carga Horária |
|---|---|---|
| **Planejamento e Análise** | Levantamento de requisitos, análise do site atual da APAD, modelagem do banco PostgreSQL e prototipação | 10h |
| **Desenvolvimento** | Implementação do banco (`schema.sql`/`seed.sql`), backend PHP/PDO, portal público, painel admin, testes e documentação | 30h |
| **Total** | | **40h** |
