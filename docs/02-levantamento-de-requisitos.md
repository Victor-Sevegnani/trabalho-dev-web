# Levantamento de Requisitos — Sistema Web APAD Rio do Sul

## 1. Requisitos Funcionais (RF)

| Código | Requisito | Descrição |
|---|---|---|
| **RF01** | Página Inicial Institucional | Exibir propósito da APAD, estatísticas em tempo real do banco de dados, animais em destaque e atalho para doação via PIX. |
| **RF02** | Catálogo de Adoção com Filtros | Permitir filtrar animais por espécie (cachorro/gato), porte (pequeno/médio/grande), sexo e busca textual. |
| **RF03** | Solicitação de Adoção Online | Permitir ao cidadão visualizar os detalhes do animal (castração, vacinação, história) e enviar formulário de interesse persistido no PostgreSQL. |
| **RF04** | Cadastro de Voluntários / Lar Temporário | Disponibilizar formulário para interessados em oferecer lar temporário, transporte solidário, apoio em eventos ou divulgação. |
| **RF05** | Registro de Pedidos de Resgate | Permitir o registro de ocorrências de abandono ou maus-tratos com endereço, bairro, descrição e nível de urgência. |
| **RF06** | Página Como Ajudar | Apresentar chave PIX (CNPJ `11.356.234/0001-92`) com cópia rápida e instruções do Convênio CELESC (Petshop Boutikão e Clínica Pet Rio). |
| **RF07** | Autenticação Administrativa | Proteger as rotas `/admin/*` com login via e-mail/senha (`password_verify`) e controle de sessão PHP. |
| **RF08** | CRUD de Animais | Permitir que voluntários autorizados cadastrem, editem, alterem status e removam animais, com suporte a upload de foto. |
| **RF09** | Gestão de Solicitações, Voluntários e Resgates | Permitir atualizar o status de solicitações de adoção (marcando o animal como adotado ao aprovar), aprovar voluntários e atualizar resgates. |

---

## 2. Requisitos Não Funcionais (RNF)

| Código | Requisito | Descrição |
|---|---|---|
| **RNF01** | Tecnologia Backend | Desenvolvido em **PHP 8+** utilizando extensão nativa **PDO (`pdo_pgsql`)**. |
| **RNF02** | Persistência de Dados | Banco de dados relacional **PostgreSQL** com integridade referencial (chaves estrangeiras e restrições `CHECK`). |
| **RNF03** | Segurança | Uso obrigatório de *Prepared Statements* contra SQL Injection, `htmlspecialchars` contra XSS e `password_hash` (`PASSWORD_BCRYPT`) para senhas. |
| **RNF04** | Responsividade | Interface adaptável para dispositivos móveis e desktops utilizando CSS Grid e Flexbox sem dependências pesadas. |
| **RNF05** | Usabilidade | Navegação clara, feedback visual via *flash messages* e botão de cópia rápida da chave PIX. |
| **RNF06** | Manutenibilidade | Separação clara entre configuração (`config/`), lógica compartilhada (`includes/`), camada pública (`public/`) e scripts de banco (`database/`). |
