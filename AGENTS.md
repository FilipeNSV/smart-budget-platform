# AGENTS.md

## Project Context

This repository is a public showcase version of a larger private/commercial fullstack application.

The original application was built with:

- Laravel API backend
- Vue 3 SPA frontend
- Tailwind CSS
- RESTful API patterns
- Authentication
- RBAC/permissions
- Dynamic menus
- Reusable form/table components
- Audit logging
- Business workflows related to project and estimate management

This public repository must demonstrate engineering quality, architecture, maintainability, and fullstack skills without exposing proprietary business logic or private client information.

---

## Main Goal

Transform this codebase into a clean, safe, public portfolio repository named:

`smart-budget-platform`

The goal is not to publish the full commercial product.

The goal is to publish a simplified and sanitized version that demonstrates:

- Laravel architecture
- Vue 3 architecture
- Authentication flow
- RBAC/permissions
- Dynamic menus
- CRUD patterns
- Reusable frontend components
- API resource patterns
- Validation and authorization
- Audit logging
- Basic project/customer management
- A simplified demo module for estimates/quotes, if safe

---

## Absolute Restrictions

Do not expose or preserve any of the following in the public version:

- Real company names
- Real client names
- Real emails
- Real phones
- Real CNPJs
- Real CPFs
- Real addresses
- Real URLs
- Real logos or brand assets
- Production URLs
- `.env` files
- Private keys
- PEM files
- API tokens
- JWT secrets
- APP_KEY values
- Database passwords
- Real uploaded files
- Real spreadsheets
- Real PDFs
- Commercial proposal templates
- Proprietary pricing rules
- Strategic budget calculation logic
- Real business catalogs
- Real margins
- Real commissions
- Real taxes
- Real logistics rules
- Real optimization rules
- Internal business terminology that reveals the private product

---

## Sanitization Rules

When replacing sensitive content:

- Use fictional names only.
- Use example domains such as `example.com`.
- Use fake companies such as:
  - `Acme Construction`
  - `Northwind Supplies`
  - `Demo Company`
- Use fake users such as:
  - `Demo Admin`
- Use fake project names such as:
  - `Project Atlas`
- Use fake financial data that is simple and clearly demonstrative.
- Replace real images with neutral placeholders.
- Replace brand-specific names with neutral names.

---

## Architecture Preferences

Preserve the existing architectural style when possible.

### Backend should keep

- Controllers for orchestration
- Requests for validation and authorization
- Resources for API response structure
- Services for reusable business/application logic
- Models for persistence and relationships
- Enums for domain values
- Filters for query filtering
- Audit logging where safe

### Frontend should keep

- Vue 3 Composition API patterns where already used
- Pinia for auth/session state
- Vue Router for navigation
- Axios API modules
- Reusable components
- Dynamic forms/tables where safe
- i18n support
- Tailwind styling
- Clean layout structure

---

## Preferred Public Scope

The public repository should focus on:

- Authentication
- User management
- Customer management
- Project management
- Simple permission/RBAC system
- Dynamic menu rendering
- Audit logs
- Simple dashboard
- Optional simplified estimate/quote demo module

### Estimate/Quote Demo Rules

The estimate/quote demo module, if included, must be intentionally simple.

Allowed structure:

- customer
- project
- items
- quantity
- unit price
- subtotal
- simple fixed tax/fee or adjustment
- final total
- status

Do not preserve the original proprietary budget engine.

---

## Modules That Should Be Removed Or Heavily Simplified

Remove or simplify:

- Proprietary budget rules
- Budget templates based on real catalogs
- Proposal PDF generation with commercial layout
- Excel exports that reproduce commercial deliverables
- Company/tenant modules if they expose real company context
- Real dashboard metrics
- Any module depending on:
  - real client data
  - real business operations
  - proprietary business workflows

---

## Repository Quality Goals

The final repository should be easy for a recruiter or engineer to inspect.

Prioritize:

- readability
- consistency
- safe public content
- clean setup
- strong README
- clear folder structure
- working local environment
- useful seed data
- basic tests where possible
- no broken routes
- no dead links
- no sensitive files

---

## Expected Repository Structure

Use this structure:

```txt
smart-budget-platform/
├── backend/
├── frontend/
├── docs/
├── README.md
├── AGENTS.md
└── .gitignore
```

### Optional

```txt
docker-compose.yml
.env.example
docs/ARCHITECTURE.md
docs/SECURITY_NOTES.md
```

---

## Before Editing

For large changes, first provide a plan.

Do not make broad destructive changes without explaining:

- what will be removed
- what will be kept
- what will be simplified
- what risks are being addressed

---

## Before Finalizing

Run or suggest checks for:

- secrets
- real names
- real domains
- `.env`
- `.pem`
- `dist`
- `vendor`
- `node_modules`
- logs
- uploads
- production URLs
- real assets
- broken imports
- broken routes
- failing builds
- failing tests

---

## Repository Cleanup Rules

The public repository must NOT contain:

- `vendor/`
- `node_modules/`
- `dist/`
- generated builds
- cache files
- logs
- IDE metadata
- uploaded files
- private spreadsheets
- proposal assets from the commercial application

---

## Git Rules

This repository should use a fresh Git history.

Do not preserve original repository history if it contains:

- secrets
- branding
- uploads
- PDFs
- production assets
- credentials
- private operational files

Prefer creating a clean public repository from sanitized source files only.

---

## Documentation Expectations

The repository should contain:

- a strong root README
- local setup instructions
- architecture overview
- security/sanitization notes when useful
- realistic but fictional demo credentials
- screenshots only from sanitized environments

Do not use marketing-heavy language.

The tone should be technical, practical, and professional.

---

## Communication Style

Be direct and practical.

When proposing changes, group them by:

- backend
- frontend
- documentation
- security/sanitization
- tests/build

Avoid unnecessary rewrites when a safe simplification is enough.