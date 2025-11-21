# 📋 Gerenciador de Categorias

Sistema web para gerenciamento de categorias desenvolvido com **Laravel 12**, **PHP 8.2** e **MySQL 8.0**, containerizado com Docker.

## 🚀 Stack Tecnológico

- **Backend:** Laravel 12 (PHP 8.2)
- **Banco de Dados:** MySQL 8.0
- **Frontend:** Blade + Bootstrap 5 + CSS Custom
- **Containerização:** Docker & Docker Compose
- **Web Server:** PHP Built-in Server

## 📋 Pré-requisitos

Você só precisa ter instalado em sua máquina:
- **Docker** e **Docker Compose**

Nenhum software adicional (PHP, MySQL, Composer) é necessário localmente.

## 🔧 Como rodar

Execute os comandos abaixo na ordem:

```bash
# 1. Suba os containers
docker compose up -d --build

# 2. Rode as migrações
docker compose exec app php artisan migrate

# 3. Acesse em seu navegador
# http://localhost:8003
```

> **Nota:** O projeto já vem com Composer configurado e as dependências instaladas automaticamente no Docker.

## 📦 Funcionalidades

Sistema CRUD completo de categorias:

| Funcionalidade | Descrição |
|---|---|
| **Listar** | Visualiza todas as categorias com ID, nome e descrição |
| **Criar** | Adiciona uma nova categoria com nome e descrição opcional |
| **Editar** | Atualiza informações de uma categoria existente |
| **Excluir** | Remove uma categoria do sistema |

## 🛠 Arquitetura

O ambiente Docker sobe dois serviços:

```
┌─────────────────────────────────┐
│      Laravel App (PHP 8.2)      │
│   http://localhost:8003         │
│   Container: laravel-app        │
└─────────────────────────────────┘
           ↓
┌─────────────────────────────────┐
│      MySQL 8.0 Database         │
│   Database: laravel             │
│   Container: laravel-db         │
└─────────────────────────────────┘
```

## 📁 Estrutura do Projeto

```
├── app/
│   ├── Models/
│   │   └── Categoria.php          # Model Eloquent
│   └── Http/Controllers/
│       └── CategoriaController.php # Controlador CRUD
├── database/
│   ├── migrations/
│   │   └── create_categorias_table.php
│   └── seeders/
├── resources/
│   └── views/categorias/
│       ├── index.blade.php        # Listagem
│       ├── create.blade.php       # Criar
│       └── edit.blade.php         # Editar
├── routes/
│   └── web.php                    # Rotas da aplicação
├── Dockerfile                     # Configuração Docker
└── docker-compose.yml             # Orquestração de containers
```

## 🚀 Próximos Passos

Para parar os containers:
```bash
docker compose down
```

Para reiniciar:
```bash
docker compose up -d
```

Para ver logs da aplicação:
```bash
docker compose logs -f app
```

---

**Desenvolvido como projeto acadêmico.**
