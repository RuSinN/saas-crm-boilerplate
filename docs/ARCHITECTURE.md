# ARCHITECTURE

## Pattern
Hexagonal Architecture

## Layers
- Domain
- Application
- Infrastructure

## Rule
Domain must not depend on external frameworks.

## Structure

src/
  User/
    Domain/
    Application/
    Infrastructure/
  Customer/
    Domain/
    Application/
    Infrastructure/
  Contact/
    Domain/
    Application/
    Infrastructure/