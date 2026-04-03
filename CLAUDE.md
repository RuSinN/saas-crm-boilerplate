# CLAUDE.md

## Project Overview
This project is a modern CRM SaaS built with Symfony 7, PHP 8.2+, PostgreSQL, and Vue 3.
The goal is to build a scalable, maintainable, and production-ready CRM.

## Core Principles
- Hexagonal Architecture
- API-first design
- Backend/frontend separation
- Domain must be framework-independent
- Clean, maintainable, scalable code

## Tech Stack

### Backend
- PHP 8.2+
- Symfony 7
- Doctrine ORM
- PostgreSQL
- JWT authentication
- Symfony Messenger
- Redis

### Frontend
- Vue 3 (Composition API)
- Vite
- Pinia
- Vue Router
- Bootstrap or Tailwind

### Infrastructure
- Docker
- Nginx
- PHP-FPM
- PostgreSQL

## Architecture Rules
- Domain layer must not depend on Symfony or Doctrine
- Controllers must not contain business logic
- Use DTOs for input/output
- Repositories must be interfaces in Domain/Application
- Infrastructure implements interfaces

## Modules (MVP)
- Auth
- Users
- Customers
- Contacts

## Coding Guidelines
- Prefer explicit use cases
- Avoid fat controllers
- Use Value Objects when meaningful
- Keep code readable and extendable

## Working Instructions
- Always read PLAN.md and task file before coding
- Do not introduce unrelated changes
- Respect module boundaries
- Update DEV_LOG.md after completing tasks

## Important
This is not a prototype. Code must be scalable and maintainable.