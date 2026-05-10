# Architecture Notes

## Overview

This repository is a simplified fullstack application with:

- a Laravel API in `back/`
- a Vue 3 SPA in `front/`

The frontend consumes backend responses shaped around three main payload blocks:

- `fields`
- `result`
- `metadata`

This allows the UI to stay relatively generic in list/detail/form screens.

## Backend

Main conventions:

- `Controllers`: request orchestration
- `Requests`: validation and authorization
- `Resources`: response structure for the SPA
- `Services`: reusable application logic
- `Models`: persistence and relationships
- `Enums`: constrained domain values
- `Filters`: query filtering helpers where applicable

Main public modules currently exposed:

- auth
- users
- customers
- projects
- budgets as simplified estimates
- project proposals as simplified quotes
- logs
- dashboard

## Frontend

Main conventions:

- `views/`: page-level screens
- `api/`: resource-specific HTTP modules
- `stores/`: global state such as auth
- `router/`: route definitions and auth guard
- `components/elements/`: reusable UI primitives
- `components/layout/`: panel shell and page wrappers
- `locales/`: `pt-BR` and `en`

Important preserved pieces:

- Pinia auth store
- Axios interceptor
- route guard
- `FormGenerator`
- `FiltersGenerator`
- `Table`
- `Pagination`

## Data Flow

Typical flow:

1. frontend route loads a view
2. the view calls an `api/*.js` module
3. backend controller delegates validation to a request
4. controller loads models and optional services
5. resource returns `fields`, `result`, and `metadata`
6. frontend renders the response using reusable components

## Simplified Estimate/Quote Design

The original commercial budget engine was removed.

The public demo keeps only:

- items
- quantity
- unit price
- subtotal
- simple adjustment
- total

This keeps the workflow understandable without exposing strategic logic.
