# 🏫 Sistema Escolar — SENAI Tatuí

## 📌 Sobre o projeto

O **Sistema Escolar** é uma aplicação web desenvolvida para auxiliar no gerenciamento de informações escolares, facilitando o trabalho das inspetoras, cuidadoras e equipe de coordenação.

O sistema tem como finalidade digitalizar o registro de ocorrências envolvendo alunos, organizar informações e facilitar o acompanhamento da rotina escolar, reduzindo a utilização de registros em papel.

## 🎯 Objetivo do projeto

Desenvolver uma plataforma centralizada para facilitar o controle e o gerenciamento das atividades escolares.

### Principais objetivos

- Organizar o cadastro e gerenciamento de alunos.
- Permitir o acesso individual de inspetoras e coordenação.
- Registrar e consultar ocorrências escolares.
- Controlar registros de saídas antecipadas.
- Facilitar o acompanhamento das informações dos alunos.
- Disponibilizar relatórios para auxiliar a coordenação.

## 🚀 Tecnologias utilizadas

- **PHP 8.3+** — Linguagem de programação.
- **Laravel 13** — Framework de desenvolvimento backend.
- **MySQL** — Banco de dados relacional.
- **HTML5** — Estrutura das páginas.
- **CSS3** — Estilização.
- **JavaScript / jQuery** — Interatividade e requisições.
- **Bootstrap 5** — Framework de interface.
- **AJAX** — Comunicação assíncrona.
- **SweetAlert2** — Exibição de alertas e notificações.
- **Vite** — Gerenciamento de recursos frontend.
- **Git e GitHub** — Controle de versão.

## 📲 Funcionalidades

### 🔐 Autenticação

- Login de inspetoras.
- Login da equipe de gestão.
- Validação de credenciais.
- Controle de acesso por middleware.
- Gerenciamento de autenticação por tokens e cookies.

### 👨‍🎓 Gerenciamento de alunos

- Cadastro de alunos.
- Consulta de informações.
- Organização dos registros escolares.
- Controle de acesso ao gerenciamento.

### 📋 Gerenciamento de ocorrências

- Registro de ocorrências envolvendo alunos.
- Identificação do aluno envolvido.
- Identificação da inspetora responsável.
- Descrição do procedimento realizado.
- Consulta e acompanhamento de ocorrências.
- Visualização dos detalhes dos registros.

### 🕒 Saídas antecipadas

- Registro de saídas antecipadas.
- Consulta dos registros.
- Acompanhamento das informações para a coordenação.

### 📊 Gestão e relatórios

- Dashboard da coordenação.
- Dashboard das inspetoras.
- Consulta de informações escolares.
- Acompanhamento de ocorrências.
- Relatórios para auxiliar a gestão escolar.

## ⚙️ Como executar o projeto

### 1. Clonar o repositório

```bash
git clone https://github.com/WeslleyVaz/escola_prototipo.git
```

### 2. Acessar a pasta

```bash
cd escola_prototipo
```

### 3. Instalar as dependências PHP

```bash
composer install
```

### 4. Instalar as dependências JavaScript

```bash
npm install
```

### 5. Configurar o arquivo de ambiente

Crie o arquivo `.env` a partir do `.env.example`:

```bash
cp .env.example .env
```

Configure as informações de conexão com o banco de dados no arquivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_escolar_laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Gerar a chave da aplicação

```bash
php artisan key:generate
```

### 7. Executar as migrations

```bash
php artisan migrate
```

### 8. Compilar os arquivos frontend

```bash
npm run build
```

### 9. Iniciar o servidor

```bash
php artisan serve
```

A aplicação estará disponível em:

`http://127.0.0.1:8000`

Durante o desenvolvimento, também é possível utilizar:

```bash
npm run build
```

## 📂 Estrutura do projeto

```text
escola_prototipo/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── public/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── tests/
│
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## 🔒 Controle de acesso

O sistema possui diferentes níveis de acesso, organizados de acordo com as responsabilidades de cada usuário.

- **Inspetoras:** acesso às funcionalidades relacionadas ao acompanhamento dos alunos e registro de ocorrências.
- **Coordenação/Gestão:** acesso ao gerenciamento de alunos, inspetoras e informações administrativas.

O controle de acesso é realizado por meio de autenticação e middlewares desenvolvidos no Laravel.

## 📄 Documentação do projeto

- 💻 **Repositório GitHub:** [https://github.com/WeslleyVaz/escola_prototipo](https://github.com/WeslleyVaz/escola_prototipo)
- 🎨 **Protótipo Figma:** [https://www.figma.com/design/qX3rTrhzFYRPYP27jifT37/prototipo?node-id=0-1&t=8TP6hCnyPuFWZfsA-1]
- 📋 **Gerenciamento Trello:** [https://trello.com/b/ROOnz7fb/trello-123](https://trello.com/b/ROOnz7fb/trello-123)
- 🔌 **Documentação da API:** [https://documenter.getpostman.com/view/58957242/2sBYHSyLik]

## 👨‍💻 Desenvolvedor

**Weslley Diogo de Oliveira Vaz**

Projeto acadêmico desenvolvido no SENAI — Tatuí/SP, 2026.
