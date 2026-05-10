# Smart Budget Platform - Frontend

SPA em Vue 3 do repositório público `smart-budget-platform`.

## Escopo

- login
- layout do painel
- menu dinâmico
- CRUD de usuários, clientes e projetos
- dashboard demo
- módulo demo de estimates e quotes
- i18n `pt-BR` e `en`

## Requisitos

- Node.js 20+
- npm

## Setup local

```bash
npm install
copy .env.example .env
npm run dev
```

## Ambiente padrão

```env
VITE_API_URL=http://127.0.0.1:8000/api
VITE_APP_NAME="Smart Budget Platform"
```

## Observações

- o frontend espera o backend em `http://127.0.0.1:8000`
- o token é armazenado em `localStorage`
- o interceptor Axios envia `Authorization: Bearer <token>`
- o login demo usa as credenciais do seed do backend
