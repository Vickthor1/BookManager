# 📚 BookManager

Sistema de gerenciamento de livros desenvolvido para organizar, cadastrar e controlar uma coleção de livros de forma simples e eficiente.

## 🚀 Tecnologias Utilizadas

- PHP (Laravel)
- JavaScript (React / Node.js)
- MySQL / SQLite
- HTML5 & CSS3

## 📌 Funcionalidades

- 📖 Cadastro de livros
- ✏️ Edição de informações
- ❌ Remoção de livros
- 🔍 Busca por título/autor
- 📋 Listagem completa de livros
- 🗂️ Organização de acervo

## 🧠 Objetivo do Projeto

Este projeto foi desenvolvido com o objetivo de praticar conceitos de desenvolvimento full stack, incluindo:

- CRUD completo
- Integração entre frontend e backend
- Manipulação de banco de dados
- Organização de código em arquitetura escalável

## ⚙️ Como Executar o Projeto

### 🔧 Pré-requisitos

- PHP / Node.js instalados
- Composer
- Banco de dados configurado

### ▶️ Backend

```bash
# Clonar repositório
git clone https://github.com/Vickthor1/BookManager.git

# Entrar na pasta
cd BookManager

# Instalar dependências
composer install

# Configurar .env
cp .env.example .env

# Gerar chave
php artisan key:generate

# Rodar migrations
php artisan migrate

# Iniciar servidor
php artisan serve