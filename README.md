# CRM SaaS Boilerplate

A production-ready, multi-tenant CRM boilerplate built with **Symfony 7**, **PHP 8.2+**, **PostgreSQL**, and **Vue 3**. Designed with Hexagonal Architecture and API-first principles.

---

## Features

- **Multi-tenant isolation** — all data is scoped by company, enforced server-side
- **JWT authentication** with role-based access control (`ROLE_ADMIN` / `ROLE_USER`)
- **Hexagonal Architecture** — domain layer is framework-independent
- **Full CRUD modules** — Users, Customers, Contacts, Companies
- **OpenAPI documentation** via NelmioApiDocBundle
- **Vue 3 frontend** with Pinia state management and Vue Router
- **Functional test suite** with PHPUnit
- **Dockerized** — one command to get running

---

## Tech Stack

| Layer          | Technology                                      |
|----------------|-------------------------------------------------|
| Backend        | PHP 8.2+, Symfony 7, Doctrine ORM               |
| Database       | PostgreSQL 16                                   |
| Auth           | JWT (LexikJWTAuthenticationBundle)              |
| API Docs       | NelmioApiDocBundle (OpenAPI)                    |
| Frontend       | Vue 3, Vite, Pinia, Vue Router, Bootstrap       |
| Infrastructure | Docker, Nginx, PHP-FPM                          |
| Testing        | PHPUnit 11                                      |

---

## Project Structure

```
.
├── backend/               # Symfony 7 application
│   └── src/
│       ├── Auth/          # Authentication module
│       ├── Company/       # Company management
│       ├── Contact/       # Contact management
│       ├── Customer/      # Customer management
│       ├── User/          # User management
│       └── Shared/        # Cross-cutting utilities
├── frontend/              # Vue 3 application
├── docker/                # Docker configuration (Nginx, PHP)
└── docker-compose.yml
```

Each module follows the same layered structure:

```
Module/
├── Application/
│   ├── DTO/               # Input/output data transfer objects
│   └── UseCase/           # Application use cases
├── Domain/
│   ├── Model/             # Domain entities (no framework deps)
│   ├── Repository/        # Repository interfaces
│   └── Exception/
└── Infrastructure/
    ├── Http/Controller/   # Symfony controllers (thin)
    └── Persistence/       # Doctrine entities & repositories
```

---

## Getting Started

### Prerequisites

- Docker & Docker Compose
- Node.js 18+ and npm (for frontend development)
- Composer (for backend development outside Docker)

### Installation

```bash
# Clone the repository
git clone https://github.com/RuSinN/saas-crm-boilerplate.git
cd saas-crm-boilerplate
```

**Backend — install PHP dependencies**

```bash
cd backend
composer install
cd ..
```

Or inside the container if you prefer not to install Composer locally:

```bash
docker compose run --rm php composer install
```

**Frontend — install JS dependencies**

```bash
cd frontend
npm install
cd ..
```

**Start the containers**

```bash
docker compose up -d
```

**Run database migrations**

```bash
docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
```

**Generate JWT keys**

```bash
docker compose exec php php bin/console lexik:jwt:generate-keypair
```

The API will be available at `http://localhost:8080`.

### Create an admin user

```bash
docker compose exec php php bin/console app:create-user
```

### Frontend development server

```bash
cd frontend
npm run dev
```

---

## API Documentation

Once running, OpenAPI docs are available at:

```
http://localhost:8080/api/doc
```

All endpoints require a `Bearer` JWT token in the `Authorization` header (except `/api/login`).

---

## Running Tests

```bash
docker compose exec php php bin/phpunit
```

Tests run against a dedicated test database and use real HTTP calls — no mocks unless strictly necessary.

---

## Architecture Principles

- **Domain layer** has zero dependencies on Symfony or Doctrine
- **Controllers** are thin — they validate input and delegate to use cases
- **companyId** is never accepted from client input — always derived from the authenticated user
- **Cross-tenant access** returns `404`, not `403`
- **Repository interfaces** live in Domain; implementations live in Infrastructure

---

## Modules

| Module    | Endpoints                                      |
|-----------|------------------------------------------------|
| Auth      | `POST /api/login`                              |
| Users     | CRUD — `/api/users`                            |
| Customers | CRUD — `/api/customers`                        |
| Contacts  | CRUD — `/api/contacts`                         |
| Companies | CRUD — `/api/companies`                        |

---

## License

Proprietary. All rights reserved.
