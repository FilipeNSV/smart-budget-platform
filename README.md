# Smart Budget Platform

Public showcase version of a larger commercial fullstack application.

This repository is intentionally simplified and sanitized for portfolio and code review purposes. It preserves the engineering structure of the original system without exposing proprietary business logic, private client information, production credentials, or commercial deliverables.

## Objective

The goal of this repository is to demonstrate:

- Laravel API architecture
- Vue 3 SPA architecture
- authentication flow
- RBAC and permission-driven UI
- CRUD patterns
- reusable form and table components
- audit logging
- a simplified estimate and quote workflow

It is not intended to publish the original commercial product.

## Backend Stack

- PHP 8.2+
- Laravel 12
- JWT authentication
- Eloquent ORM
- Request validation and authorization
- API Resources
- MySQL for Docker-based local development

## Frontend Stack

- Vue 3
- Vite
- Vue Router
- Pinia
- Axios
- Vue I18n
- Tailwind CSS
- ApexCharts

## Demonstrated Features

- login and authenticated panel flow
- user management
- customer management
- project management
- simple permissions and RBAC flow
- dynamic menu rendering from permissions
- audit log views
- simple dashboard
- simplified estimates
- simplified quotes

## Removed or Simplified on Purpose

- proprietary pricing rules
- budget rules engine
- commercial templates and catalogs
- proposal PDF generation
- XLSX export flows
- production branding and private assets
- real customer and company data
- uploaded operational files
- commercial optimization logic

## Architecture

The repository keeps the original application style where it is useful for code review:

- backend controllers orchestrate requests
- form requests handle validation and authorization
- API resources shape frontend payloads
- services contain reusable application logic
- models represent persistence and relationships
- enums centralize domain values
- frontend views consume backend-provided `fields`, `result`, and `metadata`
- reusable UI components drive tables, filters, forms, pagination, and dashboard cards

More detail:

- [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md)
- [docs/SECURITY_NOTES.md](docs/SECURITY_NOTES.md)

## Repository Structure

Current structure in this sanitized snapshot:

```text
smart-budget-platform/
|-- AGENTS.md
|-- .gitignore
|-- README.md
|-- docker-compose.yml
|-- docs/
|   |-- ARCHITECTURE.md
|   `-- SECURITY_NOTES.md
|-- back/
|   |-- app/
|   |-- database/
|   |-- lang/
|   |-- routes/
|   |-- Dockerfile
|   `-- README.md
`-- front/
    |-- src/
    |-- Dockerfile
    `-- README.md
```

## Local Setup

### Docker Demo Setup

This repository includes a simple Docker Compose setup for local evaluation.

Services:

- `mysql`: MySQL 8.4 for demo data
- `backend`: Laravel API served with `php artisan serve`
- `frontend`: Vue/Vite dev server

Default ports:

- frontend: `5173`
- backend API: `8000`
- mysql: `3306`

Copy the example environment files:

```powershell
copy back\.env.example back\.env
copy front\.env.example front\.env
```

Build and start the containers:

```powershell
docker compose up --build -d
```

If you want to install dependencies manually inside the containers:

```powershell
docker compose exec backend composer install
docker compose exec frontend npm install
```

Generate local application secrets inside the backend container:

```powershell
docker compose exec backend php artisan key:generate --force
docker compose exec backend php artisan jwt:secret --force
```

Run migrations and seed the demo database:

```powershell
docker compose exec backend php artisan migrate:fresh --seed
```

Access the application:

- frontend: [http://127.0.0.1:5173](http://127.0.0.1:5173)
- backend API: [http://127.0.0.1:8000/api](http://127.0.0.1:8000/api)
- backend root: [http://127.0.0.1:8000](http://127.0.0.1:8000)

Stop the environment:

```powershell
docker compose down
```

Reset containers and volumes:

```powershell
docker compose down -v
```

### Non-Docker Setup

#### 1. Backend

```powershell
cd back
composer install
copy .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate:fresh --seed
php artisan serve
```

Backend default URL:

```text
http://127.0.0.1:8000
```

#### 2. Frontend

```powershell
cd front
npm install
copy .env.example .env
npm run dev
```

Frontend expects the API at:

```text
http://127.0.0.1:8000/api
```

## Demo Credentials

- email: `demo@example.com`
- password: `password`

## Screenshots

Placeholder section for sanitized screenshots:

- login screen
- dashboard
- users list
- customers list
- projects list
- estimate detail
- quote detail

## Security and Sanitization Notes

- all seeded data is fictional
- `.env` files and runtime secrets are not included
- private keys, uploads, logs, caches, and commercial assets were removed
- proposal PDF and spreadsheet export flows were removed from the public version
- this repository should be treated as a safe demo codebase, not as a production deployment package

See:

- [docs/SECURITY_NOTES.md](/D:/Programação/GitHub/smart-budget-platform/docs/SECURITY_NOTES.md)

## What This Demonstrates Technically

- separation of concerns across controllers, requests, resources, services, and models
- permission-aware backend and frontend integration
- API-driven form and table rendering
- reusable component design in Vue
- practical CRUD and dashboard implementation
- sanitization and scope reduction of a private system into a public engineering sample
