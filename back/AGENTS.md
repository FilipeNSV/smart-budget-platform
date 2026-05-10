# AGENTS.md

## Global Rules

- This directory contains the Laravel backend application.
- The backend is responsible for authentication, persistence, validations, business rules, budget calculations, exports, and PDF generation.
- The frontend consumes the API and depends on response formats defined in `app/Http/Resources/Api`.
- Preserve the API response contract used by the frontend:
  - `status`
  - `fields`
  - `result`
  - `metadata` (when necessary)
  - `count` (for paginated lists)
- API resources use UUIDs for route model binding when the model uses `App\Traits\HasUuid`.
- Do NOT move financial calculations to the frontend. All business logic must remain in the backend.

---

## Critical Rules

- Do NOT break the API response contract.
- Do NOT move business logic to the frontend.
- Do NOT refactor code without explicit request.
- Do NOT introduce new architectural patterns unless explicitly requested.
- Do NOT change financial calculation logic without proper validation.
- Indirect cost MUST be calculated using labor only.
- Ensure that any change does NOT break existing exports (Excel) or PDF generation.

---

## Domain Context

This is a pricing system responsible for calculating project budgets.

The system handles:
- Direct cost calculation
- Indirect cost calculation
- Final price calculation

These values directly impact real financial decisions.

Any modification must be done carefully to avoid inconsistencies, incorrect pricing, or regressions.

---

## Agent Behavior

- Always analyze the impact before making changes.
- Prefer small, safe, and incremental modifications.
- Avoid unnecessary refactoring or structural changes.
- Reuse existing patterns and architecture.
- Ask for clarification when requirements are unclear.
- Do NOT assume missing requirements.
- Prioritize system stability over code improvements.

---

## Backend Rules

- The application uses PHP 8.2+ and Laravel 12.

### Dependencies

- Main observed dependencies:
  - `tymon/jwt-auth`
  - `laravel/sanctum`
  - `barryvdh/laravel-dompdf`
  - `maatwebsite/excel`
  - `laravel/pint`
  - `phpunit/phpunit`

---

### Routing

- API routes are defined in `routes/api.php`.
- Public login route: `POST auth/login`.
- All other routes are protected using:
  ```php
  Route::middleware('auth:api')->group(...)