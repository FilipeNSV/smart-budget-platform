# Security and Sanitization Notes

## Purpose

This repository is a sanitized public showcase derived from a larger private application.

The public version is intended to demonstrate engineering quality without exposing sensitive material.

## Removed from the Public Version

- real `.env` files
- secrets and runtime credentials
- JWT secrets and app keys
- private keys and PEM files
- uploads and operational files
- logs and caches
- generated build artifacts
- proposal PDF assets
- spreadsheet export flows
- proprietary pricing logic
- commercial templates and catalogs

## Data Policy

Only fictional demo data should remain in the repository.

Examples used in the seed:

- `Demo Admin`
- `demo@example.com`
- `Acme Construction`
- `Northwind Supplies`
- `Project Atlas`

## Expected Review Checks

Before publishing or updating the public repository, review:

- `.env`
- `.pem`
- logs
- uploads
- screenshots
- generated exports
- real domains
- real emails
- real phone numbers
- real identifiers
- private assets

## Current Limitations

- this repository still uses `back/` and `front/` directory names instead of `backend/` and `frontend/`
- dependency lockfiles may still contain third-party maintainer metadata, which is normal package metadata and not project-private data

## Local Development Guidance

- use `.env.example` as the starting point
- prefer local SQLite for quick setup
- do not commit local `.env`, generated files, or runtime data back into the repository
