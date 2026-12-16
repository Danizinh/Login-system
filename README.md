# Login System

Sistema de autenticação e gerenciamento de usuários desenvolvido em PHP puro, com orientação a objetos e MySQL.

> **Status:** projeto em desenvolvimento. A camada de persistência e os modelos estão estruturados; o fluxo completo de autenticação e algumas proteções ainda precisam ser integrados.

## Objetivo

Este projeto está sendo desenvolvido para praticar e consolidar conceitos de desenvolvimento back-end, incluindo:

- PHP orientado a objetos;
- separação entre Models, DAOs e Services;
- persistência de dados com PDO e MySQL;
- autenticação por senha com hash;
- gerenciamento de usuários;
- fundamentos de segurança de aplicações web.

## Tecnologias

- **Back-end:** PHP 8+ (sem framework)
- **Banco de dados:** MySQL ou MariaDB
- **Acesso ao banco:** PDO
- **Front-end:** HTML, CSS e JavaScript

## Estrutura atual

```text
config/
├── public/
│   └── index.php
└── src/
    ├── DAO/
    │   └── Username.php
    ├── Models/
    │   ├── Username.php
    │   ├── audit_logs.php
    │   └── users_sessions.php
    ├── Services/
    │   ├── connection.php
    │   └── database.sql
    └── Views/
        └── assets/
            ├── css/
            │   ├── all.css
            │   └── variabls.css
            ├── image/
            ├── js/
            │   └── pass.js
            └── public/
                ├── forget.php
                ├── login.php
                └── registre.php
```

A estrutura acima representa os arquivos presentes no repositório atualmente. Os processadores/controllers de cadastro e login, o roteamento e a integração completa das telas ainda precisam ser adicionados ou conectados.

## Camada de dados

O DAO `UsernameDAO` contém operações para trabalhar com usuários:

- `findByEmail()`: localizar um usuário pelo e-mail;
- `create()`: cadastrar um usuário e gerar o hash da senha;
- `updateUsername()`: atualizar dados básicos do usuário;
- `deleteUsername()`: excluir um usuário;
- `listusernames()`: listar usuários sem carregar os hashes de senha;
- `updateLastLogin()`: registrar a data e hora do último login.

As consultas ao banco utilizam prepared statements do PDO.

O Model `Username` representa os dados do usuário. O campo de senha aceita `null` quando a consulta não precisa carregar o hash, como acontece na listagem.

## Banco de dados

O esquema SQL está em `config/src/Services/database.sql`.

Ele define:

- `users`: dados e estado das contas;
- `users_sessions`: estrutura preparada para registrar sessões;
- `audit_logs`: estrutura preparada para registrar eventos de auditoria.

A existência dessas tabelas não significa que o gerenciamento de sessões persistidas ou a auditoria já estejam integrados ao fluxo da aplicação.

Para preparar o banco localmente, execute o arquivo SQL em uma instância MySQL ou MariaDB de desenvolvimento.

## Configuração local

1. Instale PHP 8 ou superior e MySQL/MariaDB.
2. Clone este repositório.
3. Execute o script `config/src/Services/database.sql` no banco local.
4. Configure a conexão em `config/src/Services/connection.php` para o seu ambiente local.
5. Sirva a aplicação por um servidor PHP ou ambiente local compatível.

**Atenção:** a conexão atual ainda contém credenciais definidas diretamente no código. Isso será substituído por configuração via ambiente, e a aplicação deverá usar um usuário de banco próprio com permissões mínimas, em vez da conta administrativa `root`. Não reutilize credenciais reais em commits ou ambientes compartilhados.

## Segurança: estado atual e próximos passos

Já existem algumas bases importantes:

- armazenamento de senha com `password_hash()` no método de criação;
- consultas parametrizadas com PDO;
- e-mail normalizado antes de consultas e gravações;
- índice único para e-mail no banco;
- validações básicas de identificador em operações do DAO.

Ainda precisam ser implementados, integrados ou verificados:

- fluxo completo de cadastro e autenticação;
- verificação de conta ativa durante o login;
- chamada de `updateLastLogin()` após autenticação bem-sucedida;
- proteção CSRF nos formulários que alteram dados;
- configuração segura de cookies e sessões;
- credenciais externas ao código e usuário MySQL com privilégios mínimos;
- tratamento consistente de erros e respostas aos formulários;
- testes automatizados e testes de integração com o banco.

## Próximas etapas

1. Finalizar e testar a configuração segura do banco.
2. Implementar e integrar o fluxo de cadastro e login.
3. Reforçar a segurança de sessões e formulários.
4. Revisar e aprimorar as telas de login, cadastro e recuperação de senha.
5. Atualizar a documentação conforme as funcionalidades forem concluídas.

## Observação

Este repositório é um projeto em evolução. A documentação procura distinguir o que já está presente no código do que ainda está planejado, evitando apresentar funcionalidades futuras como se já estivessem prontas.
