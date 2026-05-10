# Smart Budget Platform - Backend

Laravel API do repositório público `smart-budget-platform`.

## Escopo

- autenticação com JWT
- CRUD de usuários, clientes e projetos
- permissões simples
- audit logs
- dashboard demo
- módulo demo de estimates e quotes

## Requisitos

- PHP 8.2+
- Composer
- SQLite 3 ou MySQL

## Setup local

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan jwt:secret
New-Item -ItemType File database/database.sqlite -Force
php artisan migrate:fresh --seed
php artisan serve
```

Se preferir MySQL, ajuste `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` no `.env`.

## Ambiente padrão

O `.env.example` já vem preparado para SQLite local:

```env
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
JWT_SECRET=
```

## Dados demo

- usuário: `demo@example.com`
- senha: `password`

## Comandos úteis

```bash
php artisan migrate:fresh --seed
php artisan route:list
php artisan test
```

## Observações

- os dados do seed são 100% fictícios
- não há PDF comercial nem exportações XLSX no fluxo público
- o backend expõe `fields`, `result` e `metadata` para o frontend
