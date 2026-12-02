# Arquitetura e Banco de Dados — Sistema Web APAD Rio do Sul

## 1. Arquitetura do Sistema

O projeto segue uma organização modular em PHP 8 sem frameworks externos, facilitando o entendimento dos conceitos fundamentais de Programação Web I:

- `config/database.php`: Leitura de `.env` e instância única (singleton) de conexão `PDO` com PostgreSQL.
- `includes/helpers.php`: Sanitização (`e()`), controle de mensagens de feedback (*flash messages*), redirecionamento e formatação de labels.
- `includes/auth.php`: Verificação de sessão (`requireAuth()`), login (`attemptLogin()`) e logout (`logoutUser()`).
- `includes/header.php`, `footer.php`, `admin_nav.php`: Templates reutilizáveis de layout.
- `public/`: Camada acessível via HTTP (portal público e subpasta `admin/`).
- `database/`: Scripts SQL de criação (`schema.sql`) e carga inicial (`seed.sql`).

---

## 2. Modelagem do Banco de Dados (PostgreSQL)

```mermaid
erDiagram
    ANIMAIS ||--o{ SOLICITACOES_ADOCAO : recebe
    USUARIOS {
        int id PK
        varchar nome
        varchar email UK
        varchar senha_hash
        varchar perfil
        boolean ativo
        timestamp criado_em
    }
    ANIMAIS {
        int id PK
        varchar nome
        varchar especie
        varchar raca
        varchar sexo
        varchar porte
        varchar idade_aproximada
        boolean castrado
        boolean vacinado
        boolean vermifugado
        text historia
        varchar lar_temporario_bairro
        varchar foto_url
        varchar status
    }
    SOLICITACOES_ADOCAO {
        int id PK
        int animal_id FK
        varchar nome_adotante
        varchar email
        varchar telefone
        varchar cidade
        varchar bairro
        varchar tipo_moradia
        boolean possui_outros_animais
        text motivo
        varchar status
    }
    VOLUNTARIOS {
        int id PK
        varchar nome
        varchar email
        varchar telefone
        varchar cidade
        varchar bairro
        varchar tipo_ajuda
        varchar disponibilidade
        varchar status
    }
    PEDIDOS_RESGATE {
        int id PK
        varchar nome_solicitante
        varchar telefone
        varchar endereco_ocorrencia
        varchar bairro
        text descricao_situacao
        varchar urgencia
        varchar status
    }
```

## 3. Práticas de Segurança Implementadas

1. **SQL Injection:** Todas as consultas parametrizadas utilizam `PDO::prepare()` e `execute()` com `PDO::ATTR_EMULATE_PREPARES => false`.
2. **Cross-Site Scripting (XSS):** Toda saída dinâmica em HTML passa pela função `e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`).
3. **Autenticação:** Senhas armazenadas com `PASSWORD_BCRYPT` e regeneração de ID de sessão (`session_regenerate_id(true)`) no login e logout.
