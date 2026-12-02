# Sistema Web — APAD Rio do Sul (Projeto de Extensão)

**Curso:** Sistemas de Informação — UNIDAVI  
**Disciplina:** Programação Web I (Estudo Dirigido)  
**Professor:** Sandro Alencar Fernandes  
**Entidade Beneficiada:** Associação Protetora dos Animais Desamparados (APAD) — Rio do Sul/SC ([apad.com.br](https://apad.com.br/))

## Sobre o Projeto

A APAD de Rio do Sul atua desde 2009 na proteção e defesa da causa animal no Alto Vale do Itajaí, funcionando sem abrigo físico próprio — os animais resgatados permanecem em **lares temporários** de voluntários até a adoção.

Atualmente, o site institucional da entidade apresenta apenas informações estáticas sobre o convênio com a CELESC e a chave PIX. Este sistema web em **PHP 8 + PostgreSQL** moderniza a presença digital da APAD, oferecendo:

- **Portal Público:**
  - Catálogo de animais para adoção com filtros (espécie, porte, sexo e busca textual).
  - Página de detalhes do animal com formulário de solicitação de adoção responsável.
  - Seção **Como Ajudar** (PIX CNPJ `11.356.234/0001-92` com botão de cópia rápida e instruções do Convênio CELESC nos pontos parceiros Petshop Boutikão e Clínica Pet Rio).
  - Cadastro online de **Voluntários e Lares Temporários**.
  - Registro de **Pedidos de Resgate / Denúncias** com nível de urgência.
- **Painel Administrativo (`/admin`):**
  - Autenticação segura com `password_hash` / `password_verify` e sessão PHP.
  - Dashboard com indicadores em tempo real do PostgreSQL.
  - CRUD completo de animais (com suporte a upload de imagem).
  - Gestão de solicitações de adoção (com atualização automática do status do animal para `adotado`).
  - Gestão de voluntários e ocorrências de resgate.

## Requisitos do Ambiente

- PHP 8.1+ com extensão `pdo_pgsql` habilitada
- PostgreSQL 14+

## Como Executar Localmente

1. **Crie o banco de dados no PostgreSQL:**
   ```bash
   createdb -U postgres apad_riodosul
   psql -U postgres -d apad_riodosul -f database/schema.sql
   psql -U postgres -d apad_riodosul -f database/seed.sql
   ```

2. **Configure as variáveis de ambiente:**
   ```bash
   cp .env.example .env
   ```
   Edite `.env` caso seu usuário/senha do PostgreSQL sejam diferentes de `postgres` / `postgres`.

3. **Inicie o servidor embutido do PHP:**
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```

4. **Acesse no navegador:**
   - Portal público: `http://127.0.0.1:8000`
   - Painel administrativo: `http://127.0.0.1:8000/admin/login.php`
     - **E-mail:** `admin@apad.com.br`
     - **Senha:** `apad2026`

## Documentação de Planejamento e Idealização

- [01 - Planejamento e Idealização](docs/01-planejamento-e-idealizacao.md)
- [02 - Levantamento de Requisitos](docs/02-levantamento-de-requisitos.md)
- [03 - Arquitetura e Banco de Dados](docs/03-arquitetura-e-banco-de-dados.md)
