# Architecture Rules (Hexagonal / DDD)

- Use hexagonal architecture
- Domain layer must be pure PHP (no Symfony, Doctrine, or external dependencies)
- Application layer contains:
  - Use cases
  - DTOs
  - Ports (interfaces)
- Infrastructure layer contains:
  - Controllers
  - Doctrine entities
  - External services
- Controllers must be thin (no business logic)
- Use cases orchestrate all business logic
- Repositories:
  - Interfaces in Domain
  - Implementations in Infrastructure
- Never couple modules directly (use IDs or ports)
- Prefer immutability where possible