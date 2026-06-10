# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

PHP Symfony 7.4 equipment/inventory management system. Monolithic MVC app with PostgreSQL, Doctrine ORM, and server-side Twig templates.

## Common Commands

```bash
# Start the database (required before running the app)
docker compose up -d

# Install dependencies
composer install

# Run database migrations
php bin/console doctrine:migrations:migrate

# Start the dev server
symfony serve
# or
php -S localhost:8000 -t public/

# Clear cache
php bin/console cache:clear

# Run tests
php bin/phpunit

# Run a single test file
php bin/phpunit tests/path/to/FooTest.php

# Create a new user (CLI command)
php bin/console app:crear-usuario

# Import inventory from spreadsheet
php bin/console app:importar-inventario <file>

# Generate entity/CRUD (dev)
php bin/console make:entity
php bin/console make:crud
```

## Architecture

Standard Symfony MVC — no microservices, no API layer.

**Request flow:** Route → Controller → Repository (Doctrine) → Twig template

**Domain:** `src/Entity/` holds 10 Doctrine entities. The central entity is `Equipament` (an inventory item), linked to `Marca` (brand), `TipoEquipo` (type), `Location`, `EstadoEquipo` (status), and `Persona` (assigned person). `SystemUser` is the authentication entity.

**Controllers** in `src/Controller/` follow a consistent CRUD pattern: index, new, show, edit, delete. Each controller has a matching form type in `src/Form/` and a Twig directory under `templates/`.

**Commands** in `src/Command/` handle batch operations (`ImportarInventarioCommand` uses PHPSpreadsheet for Excel imports).

**Timestamps** are managed automatically via StofDoctrineExtensions (Timestampable behaviour on entities).

## Infrastructure

- **Database:** PostgreSQL 16, defined in `compose.yaml`. Credentials come from `.env` / `.env.local`.
- **Frontend:** Asset Mapper (no webpack/npm build step). Stimulus controllers for JS interactivity, Turbo for navigation.
- **Auth:** Symfony Security Bundle — login at `/login` via `SecurityController`.

## Testing

PHPUnit 12.5, configured in `phpunit.xml.dist`. Tests run in strict mode: deprecations, notices, and warnings are treated as errors.

```bash
php bin/phpunit                        # all tests
php bin/phpunit --filter testFooBar    # single test by name
```

## Environment Setup

Copy `.env` to `.env.local` and set `DATABASE_URL` for your local PostgreSQL instance (or use the Docker Compose service).
