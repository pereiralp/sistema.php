# 📚 Sistema Web com CodeIgniter 4

Repositório desenvolvido durante a disciplina **ADS209 – Desenvolvimento Web II**, do curso de Análise e Desenvolvimento de Sistemas.

O projeto tem como objetivo aplicar os conhecimentos adquiridos durante as aulas, utilizando o framework CodeIgniter 4 para desenvolver uma aplicação web com integração ao banco de dados, autenticação de usuários, controle de permissões e gerenciamento de conteúdos.

> O CodeIgniter 4 não é de minha autoria. Este repositório contém o framework com as implementações e modificações realizadas durante as atividades da disciplina.

## 🛠️ Tecnologias utilizadas

- PHP 8.2+
- CodeIgniter 4
- CodeIgniter Shield
- Composer
- MySQL
- phpMyAdmin
- HTML5 e CSS3
- Git e GitHub

## 📖 Conteúdos estudados

| Etapa | Conteúdo |
|-------|----------|
| 01 | Introdução e configuração do CodeIgniter 4 |
| 02 | Arquitetura MVC |
| 03 | Criação de Models e integração com o banco de dados |
| 04 | Exibição de conteúdos dinâmicos |
| 05 | Estilização das páginas com CSS |
| 06 | Desenvolvimento do menu de navegação |
| 07 | Autenticação com CodeIgniter Shield |
| 08 | Cadastro e login de usuários |
| 09 | Controle de acesso e permissões |
| 10 | Desenvolvimento do painel administrativo |
| 11 | Listagem e edição de conteúdos |
| 12 | Melhorias na interface do sistema |

## ⚙️ Funcionalidades

- [x] Página inicial
- [x] Página de contato
- [x] Menu de navegação
- [x] Integração com banco de dados MySQL
- [x] Cadastro de usuários
- [x] Login e logout
- [x] Painel administrativo
- [x] Controle de acesso por permissões
- [x] Listagem de conteúdos
- [x] Edição e atualização de conteúdos
- [x] Validação de formulários
- [x] Proteção CSRF

## 🧩 O que aprendi

Durante o desenvolvimento deste projeto, pude colocar em prática diversos conceitos importantes para o desenvolvimento web:

- Compreender a estrutura e o funcionamento do CodeIgniter 4.
- Trabalhar com o padrão MVC (Model, View e Controller).
- Criar Models para acessar e manipular informações do banco de dados.
- Desenvolver páginas com conteúdos dinâmicos.
- Criar interfaces utilizando HTML e CSS.
- Implementar sistemas de autenticação de usuários.
- Gerenciar sessões e permissões de acesso.
- Desenvolver uma área administrativa.
- Trabalhar com rotas, filtros e validações.
- Utilizar Git e GitHub para versionamento de código.
- Trabalhar com um ambiente de desenvolvimento remoto via SSH.

## 🔐 Autenticação e controle de acesso

O sistema utiliza o CodeIgniter Shield para gerenciar a autenticação e as permissões dos usuários.

| Tipo de usuário | Permissões |
|-----------------|------------|
| Visitante | Acessar páginas públicas, realizar cadastro e login |
| Usuário comum | Acessar o sistema e encerrar sua sessão |
| Administrador | Acessar o painel administrativo, listar e editar conteúdos |

As rotas administrativas são protegidas por filtros de autenticação e verificação de grupo.

## 📂 Estrutura do projeto

```
sistema.php/
├── app/
│   ├── Config/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   └── Painel.php
│   │   ├── BaseController.php
│   │   └── ConteudoController.php
│   ├── Database/
│   │   ├── Migrations/
│   │   └── Seeds/
│   │       └── PromoverAdministrador.php
│   ├── Filters/
│   ├── Helpers/
│   ├── Models/
│   │   └── ConteudoModel.php
│   └── Views/
│       ├── admin/
│       ├── conteudo/
│       ├── layout/
│       ├── home.php
│       └── contato.php
├── public/
│   ├── assets/
│   │   └── css/
│   │       └── estilo.css
│   └── index.php
├── tests/
├── writable/
├── composer.json
├── composer.lock
├── LICENSE
├── README.md
└── spark
```

## 🖥️ Ambiente de desenvolvimento

O projeto foi desenvolvido no ambiente remoto
disponibilizado pelo professor da disciplina, utilizando:

- Visual Studio Code
- Acesso remoto via SSH
- Servidor PHP
- Banco de dados MySQL
- phpMyAdmin
- Terminal de comandos

## 🚀 Como executar o projeto

Os passos abaixo são uma referência para execução
em outro ambiente.

### 1. Clone o repositório

```bash
git clone https://github.com/pereiralp/sistema.php.git
cd sistema.php
```

### 2. Instale as dependências

```bash
composer install
```

### 3. Configure o banco de dados

Crie um arquivo `.env` e configure os dados de conexão
com o MySQL.

### 4. Execute as migrations

```bash
php spark migrate --all
```

A tabela `Conteudo` e seus registros iniciais precisam
ser configurados separadamente, pois o repositório
não possui uma migration própria para essa tabela.

### 5. Inicie o servidor

```bash
php spark serve
```

Acesse pelo navegador:

http://localhost:8080

> A pasta `vendor/` é criada automaticamente pelo
> Composer durante a instalação das dependências.
> A instalação local não foi validada nesta documentação.

## 🎯 Objetivo acadêmico

Este projeto foi desenvolvido com finalidade acadêmica,
buscando consolidar os conhecimentos adquiridos durante
a disciplina de Desenvolvimento Web II e aprimorar minhas
habilidades no desenvolvimento de aplicações web.

O desenvolvimento contribuiu para minha evolução na
programação backend, organização de código, integração
com bancos de dados e implementação de funcionalidades
voltadas à segurança e ao gerenciamento de usuários.

## 📜 Licença e créditos

- Framework: [CodeIgniter 4](https://codeigniter.com/).
- Autenticação: [CodeIgniter Shield](https://github.com/codeigniter4/shield).
- Licença: [MIT](LICENSE).
- Projeto baseado nos materiais e atividades da disciplina
  ADS209 – Desenvolvimento Web II.

## 👤 Autor

**Filipe Pereira dos Santos**

Estudante de Análise e Desenvolvimento de Sistemas.

- GitHub: [@pereiralp](https://github.com/pereiralp)

---

📚 Projeto desenvolvido para fins acadêmicos.
