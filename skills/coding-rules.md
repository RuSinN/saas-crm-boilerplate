# Coding Rules

- Do not put business logic in controllers
- Always create a UseCase per action
- Always use DTOs for input/output
- Do not expose internal models in API responses
- Use domain/application exceptions (not HTTP exceptions)
- Controllers map exceptions to HTTP responses
- Keep classes small and single-purpose
- Avoid duplication between CLI, HTTP and services
- Prefer explicit code over magic