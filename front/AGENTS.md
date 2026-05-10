# AGENTS.md

## Global Rules

- This directory contains the Vue/Vite frontend application.
- The frontend is a SPA that consumes the Laravel API located at `../back`.
- The API base URL is provided via `VITE_API_URL`.
- The frontend consumes the API contract:
  - `status`
  - `fields`
  - `result`
  - `metadata`
  - `count`
- Tables, filters, and forms are dynamically built from schemas returned in `fields`.
- Domain operations and financial calculations must always come from the backend.

---

## Critical Rules

- Do NOT break compatibility with backend API responses.
- Do NOT change the expected structure of `status`, `fields`, `result`, `metadata`, or `count`.
- Do NOT implement business logic or financial calculations in the frontend.
- Do NOT create new UI patterns without explicit instruction.
- Do NOT duplicate logic already implemented in the backend.
- Do NOT modify request/response structure without verifying backend compatibility.

---

## Domain Context

This frontend is part of a pricing system.

It is responsible for:
- Displaying budget data
- Rendering dynamic forms and tables
- Interacting with backend APIs

All financial calculations and business rules are handled by the backend.

The frontend must reflect backend data accurately without introducing inconsistencies.

---

## Agent Behavior

- Always analyze impact before making changes.
- Prefer minimal and safe modifications.
- Reuse existing components and patterns.
- Avoid unnecessary UI or structural changes.
- Ask for clarification when requirements are unclear.
- Do NOT assume behavior not explicitly defined by the backend.

---

## Backend Integration Rules

- The backend is located in `../back`.
- All HTTP requests must follow endpoints defined in `back/routes/api.php`.
- Resources are identified by `uuid` in detail, update, delete, and related operations.
- Any change in backend contract must be validated against frontend usage.

---

## Frontend Rules

### Stack

- Vue 3
- Vite
- Vue Router
- Pinia
- Vue I18n
- Axios
- Tailwind CSS 4
- ApexCharts
- SweetAlert2
- Font Awesome

---

### Core Structure

- Entry point: `src/main.js`
- `src/main.js` registers:
  - Pinia
  - Router
  - i18n
  - Global components
  - Global `fa-icon` component
- Vite configuration: `vite.config.js`
- Alias `@` points to `src`
- Main CSS imports Tailwind from `src/assets/main.css`

---

### Routing

- Routes are defined in `src/router/index.js`
- Protected routes use:
  ```js
  meta: { requiresAuth: true }