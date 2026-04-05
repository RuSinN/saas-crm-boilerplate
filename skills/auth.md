# Authentication Rules

- Use JWT (LexikJWTAuthenticationBundle)
- Stateless API
- /api/login is PUBLIC
- All other /api routes require authentication
- Do not implement refresh tokens unless explicitly requested
- Token generation must go through an Application port
- Do not couple UseCases with Symfony Security directly