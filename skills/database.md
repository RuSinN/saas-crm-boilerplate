# Database Rules (PostgreSQL)

- Use UUID for primary keys
- Prefer simple schema for MVP
- Avoid premature optimization
- Use DBAL for complex queries (filters, pagination)
- Use ILIKE for case-insensitive search
- Avoid tight coupling between modules at DB level
- Foreign keys allowed but avoid cascade delete by default
- Index fields used for filtering (email, name, etc.)