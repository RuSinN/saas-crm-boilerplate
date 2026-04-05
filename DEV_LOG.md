# DEV LOG

## Current Phase
Backend — companyId sourcing cleaned up

## Last Update
2026-04-05 (companyId trust boundary)

## Completed
- Project definition
- Architecture design
- TODO-001: Symfony 7 backend bootstrap + hexagonal module structure
- TODO-003: Docker environment (nginx, php-fpm, postgres)
- TODO-004: JWT authentication implementation (see below)
- TODO-005: Users module CRUD (see below)
- TODO-006: Customers module CRUD (see below)
- TODO-007: Contacts module CRUD (see below)
- TODO-002: Vue 3 frontend bootstrap (see below)
- TODO-005 (frontend): Users module CRUD UI (see below)
- TODO-006 (frontend): Customers module CRUD UI (see below)
- TODO-007 (frontend): Contacts module CRUD UI (see below)
- Contacts UX: customer name resolution in table + customer selector in form (see below)
- OpenAPI documentation via NelmioApiDocBundle (see below)
- Frontend UI/UX polish (see below)
- TODO-008: Company module — multi-tenant foundation (see below)
- TODO-009: Attach Company to User — companyId in domain, persistence, JWT (see below)
- Tenant isolation for Users — all read/write operations scoped by companyId from JWT (see below)
- Tenant isolation for Contacts + Customers — same pattern; companyId added to domain, persistence, DTOs; all queries scoped (see below)
- Frontend multi-tenant adaptation — no form sends companyId; companyId comes from auth context only; ContactFilters uses customer name dropdown (see below)
- Role-based permissions — ROLE_ADMIN required for all write operations; ROLE_USER read-only (see below)
- Frontend role-based UI — write actions hidden for non-admins; roles decoded from JWT in auth store (see below)
- Dashboard — real metrics and recent activity fetched from existing APIs (see below)
- Toast notification system — global success/error feedback for all CRUD operations (see below)
- companyId trust boundary — company validation moved out of CreateUserUseCase and into CreateUserCommand (see below)

## TODO-004 — JWT Auth Details

### Packages added
- `doctrine/doctrine-bundle` ^2.18
- `doctrine/orm` ^3.6
- `doctrine/doctrine-migrations-bundle` ^3.7
- `symfony/security-bundle` ^7.2
- `lexik/jwt-authentication-bundle` ^3.2

### Architecture decisions
- **Domain User model** (`User/Domain/Model/User.php`) is pure PHP — zero Symfony/Doctrine deps
- **UserEntity** (`User/Infrastructure/Persistence/UserEntity.php`) lives in Infrastructure, has Doctrine attributes and implements Symfony's `UserInterface` + `PasswordAuthenticatedUserInterface` — used by the Symfony Security layer only
- **DoctrineUserRepository** maps UserEntity ↔ domain User, implements `UserRepositoryInterface` (domain interface)
- **LoginUseCase** uses `password_verify()` (pure PHP) for credential checking — no Symfony hasher dependency in the application layer
- **TokenGeneratorInterface** is an application-layer port; `LexikTokenGenerator` in Infrastructure implements it using Lexik's `JWTTokenManagerInterface`
- **SecurityUser** is a lightweight in-memory `UserInterface` adapter used only during JWT creation — never persisted
- Login endpoint (`POST /api/login`) is handled by a custom controller (no `json_login` firewall shortcut) — keeps DTOs and use case explicit

### Flow
```
POST /api/login
  → LoginController (Infrastructure)
    → LoginInputDTO
    → LoginUseCase (Application)
      → UserRepositoryInterface (domain interface)
      → password_verify()
      → TokenGeneratorInterface (application port)
        → LexikTokenGenerator (Infrastructure)
    → LoginOutputDTO { token }
  → JsonResponse { token }
```

### JWT firewall (stateless)
- All `^/api` routes require `IS_AUTHENTICATED_FULLY` except `/api/login` (PUBLIC_ACCESS)
- JWT keys generated via `lexik:jwt:generate-keypair` → `config/jwt/`
- JWT passphrase set in `.env`

### Database
- Table `users`: id (varchar 36), email (varchar 180, unique), password, roles (json)
- Migration generated + applied

### Dev user seeding
- `php bin/console app:user:create <email> <password>`
- Located at `User/Infrastructure/Console/CreateUserCommand.php`
- Validates email format and minimum password length (6 chars)
- Guards against duplicate emails
- Hashes password with `password_hash(PASSWORD_BCRYPT)` — consistent with `password_verify()` in LoginUseCase
- No fixtures bundle added — a console command is sufficient and avoids an extra dependency

## Decisions
- Hexagonal architecture
- Symfony + Vue 3
- API-first
- Module namespace: `App\<Module>\<Layer>\...` (e.g. `App\User\Domain\Model\User`)
- Domain layer excluded from Symfony's service container (plain PHP, no framework deps)
- Each module owns its routes — imported into `config/routes.yaml` per module

## Structure (backend/src/)
```
src/
├── Kernel.php
├── Auth/
│   ├── Application/
│   │   ├── DTO/       LoginInputDTO | LoginOutputDTO
│   │   ├── Port/      TokenGeneratorInterface
│   │   └── UseCase/   LoginUseCase
│   └── Infrastructure/
│       ├── Security/  LexikTokenGenerator | SecurityUser
│       └── Http/      Controller/LoginController | routes.yaml
├── User/
│   ├── Domain/
│   │   ├── Model/      User
│   │   └── Repository/ UserRepositoryInterface
│   └── Infrastructure/
│       └── Persistence/ UserEntity | DoctrineUserRepository
├── Customer/  (same layout, pending)
└── Contact/   (same layout, pending)
```

## TODO-005 — Users CRUD Details

### Endpoints
| Method | Path | Description |
|--------|------|-------------|
| POST   | /api/users | Create user |
| GET    | /api/users | List users (paginated, filterable) |
| GET    | /api/users/{id} | Get user by ID |
| PUT    | /api/users/{id} | Update user (partial) |
| DELETE | /api/users/{id} | Delete user |

### Query params for list
- `page` (default 1), `limit` (default 20, max 100)
- `email` — partial match
- `role` — substring match against roles JSON

### Architecture decisions
- **One controller per action** — keeps each class small and single-purpose
- **Domain exceptions** (`UserNotFoundException`, `UserEmailAlreadyExistsException`) thrown in use cases, caught in controllers → mapped to 404 / 409
- **`password_hash(PASSWORD_BCRYPT)`** used in `CreateUserUseCase` and `UpdateUserUseCase` — no Symfony hasher dependency; consistent with `password_verify()` in `LoginUseCase`
- **DBAL QueryBuilder** (native SQL) used for `findPaginated` and `countAll` — PostgreSQL's `json` type requires `::text` cast for `LIKE` which isn't expressible in DQL without custom functions; other repository methods keep ORM
- **`Shared/Infrastructure/UuidGenerator`** extracted as a static utility — UUID generation is needed by all modules, not just User
- **`CreateUserCommand`** refactored to delegate to `CreateUserUseCase` — removes duplicated password-hashing logic; CLI-level guards (email format, min length) remain in the command
- **No migration needed** — `users` table already had all required columns from TODO-004
- **Output DTOs never expose `hashedPassword`** — serialization is limited to id, email, roles

### Structure added
```
src/
├── Shared/
│   └── Infrastructure/
│       └── UuidGenerator.php
├── User/
│   ├── Domain/
│   │   ├── Exception/  UserNotFoundException | UserEmailAlreadyExistsException
│   │   ├── Model/      User  (+ changeEmail/changePassword/changeRoles)
│   │   └── Repository/ UserRepositoryInterface  (+ findById/findPaginated/countAll/update/delete)
│   ├── Application/
│   │   ├── DTO/        UserOutputDTO | PaginatedUsersOutputDTO | CreateUserInputDTO | UpdateUserInputDTO | ListUsersInputDTO
│   │   └── UseCase/    CreateUserUseCase | GetUserUseCase | ListUsersUseCase | UpdateUserUseCase | DeleteUserUseCase
│   └── Infrastructure/
│       ├── Console/    CreateUserCommand  (refactored to use CreateUserUseCase)
│       ├── Http/       routes.yaml | Controller/{Create,Get,List,Update,Delete}UserController
│       └── Persistence/ UserEntity (+ setters) | DoctrineUserRepository (+ all methods)
```

## TODO-006 — Customers CRUD Details

### Endpoints
| Method | Path | Description |
|--------|------|-------------|
| POST   | /api/customers | Create customer |
| GET    | /api/customers | List customers (paginated, filterable) |
| GET    | /api/customers/{id} | Get customer by ID |
| PUT    | /api/customers/{id} | Update customer (partial) |
| DELETE | /api/customers/{id} | Delete customer |

### Query params for list
- `page` (default 1), `limit` (default 20, max 100)
- `name` — case-insensitive partial match (`ILIKE`)
- `email` — case-insensitive partial match
- `phone` — case-insensitive partial match

### Architecture decisions
- **Same hexagonal layout as User module** — Domain / Application / Infrastructure separation, one controller per action
- **Customer domain model** has `id`, `name`, `email`, `phone` (nullable), `createdAt`, `updatedAt` — pure PHP, zero framework deps
- **`createdAt` / `updatedAt` set at creation time** in `CreateCustomerUseCase` using `new \DateTimeImmutable()`; `updatedAt` is bumped by domain mutators (`changeName`, `changeEmail`, `changePhone`)
- **DBAL QueryBuilder** reused for `findPaginated` / `countAll` (consistent with User module); filters use PostgreSQL `ILIKE` for case-insensitive string matching without extra lower() wrappers
- **`null` means "don't change"** in `UpdateCustomerInputDTO` — same convention as User; clearing phone is not supported in this MVP version
- **Migration** (`Version20260404163500`) creates `customers` table with `id`, `name`, `email` (unique), `phone`, `created_at`, `updated_at`; generated and applied inside the container due to host volume permission constraints

### Structure added
```
src/
├── Customer/
│   ├── Domain/
│   │   ├── Exception/  CustomerNotFoundException | CustomerEmailAlreadyExistsException
│   │   ├── Model/      Customer
│   │   └── Repository/ CustomerRepositoryInterface
│   ├── Application/
│   │   ├── DTO/        CustomerOutputDTO | PaginatedCustomersOutputDTO | CreateCustomerInputDTO | UpdateCustomerInputDTO | ListCustomersInputDTO
│   │   └── UseCase/    CreateCustomerUseCase | GetCustomerUseCase | ListCustomersUseCase | UpdateCustomerUseCase | DeleteCustomerUseCase
│   └── Infrastructure/
│       ├── Http/       routes.yaml | Controller/{Create,Get,List,Update,Delete}CustomerController
│       └── Persistence/ CustomerEntity | DoctrineCustomerRepository
migrations/
└── Version20260404163500.php  (customers table)
```

## TODO-007 — Contacts CRUD Details

### Endpoints
| Method | Path | Description |
|--------|------|-------------|
| POST   | /api/contacts | Create contact |
| GET    | /api/contacts | List contacts (paginated, filterable) |
| GET    | /api/contacts/{id} | Get contact by ID |
| PUT    | /api/contacts/{id} | Update contact (partial) |
| DELETE | /api/contacts/{id} | Delete contact |

### Query params for list
- `page` (default 1), `limit` (default 20, max 100)
- `customerId` — exact match (UUID)
- `name` — case-insensitive partial match (`ILIKE`)
- `email` — case-insensitive partial match
- `phone` — case-insensitive partial match

### Architecture decisions
- **`customerId` as plain string in domain** — `Contact` never imports `Customer`; modules are fully decoupled at the domain and infrastructure level. No Doctrine `ManyToOne` on `ContactEntity`.
- **Customer existence validated in Application layer** — `CreateContactUseCase` and `UpdateContactUseCase` inject `CustomerRepositoryInterface` (cross-module dependency is acceptable at Application layer in hexagonal). They throw `CustomerNotFoundException` directly (no extra exception needed).
- **No email uniqueness for contacts** — unlike users/customers, a person can be a contact for multiple customers. No unique index on `contacts.email`.
- **DB-level FK** (`customer_id → customers(id)`) in migration for data integrity without cascade — prevents orphaned contacts; deleting a customer with contacts will fail at DB level until cascade is implemented.
- **422 Unprocessable Entity** for invalid `customerId` (vs 404) — the contact resource itself is not missing; the referenced customer is invalid input.

### Structure added
```
src/
├── Contact/
│   ├── Domain/
│   │   ├── Exception/  ContactNotFoundException
│   │   ├── Model/      Contact
│   │   └── Repository/ ContactRepositoryInterface
│   ├── Application/
│   │   ├── DTO/        ContactOutputDTO | PaginatedContactsOutputDTO | CreateContactInputDTO | UpdateContactInputDTO | ListContactsInputDTO
│   │   └── UseCase/    CreateContactUseCase | GetContactUseCase | ListContactsUseCase | UpdateContactUseCase | DeleteContactUseCase
│   └── Infrastructure/
│       ├── Http/       routes.yaml | Controller/{Create,Get,List,Update,Delete}ContactController
│       └── Persistence/ ContactEntity | DoctrineContactRepository
migrations/
└── Version20260404170000.php  (contacts table + FK to customers)
```

## TODO-002 — Vue 3 Frontend Bootstrap

### Stack
- Vue 3 + Vite 6 + Vue Router 4 + Pinia 2
- Bootstrap 5.3 (npm, imported in main.js)
- No additional UI libraries

### Architecture decisions
- **Module-first structure** — `src/modules/{auth,users,customers,contacts}/` will hold each feature's pages, services and stores as they're built. Shared infrastructure lives in `src/{services,stores,components,layouts,router}/`.
- **Centralized API client** (`src/services/api.js`) — thin fetch wrapper; injects JWT from localStorage on every request, throws `ApiError` on non-2xx responses. All modules call this; components/stores never call `fetch` directly.
- **Auth store** (`src/stores/auth.js`) — Pinia store holding the JWT token; persists to `localStorage`. `isAuthenticated` computed is the single source of truth for the router guard.
- **Router guard** — `beforeEach` redirects unauthenticated users to `/login`; redirects already-authenticated users away from `/login` to `/dashboard`. Protected routes are children of `AuthLayout`.
- **AuthLayout** — wraps all authenticated pages: `Sidebar` (vertical Bootstrap dark nav) + `Topbar` (Bootstrap navbar) + `<main>` content slot via `<RouterView />`.
- **LoginPage** — functional: calls `/api/login`, stores JWT, redirects. Error feedback shown inline.
- **`/api` proxy** in `vite.config.js` — dev server proxies `/api/*` to `http://localhost:8080` so CORS is never an issue during development.

### Structure
```
frontend/
├── index.html
├── vite.config.js
├── package.json
└── src/
    ├── main.js             — mounts app, imports Bootstrap CSS+JS, registers Pinia + Router
    ├── App.vue             — root <RouterView />
    ├── router/index.js     — routes + auth guard
    ├── stores/auth.js      — JWT token state
    ├── services/api.js     — fetch wrapper (JWT injection, error handling)
    ├── layouts/
    │   └── AuthLayout.vue  — sidebar + topbar + content area
    ├── components/
    │   ├── Sidebar.vue     — Bootstrap dark vertical nav
    │   └── Topbar.vue      — Bootstrap navbar + logout
    ├── pages/
    │   ├── LoginPage.vue   — functional login form
    │   └── DashboardPage.vue — stat card placeholders
    └── modules/
        ├── auth/
        ├── users/pages/UsersPage.vue
        ├── customers/pages/CustomersPage.vue
        └── contacts/pages/ContactsPage.vue
```

### Running
```
cd frontend && npm install && npm run dev
# → http://localhost:5173
# /api/* proxied to http://localhost:8080
```

## TODO-005 (frontend) — Users Module CRUD UI

### What was built
```
src/
├── components/
│   └── BaseModal.vue                         — reusable Bootstrap modal wrapper (no Bootstrap JS API)
└── modules/users/
    ├── services/usersService.js              — API calls (list, create, update, delete)
    ├── stores/usersStore.js                  — Pinia store: state + CRUD actions
    ├── components/
    │   ├── UserFilters.vue                   — email + role filter bar
    │   ├── UserTable.vue                     — table with badges and action buttons
    │   └── UserForm.vue                      — create/edit form (password optional in edit)
    └── pages/UsersPage.vue                   — orchestration page
```

### Architecture decisions
- **Service layer** (`usersService.js`) — pure functions wrapping `api.js`; no state, no Vue. Easy to test in isolation.
- **Store** (`usersStore.js`) — owns all state (users list, pagination, filters, loading, error). Page never calls the API directly; components never call the store directly for data — they receive props and emit events.
- **`BaseModal.vue`** — shared modal wrapper using `<Teleport to="body">` and Bootstrap CSS classes only. No `new bootstrap.Modal(...)` needed; toggled by a reactive `show` prop. Will be reused by Customers and Contacts.
- **`UserForm`** single component for create and edit — `user` prop `null` = create mode; password required only in create mode. `watch` re-syncs fields when parent swaps the user prop.
- **Inline delete confirmation** — second `BaseModal` instance in `UsersPage`; no third-party confirm dialog.
- **Roles** — ROLE_USER is always present and its checkbox is disabled; ROLE_ADMIN can be toggled.
- **Pagination** — footer rendered only when `pages > 1`; store handles page reset on filter change.

## TODO-006 (frontend) — Customers Module CRUD UI

### Structure added
```
src/modules/customers/
├── services/customersService.js    — API calls (list, create, update, delete)
├── stores/customersStore.js        — Pinia store: state + CRUD actions
├── components/
│   ├── CustomerFilters.vue         — name + email + phone filter bar
│   ├── CustomerTable.vue           — table with phone column, edit/delete actions
│   └── CustomerForm.vue            — create/edit form (phone optional)
└── pages/CustomersPage.vue         — orchestration page
```

### Decisions
- Identical pattern to Users module — same service/store/page/component split.
- `BaseModal` reused directly — no changes needed.
- `phone` treated as optional in form: omitted from payload when blank (backend treats missing phone as null).
- No new shared components introduced — the modules are structurally identical enough that duplication is acceptable and keeps each module self-contained.

## TODO-007 (frontend) — Contacts Module CRUD UI

### Structure added
```
src/modules/contacts/
├── services/contactsService.js     — API calls (list, create, update, delete)
├── stores/contactsStore.js         — Pinia store: state + CRUD actions
├── components/
│   ├── ContactFilters.vue          — customerId + name + email + phone filter bar
│   ├── ContactTable.vue            — table with customerId in monospace, edit/delete actions
│   └── ContactForm.vue             — create/edit form (customerId + name required; email + phone optional)
└── pages/ContactsPage.vue          — orchestration page
```

### Decisions
- Identical pattern to Users and Customers — no new patterns introduced.
- `customerId` displayed as `<code>` in the table for readability; plain text input in the form.
- `email` and `phone` optional in both create and edit — omitted from payload when blank, consistent with backend behaviour.
- Customer name lookup not implemented (out of scope for this task); `customerId` UUID is sufficient for the MVP.
- `BaseModal` reused without changes — all three modules share the same modal component.

## Contacts UX — Customer Integration

### Changes
- **`ContactsPage.vue`** — on mount, calls `customersService.list({ page: 1, limit: 100 })` in parallel with `loadContacts()`. Builds a `Map<id, name>` (`customersMap`) and keeps the raw `customers` array. Both are passed as props to child components.
- **`ContactTable.vue`** — new `customersMap` prop; Customer column shows resolved name when found, falls back to `<code>` UUID if not (customer deleted or beyond the 100-item load window).
- **`ContactForm.vue`** — new `customers` prop; `customerId` field replaced with a `<select>` populated from the customers list; pre-selects the current customer in edit mode.

### Decisions
- **Page-level fetch, not a new store** — the customer list is needed only on the Contacts page and is fetched once. Adding a dedicated `customerLookupStore` would be over-engineering for this scope.
- **`customersService` reused directly** — no new service, no new abstraction.
- **Graceful fallback** — if the customer fetch fails (non-critical), the table silently falls back to showing the raw UUID; the form still renders but the select will be empty. No page-level error is shown for this secondary request.
- **`limit: 100`** — sufficient for the MVP. A search-as-you-type selector would be needed for large datasets, but that is out of scope here.
- **`ContactFilters` left unchanged** — the task scoped changes to the table and form only; the customerId filter remains a text input.
- **Backend API unchanged** — `customerId` is still sent as a plain UUID in all payloads; only the presentation layer changed.

## OpenAPI Documentation

### Packages added
- `nelmio/api-doc-bundle` ^5.9 (zircote/swagger-php v5 included transitively)
- `symfony/twig-bundle` ^7.2 (required for Swagger UI HTML rendering)
- `twig/twig` ^3.24
- `symfony/asset` ^7.2 (required for Swagger UI static assets)

### Architecture decisions
- **`#[OA\*]` operation attributes** live in Infrastructure controllers only (correct layer for HTTP concerns)
- **`#[OA\Property]` attributes** on DTO constructor parameters describe response schemas — only field-level annotations, no class-level `#[OA\Schema]` to avoid double-registration with Nelmio's own model introspector
- **`Model(type: XxxOutputDTO::class)`** in controller response annotations triggers Nelmio's model describer, which names schemas after the PHP class name (e.g. `UserOutputDTO`, `PaginatedUsersOutputDTO`)
- **Paginated DTOs** use `new OA\Items(ref: new Model(type: ItemDTO::class))` to reference item schemas without hardcoded schema name strings
- **JWT bearer** security scheme declared in `nelmio_api_doc.yaml` under `components.securitySchemes.bearerAuth`; every protected endpoint has `security: [['bearerAuth' => []]]`
- **Swagger UI** exposed at `/api/doc/` in `dev` environment only (via `when@dev:` in `config/routes.yaml`)
- **`/api/doc`** excluded from the documented area via `path_patterns: ['^/api(?!/doc$)']`
- **`/api/doc`** declared `PUBLIC_ACCESS` in `security.yaml` to allow unauthenticated access to the spec

### Gotchas
- NelmioApiDocBundle Flex recipe was ignored (bundle not auto-registered); bundle and config were added manually
- Routing file is `@NelmioApiDocBundle/config/routing/swaggerui.php`, NOT `routes.php`
- SwaggerUI controller requires both `symfony/twig-bundle` AND `symfony/asset` — missing either silently removes the service
- `Nelmio\ApiDocBundle\Annotation\Model` is the old v4 namespace; v5 uses `Nelmio\ApiDocBundle\Attribute\Model`
- Adding `#[OA\Schema(schema: '...')]` on DTO classes causes "Multiple definitions" warnings because Nelmio also generates a schema entry from `Model` references — solution: remove class-level `#[OA\Schema]` from DTOs

### Endpoints documented
- `POST /api/login` — public, no bearer requirement
- `GET/POST /api/users`, `GET/PUT/DELETE /api/users/{id}`
- `GET/POST /api/customers`, `GET/PUT/DELETE /api/customers/{id}`
- `GET/POST /api/contacts`, `GET/PUT/DELETE /api/contacts/{id}`

## Frontend UI/UX Polish

### Package added
- `bootstrap-icons` (npm) — contextual icons for navigation and actions

### New file
- `src/assets/crm.css` — global design tokens and Bootstrap overrides

### What changed

**Global (`crm.css` + `main.js`)**
- CSS custom properties: sidebar colors, page background (`#f4f6f9`), border, shadow, text-muted
- Table `<th>`: uppercase, 0.70rem, letter-spaced, slate color — clear column headers
- Table `<td>`: 0.875rem, comfortable 0.75rem×1rem padding, softer borders
- Cards: consistent `box-shadow` and border color across all pages
- Modal header/body/footer: standardized padding
- `.page-header`, `.filter-panel`, `.pagination-bar`, `.table-empty`, `.stat-card`, `.login-*` utility classes

**Layout**
- `Sidebar.vue` — deep navy (`#1b2333`), Bootstrap Icons in nav links, section label, refined active/hover states
- `Topbar.vue` — logout button with icon, removed redundant brand name (shown in sidebar)
- `AuthLayout.vue` — uses `.crm-main` for consistent page background; `min-width: 0` flex fix

**Login**
- Brand header with CRM / SaaS badge + tagline
- Spinner on submit button instead of text-only change

**Dashboard**
- Stat cards use `.stat-card` class with colored icon badges (blue/green/purple) instead of solid colored cards

**All module pages (Users, Customers, Contacts)**
- `.page-header` with `<h1 class="page-title">` — consistent heading hierarchy
- "New X" button: `btn btn-primary` (full size) with `bi-plus-lg` icon
- Pagination: chevron icon buttons, always-visible total count, clean `pagination-bar`
- Loading state: spinner component instead of plain text
- Error alerts: icon prefix
- Delete confirmation modal: icon + two-line "Are you sure?" copy, `size="sm"`

**Filter panels**
- Wrapped in `.filter-panel` (white card with border/shadow) — visually separated from table
- Labels: `small fw-medium` — clear but not heavy

**Tables**
- Empty state: `.table-empty` with contextual icon and message
- Primary data (`name`): `fw-medium` for quick scanning
- Secondary data (phone, email when optional): `text-muted`
- Action buttons: `btn-outline-secondary` (edit) + `btn-outline-danger` (delete) with icons
- Column reorder for Contacts: Name → Customer → Email → Phone (primary data first)

**Forms**
- All labels: `fw-medium` with `for` → `id` associations for accessibility
- Required marker: `<span class="text-danger">*</span>`
- Optional hint: `<span class="text-muted fw-normal small">` inline with label
- Consistent `mb-3` spacing; last field uses `mb-1` before footer

**BaseModal**
- Added `size` prop (`''`, `'sm'`, `'lg'`, `'xl'`) — delete confirmations use `size="sm"`

### No functionality changed
- All store/service/API logic is untouched
- All props and emits preserved
- No new business logic introduced

## TODO-008 — Company Module

### Goal
Foundation for future multi-tenancy. Company is a standalone entity with no relations to existing modules yet.

### Files created
```
src/Company/
  Domain/
    Model/Company.php
    Repository/CompanyRepositoryInterface.php
    Exception/CompanyNotFoundException.php
  Application/
    DTO/CreateCompanyInputDTO.php
    DTO/UpdateCompanyInputDTO.php
    DTO/ListCompaniesInputDTO.php
    DTO/CompanyOutputDTO.php
    DTO/PaginatedCompaniesOutputDTO.php
    UseCase/CreateCompanyUseCase.php
    UseCase/GetCompanyUseCase.php
    UseCase/ListCompaniesUseCase.php
    UseCase/UpdateCompanyUseCase.php
    UseCase/DeleteCompanyUseCase.php
  Infrastructure/
    Persistence/CompanyEntity.php
    Persistence/DoctrineCompanyRepository.php
    Http/Controller/CreateCompanyController.php
    Http/Controller/GetCompanyController.php
    Http/Controller/ListCompaniesController.php
    Http/Controller/UpdateCompanyController.php
    Http/Controller/DeleteCompanyController.php
    Http/routes.yaml
migrations/Version20260404222505.php
```

### Config changes
- `config/services.yaml` — added `CompanyRepositoryInterface → DoctrineCompanyRepository` binding
- `config/routes.yaml` — added `companies:` import

### Architecture decisions
- **No unique constraint on name** — the task spec has no uniqueness requirement; companies are a directory, multiple entries with the same name may be valid (e.g. subsidiaries)
- **No email/phone fields** — domain is name + timestamps only, consistent with task spec; additional fields added when tenant relationships are defined
- **UpdateCompanyUseCase is partial** — only applies `name` change if provided (null = no change), consistent with other modules
- **Migration written manually** — `doctrine:migrations:diff` generated noise (spurious COMMENT ON COLUMN changes for existing tables due to Doctrine schema drift); replaced with a clean migration that only creates the `companies` table
- **ILIKE name filter** — consistent with other modules; case-insensitive partial match

### Endpoints
- `POST /api/companies` — create
- `GET /api/companies` — paginated list, filter by `?name=`
- `GET /api/companies/{id}` — get by ID
- `PUT /api/companies/{id}` — partial update
- `DELETE /api/companies/{id}` — delete

### OpenAPI
All 5 endpoints documented with `security: [['bearerAuth' => []]]`.
`CompanyOutputDTO` and `PaginatedCompaniesOutputDTO` appear in Swagger schemas.

## TODO-009 — Attach Company to User

### Goal
Every User now belongs to exactly one Company. Foundation for tenant-scoped queries.

### Files changed
```
src/User/Domain/Model/User.php                          — companyId field + getCompanyId()
src/User/Infrastructure/Persistence/UserEntity.php      — company_id ORM column
src/User/Infrastructure/Persistence/DoctrineUserRepository.php — companyId in save/update/toDomain/findPaginated
src/User/Application/DTO/CreateUserInputDTO.php         — companyId required field
src/User/Application/DTO/UserOutputDTO.php              — companyId in output + OA\Property
src/User/Application/UseCase/CreateUserUseCase.php      — validates company exists via CompanyRepositoryInterface
src/Auth/Application/Port/TokenGeneratorInterface.php   — generate() signature extended with companyId
src/Auth/Application/UseCase/LoginUseCase.php           — passes user.companyId to token generator
src/Auth/Infrastructure/Security/LexikTokenGenerator.php — uses createFromPayload to embed companyId claim
src/User/Infrastructure/Http/Controller/CreateUserController.php — companyId required; 422 on unknown company
src/User/Infrastructure/Console/CreateUserCommand.php   — company-id required argument
migrations/Version20260405000001.php                    — adds company_id (NOT NULL FK → companies)
```

### Architecture decisions
- **`companyId` stored as plain `string` in domain and ORM column** — no `ManyToOne` mapping; modules never import each other's entities. The Company module boundary is crossed only at Application layer (CompanyRepositoryInterface injected into CreateUserUseCase).
- **Company validation in CreateUserUseCase** — throws `CompanyNotFoundException` (cross-module import of a domain exception is acceptable; the alternative would be a dedicated port, which is over-engineering for MVP).
- **JWT payload extended via `createFromPayload`** — Lexik's `createFromPayload` merges the `companyId` claim alongside the default `username`/`roles` claims. `TokenGeneratorInterface` signature updated to carry `companyId`; `SecurityUser` is unchanged.
- **`UpdateUserUseCase` unchanged** — company is fixed at creation; there is no use case for reassigning a user to another company yet.
- **Migration truncates existing dev users** — they predate the company requirement and have no valid company_id. Re-seed with `app:user:create <email> <password> <company-id>`.

### Endpoints changed
- `POST /api/users` — now requires `companyId` (UUID) in request body; returns 422 if company not found
- All `GET` responses for users now include `companyId` field (via `UserOutputDTO`)
- Login JWT payload now includes `"companyId": "<uuid>"` claim

### OpenAPI
`POST /api/users` request body updated: `companyId` added as required field with 422 response documented.
`UserOutputDTO` schema gains `companyId` property — auto-reflected in all user list/get/create/update responses.

### Database
```
migrations/Version20260405000001.php
  TRUNCATE users CASCADE          -- clears pre-company dev users
  ALTER TABLE users ADD COLUMN company_id VARCHAR(36) NOT NULL DEFAULT ''
  ALTER TABLE users ALTER COLUMN company_id DROP DEFAULT
  ALTER TABLE users ADD CONSTRAINT fk_users_company_id FOREIGN KEY (company_id) REFERENCES companies(id)
```

## Tenant Isolation — Users

### How it works

Every authenticated request carries a JWT token containing `companyId` as a custom claim (embedded via Lexik's `createFromPayload`).
Symfony's Doctrine user provider loads the `UserEntity` from the database on each request using the `username` (email) claim.
The `UserEntity` in memory carries `companyId`.

In each User controller, `companyId` is read directly from the authenticated `UserEntity`:
```php
/** @var UserEntity $authUser */
$authUser  = $this->getUser();   // loaded by Symfony Security, already in memory
$companyId = $authUser->getCompanyId();
```

This `companyId` is then passed as an explicit `string` parameter to the use case's `execute()` method.
The use case forwards it to the repository. The repository scopes every query to that company:

| Operation     | Isolation mechanism |
|---------------|---------------------|
| `findById`    | `findOneBy(['id' => $id, 'companyId' => $companyId])` — ORM-level, returns null if company mismatch |
| `findPaginated` | DBAL `WHERE company_id = :companyId` — only rows from the tenant are returned |
| `countAll`    | DBAL `WHERE company_id = :companyId` — count stays within tenant |
| `update`      | Use case calls `findById(id, companyId)` first — throws 404 if not in tenant; the write is then safe |
| `delete`      | Same pre-check via `findById(id, companyId)` — throws 404 if not in tenant |

A user from company A that sends company B's user UUID gets a `404 Not Found` — indistinguishable from a user that simply doesn't exist. No information leakage.

### Files changed
```
User/Domain/Repository/UserRepositoryInterface.php          — findById/findPaginated/countAll gain companyId param
User/Infrastructure/Persistence/DoctrineUserRepository.php  — all three methods scoped by company_id
User/Application/UseCase/GetUserUseCase.php                 — execute(id, companyId)
User/Application/UseCase/ListUsersUseCase.php               — execute(input, companyId)
User/Application/UseCase/UpdateUserUseCase.php              — execute(id, input, companyId)
User/Application/UseCase/DeleteUserUseCase.php              — execute(id, companyId)
User/Infrastructure/Http/Controller/GetUserController.php   — reads companyId from UserEntity, passes to use case
User/Infrastructure/Http/Controller/ListUsersController.php — same
User/Infrastructure/Http/Controller/UpdateUserController.php — same
User/Infrastructure/Http/Controller/DeleteUserController.php — same
```

### Architecture decisions
- **`companyId` comes from `$this->getUser()` in the controller** — Symfony already loaded the `UserEntity` from DB during JWT auth (zero extra DB query). The controller (Infrastructure) reads it and passes a plain `string` to the use case. Use cases have no Symfony dependency.
- **No new port or abstraction** — a `TenantContextInterface` port was considered but rejected: passing `companyId` as an explicit parameter is simpler, fully testable without mocks, and follows the same style used throughout the codebase.
- **`update` and `delete` are protected by pre-check** — they call `findById(id, companyId)` first. A separate `company_id` scope on the write itself would be defence-in-depth but adds coupling with no practical benefit at this scale.
- **Cross-tenant access returns 404, not 403** — the resource is "not found" within the tenant's scope. This avoids confirming that a resource exists in another tenant, preventing enumeration.
- **No changes to Customer or Contact** — as per constraints; they will be isolated in subsequent tasks.

## Tenant Isolation — Contacts (+ Customers pulled in)

### Why Customers were included
The migration adding `company_id NOT NULL` to `contacts` also required it on `customers` (Contact's use cases inject `CustomerRepositoryInterface` to validate that a `customerId` belongs to the same company). Rather than leave Customers broken or make `company_id` nullable, Customer isolation was applied in the same pass.

### Migration (`Version20260405000002`)
```sql
TRUNCATE customers CASCADE;           -- also clears contacts via FK
ALTER TABLE customers ADD company_id VARCHAR(36) NOT NULL FK → companies
ALTER TABLE contacts  ADD company_id VARCHAR(36) NOT NULL FK → companies
```

### Contact-Customer cross-tenant consistency
`CreateContactUseCase` and `UpdateContactUseCase` validate the referenced `customerId` via `CustomerRepositoryInterface::findByIdAndCompanyId(id, companyId)`. This method uses the scoped repository lookup — a contact cannot reference a customer from a different company. A cross-tenant `customerId` returns `CustomerNotFoundException` (422).

`findByIdAndCompanyId` on `CustomerRepositoryInterface` is now a thin alias to `findById(id, companyId)`. The extra method is kept to make the intent explicit at the call site in Contact use cases.

### Files changed (Contact)
```
Contact/Domain/Model/Contact.php                         — companyId field + getCompanyId()
Contact/Infrastructure/Persistence/ContactEntity.php     — company_id ORM column
Contact/Infrastructure/Persistence/DoctrineContactRepository.php — scoped findById/findPaginated/countAll; companyId in save/toDomain
Contact/Domain/Repository/ContactRepositoryInterface.php — companyId added to findById/findPaginated/countAll
Contact/Application/DTO/ContactOutputDTO.php             — companyId field + OA annotation
Contact/Application/UseCase/CreateContactUseCase.php     — execute(input, companyId); uses findByIdAndCompanyId
Contact/Application/UseCase/GetContactUseCase.php        — execute(id, companyId)
Contact/Application/UseCase/ListContactsUseCase.php      — execute(input, companyId)
Contact/Application/UseCase/UpdateContactUseCase.php     — execute(id, input, companyId); scoped customer check
Contact/Application/UseCase/DeleteContactUseCase.php     — execute(id, companyId)
Contact/Infrastructure/Http/Controller/*                 — all 5 controllers: getUser()->getCompanyId(), pass to use case
```

### Files changed (Customer)
```
Customer/Domain/Model/Customer.php                       — companyId field + getCompanyId()
Customer/Infrastructure/Persistence/CustomerEntity.php   — company_id ORM column
Customer/Infrastructure/Persistence/DoctrineCustomerRepository.php — scoped findById/findPaginated/countAll; findByIdAndCompanyId delegates; companyId in save/toDomain
Customer/Domain/Repository/CustomerRepositoryInterface.php — findById/findPaginated/countAll gain companyId; findByIdAndCompanyId simplified
Customer/Application/DTO/CustomerOutputDTO.php           — companyId field + OA annotation
Customer/Application/UseCase/CreateCustomerUseCase.php   — execute(input, companyId)
Customer/Application/UseCase/GetCustomerUseCase.php      — execute(id, companyId)
Customer/Application/UseCase/ListCustomersUseCase.php    — execute(input, companyId)
Customer/Application/UseCase/UpdateCustomerUseCase.php   — execute(id, input, companyId)
Customer/Application/UseCase/DeleteCustomerUseCase.php   — execute(id, companyId)
Customer/Infrastructure/Http/Controller/*                — all 5 controllers: getUser()->getCompanyId(), pass to use case
```

### Isolation guarantees (Contacts)
| Operation | Mechanism |
|---|---|
| `findById` | ORM `findOneBy(['id', 'companyId'])` — null on mismatch |
| `findPaginated` | DBAL `WHERE company_id = ?` |
| `countAll` | DBAL `WHERE company_id = ?` |
| `create` | `companyId` set from auth context; `customerId` validated via `findByIdAndCompanyId` |
| `update` | Pre-check via scoped `findById`; new `customerId` validated via `findByIdAndCompanyId` |
| `delete` | Pre-check via scoped `findById` |

Cross-tenant operations return `404 Not Found` (not 403) — the resource simply doesn't exist within the tenant's scope.

## Frontend Multi-Tenant Adaptation

### Problem
After tenant isolation, `CreateUserController` was requiring `companyId` in the request body, but the frontend correctly doesn't send it (it must come from auth context). This caused 400 errors on user creation.

Additionally, `ContactFilters.vue` had a raw UUID text input for "Customer ID" — exposing internal identifiers in the UI.

### Changes

**Backend fix:**
- `CreateUserController`: `companyId` now extracted from `$this->getUser()->getCompanyId()` (auth context). Removed from required request body. OA doc updated to only require `email` + `password`.

**Frontend:**
- `ContactFilters.vue`: replaced raw UUID "Customer ID" text input with a named `<select>` dropdown. Accepts `customers` prop (array of `{ id, name }`). Emits the selected customer UUID as `customerId` filter value (backend compatibility preserved).
- `ContactsPage.vue`: passes `:customers="customers"` to `ContactFilters` (already loaded for `ContactForm`).

### Principle
No form sends `companyId` from the client. All tenant scoping happens server-side via the JWT claim. The frontend treats company membership as an opaque auth concern.

## Role-Based Permissions

### Model
| Role        | GET / list | POST / PUT / DELETE |
|-------------|------------|---------------------|
| ROLE_ADMIN  | yes        | yes                 |
| ROLE_USER   | yes        | no → 403            |

Roles are stored in the `users.roles` JSON column and embedded in the JWT payload. `ROLE_USER` is always present (enforced by `UserEntity::getRoles()`).

### Implementation

Permission checks live in the controller layer (Infrastructure) — not in use cases. This satisfies the auth.md rule "do not couple use cases with Symfony Security directly."

Each write controller (`Create*`, `Update*`, `Delete*` for Users, Customers, Contacts) starts with:
```php
if (!$this->isGranted('ROLE_ADMIN')) {
    return $this->json(['error' => 'Access denied.'], Response::HTTP_FORBIDDEN);
}
```

`$this->isGranted()` uses Symfony's built-in voter system, which reads roles from the `UserEntity` already loaded in memory from the JWT — zero extra DB queries. Returning a JSON response directly avoids the need for a custom `AccessDeniedHandlerInterface` (which would be needed if using `#[IsGranted]` attribute + exception propagation).

Tenant isolation is unaffected: the `companyId` extraction from `$this->getUser()` happens after the permission check is passed.

### OpenAPI
All 9 write endpoints now document `403 Forbidden — requires ROLE_ADMIN`.

### Affected files
- `User/Infrastructure/Http/Controller/CreateUserController.php`
- `User/Infrastructure/Http/Controller/UpdateUserController.php`
- `User/Infrastructure/Http/Controller/DeleteUserController.php`
- `Customer/Infrastructure/Http/Controller/CreateCustomerController.php`
- `Customer/Infrastructure/Http/Controller/UpdateCustomerController.php`
- `Customer/Infrastructure/Http/Controller/DeleteCustomerController.php`
- `Contact/Infrastructure/Http/Controller/CreateContactController.php`
- `Contact/Infrastructure/Http/Controller/UpdateContactController.php`
- `Contact/Infrastructure/Http/Controller/DeleteContactController.php`

## Frontend Role-Based UI

### Approach
Roles are decoded client-side from the JWT payload (base64url middle segment). No extra API call needed — the token is already in memory/localStorage. The backend remains authoritative; the UI is a convenience layer only.

### Changes

**`backend/src/Auth/Infrastructure/Security/LexikTokenGenerator.php`**
Added `'roles' => $roles` to the JWT custom payload (same pattern as `companyId`). Lexik does not include roles by default.

**`frontend/src/stores/auth.js`**
Added `decodePayload()` helper and `isAdmin` computed:
```js
const isAdmin = computed(() => {
  const payload = decodePayload(token.value)
  return Array.isArray(payload?.roles) && payload.roles.includes('ROLE_ADMIN')
})
```

**Table components** (`UserTable`, `CustomerTable`, `ContactTable`)
Each received a `canWrite: Boolean` prop (default `false`). When `false`, the Actions column header and all Edit/Delete buttons are hidden via `v-if`. The `colspan` on the empty-row placeholder adjusts accordingly.

**Pages** (`UsersPage`, `CustomersPage`, `ContactsPage`)
Each imports `useAuthStore`, adds `const auth = useAuthStore()`, then:
- `v-if="auth.isAdmin"` on the "New ..." button
- `:can-write="auth.isAdmin"` passed to the table component

### Design decisions
- `isAdmin` lives in the auth store, not in each page — single source of truth, no duplication.
- `canWrite` prop on tables keeps them auth-agnostic (reusable, testable without an auth store).
- Actions column is fully hidden (not just disabled) for cleaner read-only UX.
- No router guard changes — list/detail pages remain accessible to all authenticated users.

## Dashboard — Real Metrics

### Data fetched
| Metric | Source | Call |
|---|---|---|
| Total users | `GET /api/users?page=1&limit=1` | `users.total` |
| Total customers | `GET /api/customers?page=1&limit=5` | `customers.total` |
| Total contacts | `GET /api/contacts?page=1&limit=5` | `contacts.total` |
| Recent customers (up to 5) | Same customers call | `customers.customers` |
| Recent contacts (up to 5) | Same contacts call | `contacts.contacts` |

Three parallel requests via `Promise.all` on mount. The customers and contacts calls serve double duty — the same response provides both the total count and the items for the recent activity lists.

### Architecture
- **`frontend/src/stores/dashboardStore.js`** — Pinia store owns all dashboard state and the `load()` action. No logic in the page component.
- **`frontend/src/pages/DashboardPage.vue`** — calls `store.load()` on mount, renders metric cards with Bootstrap placeholder animation during load, and two "recent" list-group cards below.

### Notes
- Tenant isolation is automatic — the JWT is attached by the API client, so all responses are already scoped to the authenticated user's company.
- List endpoints have no `ORDER BY`, so "recent" reflects DB insertion order (adequate for MVP).
- No new backend endpoints were added.

## Toast Notification System

### Files
| File | Role |
|---|---|
| `frontend/src/stores/toastStore.js` | State + auto-dismiss logic |
| `frontend/src/components/ToastContainer.vue` | Visual rendering only |
| `frontend/src/layouts/AuthLayout.vue` | Mounts `<ToastContainer />` |
| `usersStore`, `customersStore`, `contactsStore` | Trigger `toast.success()` / `toast.error()` |

### How it works
`toastStore` maintains a reactive array of `{ id, type, message }` objects. `add()` pushes a toast and schedules its removal via `setTimeout`. `remove(id)` deletes it immediately (manual close or auto-dismiss).

`ToastContainer` renders a Bootstrap `.toast-container` fixed to `top-0 end-0`. Each toast uses `.text-bg-success` or `.text-bg-danger` and shows a close button wired to `toast.remove(id)`.

### Integration
All write actions in the three CRUD stores (`createUser`, `updateUser`, `deleteUser`, etc.) are now wrapped in try/catch:
- On success: `toast.success('...')` before returning
- On error: `toast.error(e.message)` then `throw e` (re-throw so the calling page knows the action failed)

Re-throwing is important: the page calls `closeModal()` after `await store.createXxx()`. If the action rejects, `closeModal()` is skipped — the modal stays open so the user can correct the form. Without the re-throw, the modal would close on error.

Load failures (`loadUsers` etc.) keep their existing inline alert banners — those are persistent errors tied to the list state, not transient action feedback.

## companyId Trust Boundary

### Context
`CreateUserUseCase` previously injected `CompanyRepositoryInterface` to validate that the `companyId` passed in the DTO referred to an existing company. This made sense when `companyId` could come from untrusted external input.

After tenant isolation, the HTTP path always provides `companyId` from the authenticated user's JWT — a trusted source. The company must exist or the user couldn't be authenticated. The validation was redundant and introduced a cross-module dependency (User application layer → Company domain) without benefit.

### Changes

**`CreateUserUseCase`**
- Removed `CompanyRepositoryInterface` dependency
- Removed the `findById` company-existence check
- The use case now trusts the `companyId` it receives — DB FK constraint enforces referential integrity at the persistence layer

**`CreateUserCommand`**
- Added `CompanyRepositoryInterface` injection
- Added company-existence guard before calling the use case — this is the only path that takes `company-id` as external user input and genuinely needs validation

**No changes to:**
- `CreateUserController` — already gets `companyId` from `$authUser->getCompanyId()`
- `CreateUserInputDTO` — `companyId` remains a DTO field (passed by the controller from auth, not from the request body)
- OA documentation — already reflects `email` + `password` + `roles` only; no `companyId` in the request schema
- `UserForm.vue` — already sends only `{ email, roles, password? }`, never `companyId`

### Architecture note
Company validation belongs at the entry point that owns the untrusted input. For the CLI, that's the command. For the HTTP API, the auth layer already guarantees it. Putting the check in a shared use case was coupling a domain rule to infrastructure concerns (who provided the input).

## Automated Tests — Critical Flows

### Goal
Cover the most critical business and security flows with functional (HTTP-level) integration tests. Tests hit real controllers, real DB, real JWT — no mocks.

### Infrastructure

| File | Role |
|---|---|
| `backend/phpunit.xml.dist` | PHPUnit 11 configuration; sets `APP_ENV=test` |
| `composer.json` | Added `symfony/browser-kit: 7.2.*` to `require-dev` |
| `tests/Functional/ApiTestCase.php` | Abstract base: DB cleanup, fixture helpers, `jsonRequest()`, `getToken()` |

**Test database:** `doctrine.yaml` already has `when@test: dbname_suffix: '_test'`, so tests automatically use `crm_saas_test`. No extra config needed.

**Run the test suite:**
```bash
# Inside the PHP container (once, to prepare the test DB):
php bin/console doctrine:database:create --env=test --if-not-exists
php bin/console doctrine:migrations:migrate --env=test --no-interaction

# Every time:
php bin/phpunit
```

### Test files

| File | Scenarios |
|---|---|
| `tests/Functional/Auth/LoginTest.php` | 4 cases |
| `tests/Functional/Security/RolePermissionsTest.php` | 4 cases |
| `tests/Functional/Security/TenantIsolationTest.php` | 5 cases |
| `tests/Functional/Contact/ContactCustomerConsistencyTest.php` | 2 cases |

### Scenarios covered

**Auth — `LoginTest`**
- Valid credentials → 200 + JWT token in response body
- Wrong password → 401
- Empty request body → 400
- Protected route (`GET /api/users`) without token → 401

**Role permissions — `RolePermissionsTest`**
- `ROLE_ADMIN` can create a user → 201
- `ROLE_USER` cannot create a user → 403
- `ROLE_USER` cannot update a user → 403
- `ROLE_USER` cannot delete a user → 403

**Tenant isolation — `TenantIsolationTest`**
- `GET /api/users` returns only own-company users (foreign user absent from list)
- `GET /api/users/{foreign-id}` → 404
- `DELETE /api/users/{foreign-id}` → 404
- `GET /api/customers/{foreign-id}` → 404
- `DELETE /api/customers/{foreign-id}` → 404

**Contact/customer consistency — `ContactCustomerConsistencyTest`**
- Contact linked to a customer from another company → 422 (use case rejects via scoped `findByIdAndCompanyId`)
- Contact linked to own-company customer → 201

### Architecture

`ApiTestCase` is the only class aware of test infrastructure. Test classes only know about HTTP verbs, IDs, and status codes — no Doctrine or security internals leak into individual tests.

`setUp` always truncates all tables via `TRUNCATE ... CASCADE` before recreating fixtures. This guarantees full isolation between tests regardless of execution order.

Each test creates its own UUIDs as constants, so IDs are predictable and there is no cross-test state dependency.

## CI — GitHub Actions

### File
`.github/workflows/backend-tests.yml`

### Trigger
Runs on every `push` and `pull_request` (all branches).

### What it does
1. Starts a `postgres:16-alpine` service container (same image as docker-compose)
2. Sets up PHP 8.2 with `pdo_pgsql`, `ctype`, `iconv`
3. Restores `vendor/` from cache keyed on `composer.lock`
4. `composer install`
5. `doctrine:database:create --env=test --if-not-exists` → creates `crm_saas_test`
6. `doctrine:migrations:migrate --env=test --no-interaction`
7. `php bin/phpunit`

### Key decisions

**`DATABASE_URL` override** — `.env` hardcodes `db:5432` (Docker hostname). CI sets `DATABASE_URL` as a job-level env var pointing to `127.0.0.1:5432`. Real env vars win over `.env` files in Symfony's `bootEnv`, so no file changes needed.

**`_test` DB suffix is free** — `doctrine.yaml` already has `when@test: dbal: dbname_suffix: '_test'`. The CI service creates `crm_saas`; `doctrine:database:create --env=test` then creates `crm_saas_test` automatically.

**JWT keys stay committed** — `config/jwt/private.pem` and `config/jwt/public.pem` are in the repo. Lexik resolves them via `%kernel.project_dir%`, which works identically in CI. No secrets to manage for tests.

**`defaults.run.working-directory: backend`** — avoids repeating `cd backend` on every step.

**No matrix** — a single PHP 8.2 / PG 16 combination matches the target stack. No need to test multiple versions at this stage.

## Next Steps
- Hardening: validation, error handling improvements

## Risks
- Overengineering early
- Poor task granularity
