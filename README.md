# Secure Login

A user authentication and management system built with native PHP, object-oriented programming, and MySQL.

> **Project status:** In development. This is an existing project being progressively reviewed, refactored, and modernized. The current priority is back-end quality and application security; visual redesign and user-interface polish are secondary and are not the focus of this phase.

## Overview

This project started as an existing login application and is now being used as a practical modernization and refactoring exercise. The goal is to preserve and improve the original work while applying current back-end engineering and web-security practices. The main focus is application behavior, maintainability, secure data handling, and authentication—not visual presentation or user-interface redesign. The front-end will receive only the structural and functional adjustments needed for the application to work correctly.\n\nThe project is also used to study and strengthen back-end development concepts, including:

- Object-oriented PHP;
- separation of Models, DAOs, and Services;
- database access with PDO and MySQL;
- password hashing and verification;
- user management;
- web application security fundamentals.

## Technologies

- **Back-end:** PHP 8+ (no framework)
- **Database:** MySQL or MariaDB
- **Database access:** PDO
- **Front-end:** HTML, CSS, and JavaScript

## Current project structure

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

This tree reflects the current repository structure. Login and registration controllers and a CSRF helper have been added. Their end-to-end behavior still needs to be exercised in a local PHP/MySQL environment, and routing and post-login destination behavior need further verification.

## Data access layer

The `UsernameDAO` provides operations for working with users:

- `findByEmail()`: finds a user by email address;
- `create()`: creates a user and hashes the password;
- `updateUsername()`: updates basic user information;
- `deleteUsername()`: deletes a user;
- `listusernames()`: lists users without retrieving password hashes;
- `updateLastLogin()`: records the date and time of the last login.

Database queries use PDO prepared statements.

The `Username` model represents user data. Its password field can be `null` when a query does not need to retrieve the password hash, such as when listing users.

## Database

The database schema is located at `config/src/Services/database.sql`.

It defines the following tables:

- `users`: user information and account status;
- `users_sessions`: a structure prepared for storing session records;
- `audit_logs`: a structure prepared for recording audit events.

The presence of these tables does not mean that persistent session management or audit logging has already been integrated into the application flow.

To prepare a local database, run the SQL script in a local MySQL or MariaDB instance.

## Local setup

1. Install PHP 8 or later and MySQL/MariaDB.
2. Clone this repository.
3. Run `config/src/Services/database.sql` against your local database.
4. Configure the database connection in `config/src/Services/connection.php` for your local environment.
5. Serve the application using PHP's development server or another compatible local environment.

**Security note:** the current database connection file still contains credentials directly in the source code. This is a known issue to be addressed by moving configuration to environment variables and creating a dedicated database account with only the permissions the application needs. The application should not use the MySQL administrative `root` account. Never commit real passwords or credentials to the repository.

## Security: current status and next steps

The project already includes some important foundations:

- password hashing with `password_hash()` in the user creation method;
- parameterized database queries using PDO;
- email normalization before queries and writes;
- a unique database constraint for email addresses;
- basic identifier validation in DAO operations.

The following items still need to be implemented, integrated, or verified:

- complete registration and authentication flows;
- checking whether an account is active during login;
- calling `updateLastLogin()` after successful authentication;
- CSRF protection for forms that change data;
- secure session and cookie configuration;
- moving credentials out of source code and using a least-privilege MySQL account;
- consistent error handling and form responses;
- automated tests and database integration tests.

## Roadmap

1. Finish and test secure database configuration.
2. Implement and integrate registration and login.
3. Strengthen session and form security.
4. Review and improve the login, registration, and password recovery pages.
5. Keep the documentation aligned with the features as they are completed.

## Project note

This repository is a work in progress. This README distinguishes implemented code from planned work so that unfinished features are not presented as completed functionality.

---

# Sistema de Autenticação

Sistema de autenticação e gerenciamento de usuários desenvolvido em PHP puro, com programação orientada a objetos e MySQL.

> **Status do projeto:** Em desenvolvimento. Este é um projeto existente que está passando por revisão, refatoração e modernização progressivas. A prioridade atual é a qualidade do back-end e a segurança da aplicação; reformulação visual e melhorias estéticas da interface são secundárias e não fazem parte do foco desta etapa.

## Visão geral

Este projeto começou como uma aplicação de login já existente e agora está sendo utilizado como exercício prático de modernização e refatoração. O objetivo é preservar e aprimorar o trabalho original, aplicando práticas atuais de engenharia back-end e segurança web. O foco principal está no comportamento da aplicação, na manutenibilidade, no tratamento seguro dos dados e na autenticação — não na apresentação visual ou na reformulação da interface. O front-end receberá apenas os ajustes estruturais e funcionais necessários para o funcionamento correto da aplicação.\n\nO projeto também é utilizado para praticar e consolidar conceitos de desenvolvimento back-end, incluindo:

- PHP orientado a objetos;
- separação entre Models, DAOs e Services;
- acesso ao banco de dados com PDO e MySQL;
- hash e verificação de senhas;
- gerenciamento de usuários;
- fundamentos de segurança em aplicações web.

## Tecnologias

- **Back-end:** PHP 8+ (sem framework)
- **Banco de dados:** MySQL ou MariaDB
- **Acesso ao banco:** PDO
- **Front-end:** HTML, CSS e JavaScript

## Estrutura atual do projeto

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

Essa árvore representa a estrutura atual do repositório. Os controllers de login e cadastro e um helper de proteção CSRF já foram adicionados. O comportamento completo ainda precisa ser executado e testado em um ambiente local com PHP/MySQL, e o roteamento e o destino após o login precisam de verificação adicional.

## Camada de acesso a dados

O `UsernameDAO` disponibiliza operações para trabalhar com usuários:

- `findByEmail()`: busca um usuário pelo endereço de e-mail;
- `create()`: cadastra um usuário e gera o hash da senha;
- `updateUsername()`: atualiza informações básicas do usuário;
- `deleteUsername()`: exclui um usuário;
- `listusernames()`: lista usuários sem recuperar os hashes das senhas;
- `updateLastLogin()`: registra a data e a hora do último login.

As consultas ao banco utilizam prepared statements do PDO.

O Model `Username` representa os dados do usuário. Seu campo de senha pode ser `null` quando a consulta não precisa recuperar o hash, como acontece na listagem de usuários.

## Banco de dados

O esquema do banco está localizado em `config/src/Services/database.sql`.

Ele define as seguintes tabelas:

- `users`: informações dos usuários e estado das contas;
- `users_sessions`: estrutura preparada para armazenar registros de sessões;
- `audit_logs`: estrutura preparada para registrar eventos de auditoria.

A existência dessas tabelas não significa que o gerenciamento persistente de sessões ou os registros de auditoria já estejam integrados ao fluxo da aplicação.

Para preparar o banco localmente, execute o script SQL em uma instância local do MySQL ou MariaDB.

## Configuração local

1. Instale PHP 8 ou superior e MySQL/MariaDB.
2. Clone este repositório.
3. Execute `config/src/Services/database.sql` no banco de dados local.
4. Configure a conexão com o banco em `config/src/Services/connection.php` para o seu ambiente local.
5. Execute a aplicação usando o servidor de desenvolvimento do PHP ou outro ambiente local compatível.

**Aviso de segurança:** o arquivo de conexão atual ainda contém credenciais diretamente no código-fonte. Esse é um ponto conhecido que será corrigido movendo as configurações para variáveis de ambiente e criando um usuário exclusivo para a aplicação, com apenas as permissões necessárias. A aplicação não deve utilizar a conta administrativa `root` do MySQL. Nunca envie senhas ou credenciais reais para o repositório.

## Segurança: estado atual e próximos passos

O projeto já possui algumas bases importantes:

- hash de senhas com `password_hash()` no método de criação de usuários;
- consultas parametrizadas utilizando PDO;
- normalização de e-mails antes de consultas e gravações;
- restrição de unicidade para endereços de e-mail no banco;
- validações básicas de identificadores nas operações do DAO.

Os seguintes pontos ainda precisam ser implementados, integrados ou verificados:

- fluxos completos de cadastro e autenticação;
- verificação de conta ativa durante o login;
- chamada de `updateLastLogin()` após uma autenticação bem-sucedida;
- proteção CSRF nos formulários que alteram dados;
- configuração segura de sessões e cookies;
- remoção das credenciais do código-fonte e uso de uma conta MySQL com privilégios mínimos;
- tratamento consistente de erros e respostas dos formulários;
- testes automatizados e testes de integração com o banco.

## Próximas etapas

1. Finalizar e testar a configuração segura do banco de dados.
2. Implementar e integrar os fluxos de cadastro e login.
3. Reforçar a segurança das sessões e dos formulários.
4. Revisar e aprimorar as páginas de login, cadastro e recuperação de senha.
5. Manter a documentação atualizada conforme as funcionalidades forem concluídas.

## Observação sobre o projeto

Este repositório está em desenvolvimento. Este README diferencia o código já implementado do trabalho planejado, para que funcionalidades ainda não concluídas não sejam apresentadas como prontas.
