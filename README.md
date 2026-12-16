# CRM refactoring: Silex (PHP) → Symfony 7

Migration project for a legacy PHP CRM system:

- **Backend:** move from the legacy Silex-era codebase to a current **Symfony 7** application.
- **Frontend:** rebuild the server-rendered UI as a modern **Vue** single-page application (separate repository), backed by a JSON API.
- All names in this document are generalized (neutral module and route names). No company, client or personal names appear here.

Status: legacy structure inventoried from the existing codebase (static analysis). Stages 1–2 are implemented on branch `dev`: Symfony 7 skeleton, controller skeletons for all 17 modules (94 routes, JSON stubs), route tests (119 tests / 524 assertions; controller stub routes at 100% line coverage locally, 2026-12-16 — stubs only, no business logic yet). Migration plan with stages, commits and test/coverage gates: `docs/MIGRATION_PLAN.md`. Target architecture below is the migration goal for later stages.

## Quick start (backend skeleton, branch `dev`)

    composer install
    vendor/bin/phpunit

Coverage (needs PCOV/Xdebug): `vendor/bin/phpunit --coverage-text=coverage.txt` — CI uploads the coverage report; hard coverage gates apply from stage 3 (see `docs/MIGRATION_PLAN.md`).

## Legacy architecture (as-is)

The legacy application is file-based: a single front controller loads every class and every controller action file, and requests are dispatched by module/action naming convention. Views are server-rendered templates; some modules return JSON or generated PDFs.

```mermaid
flowchart TD
    R["HTTP request"] --> F["Front controller<br/>(app.php)"]
    F --> G["Glob-include<br/>classes/*.php + controllers/*/*.php"]
    G --> D["Dispatch by convention<br/>/&lt;module&gt;/&lt;action&gt;"]
    D --> C["Action script<br/>controllers/&lt;module&gt;/&lt;action&gt;.php"]
    C --> DB[("Database layer<br/>(classes)")]
    C --> EXT["External services<br/>(e.g. SMS gateway class)"]
    C --> V1["HTML view<br/>(server templates)"]
    C --> V2["PDF output<br/>(documents, tickets)"]
    C --> V3["JSON response<br/>(API modules)"]
    F -.-> AUTH["Session + account-state guard<br/>(blocked page for disabled accounts)"]
```

Key properties of the legacy routing:

- No route table: URLs map to files by convention (`/<module>/<action>`), parameters arrive as query/request variables.
- All action files are included on every request (glob), so cross-module coupling is implicit.
- Several actions are helper endpoints (selectors, status updates, bulk creation) rather than pages.

## Controllers (modules)

Module names below are neutralized; duplicate legacy folders for the same domain were merged (cashbox, locations, promotions, inventory). Action names are the legacy file names, grouped where they form standard CRUD.

| Module | Actions (legacy file names) | Responsibility (generic) |
|---|---|---|
| Auth | `login`, `logout`, `login_as`, `send_log_report` | Session login/logout, user impersonation, error-report mailing |
| Users | `list`, `add`, `edit`, `delete`, `logout` | User account administration |
| Clients | `list`, `add`, `edit`, `delete` | Counterparty directory |
| Partners | `partner`, `pp`, `pp_buy` | Partner info and purchase actions (legacy shorthand names) |
| Catalog | `list`, `add`, `edit`, `delete` | Product/service catalog items |
| Trips | `list`, `add`, `edit`, `delete`, `sell`, `autoadd`, `massadd`, `ticket_view`, `view-ticket`, `ticket_pdf`, `tickets_print`, `update_ticket_status`, `status_logs`, `clear_notifications`, `set-filter`, `get_*_select`, `get_driver_data`, `get_end_hm`, `tft` | Scheduled services: CRUD, sales, bulk/auto creation, ticket view/print/PDF, status workflow, dictionary selects |
| Locations | `list`, `add`, `edit`, `delete`, `map_upload`, `repair` | Service locations / pickup points, map upload |
| Payments | `cash`, `edit`, `delete` | Cashbox entries |
| Promotions | `list`, `add`, `edit`, `delete` | Promo codes and promotion campaigns |
| Inventory | `list`, `add`, `edit`, `delete` | Stock items and stock entries (sales positions) |
| Notifications | `set`, `send`, `log` | SMS notification settings, sending, log |
| Statistics | `stats`, `selling`, `sellingapi`, `partners`, `points`, `tripslist`, `ticketslist`, `promouters`, `sms`, `log`, `tripslog`, `jointrip_partnerlist`, `autolistsovmpoezdki`, `adding`, `sellling2` | Reporting views over operational data (legacy shorthand names kept) |
| Guides | `list`, `add`, `edit`, `delete`, `report` | Personnel directory and report |
| Transport | `list`, `add`, `edit`, `delete` | Vehicles / transport directory |
| API | `reserve`, `ticket`, `ticket2`, `tours`, `info`, `collection`, `log_in_out`, `temp` | Public/mobile API endpoints: booking, ticket retrieval, catalog, auth |
| ExternalAPI | `reserve`, `confirm`, `tours`, `get_ticket_info`, `get_ticket_url`, `get_locations` | Integration endpoints of an external system: reservation flow, ticket info/URL, locations |
| Tech | `update_tickets`, `update_trips` | Internal maintenance/update actions |

Most directory-like modules (Users, Clients, Catalog, Locations, Promotions, Inventory, Guides, Transport) follow the same `list/add/edit/delete` pattern — a good first migration slice.

## Module interaction (logical grouping)

```mermaid
flowchart LR
    subgraph Access["Access"]
        AUTH[Auth]
        USERS[Users]
    end
    subgraph Core["Core data"]
        CATALOG[Catalog]
        TRIPS[Trips]
        LOC[Locations]
        GUI[Guides]
        TRN[Transport]
        INV[Inventory]
    end
    subgraph Sales["Sales"]
        PAY[Payments]
        PROMO[Promotions]
        NOTIF[Notifications]
    end
    subgraph Read["Read & integration"]
        STATS[Statistics]
        API[API]
        EAPI[ExternalAPI]
        TECH[Tech]
    end
    AUTH --> USERS
    CATALOG --> TRIPS
    TRIPS --> LOC
    TRIPS --> GUI
    TRIPS --> TRN
    TRIPS --> PAY
    TRIPS --> NOTIF
    PROMO --> PAY
    API --> TRIPS
    EAPI --> TRIPS
    TECH --> TRIPS
    STATS -.-> TRIPS
    STATS -.-> PAY
    STATS -.-> NOTIF
```

Notes (derived from action names; exact service calls to be confirmed during migration):

- `Trips` is the hub: it pulls dictionaries from Guides, Transport and Locations, and produces tickets/payments.
- `API` and `ExternalAPI` are thin endpoint modules over the same core data (booking, tickets).
- `Statistics` is read-only reporting over the operational modules (dashed = reads).
- `Tech` holds internal update actions for tickets/trips, outside the user-facing flows.

## Target architecture (Symfony 7 + Vue)

```mermaid
flowchart TD
    SPA["Vue SPA<br/>(separate frontend repo)"] -->|JSON + tokens| ROUTER["Symfony Router<br/>(attribute routes)"]
    PAGES["Server-rendered pages<br/>(interim, Twig)"] --> ROUTER
    ROUTER --> CTL["Controllers<br/>Auth, Users, Clients, Partners,<br/>Catalog, Trips, Locations, Payments,<br/>Promotions, Inventory, Notifications,<br/>Statistics, Guides, Transport"]
    ROUTER --> APICTL["API controllers<br/>(/api/v1/...)"]
    CTL --> SVC["Services"]
    APICTL --> SVC
    SVC --> REPO["Repositories"]
    REPO --> DB[("Database")]
    SVC --> MAIL["Notifications<br/>(SMS/mail gateway)"]
    SVC --> PDF["PDF generation<br/>(tickets, documents)"]
```

Route mapping principle (legacy → target):

| Legacy (file-based) | Target (Symfony) |
|---|---|
| `/<module>/<action>` files under `controllers/` | Attribute routes on controller methods, grouped by module |
| API action files returning ad-hoc output | `/api/v1/...` JSON controllers, versioned |
| Selector/helper endpoints (`get_*_select`, `get_*_data`) | Small JSON endpoints or form-type data providers |
| PDF/print action scripts | Dedicated document service behind a controller action |
| Tech update actions | Console commands / scheduled tasks, not web routes |

## Migration outline

1. Inventory (this document): modules, actions, routing convention.
2. Symfony 7 skeleton + controller stubs (stages 1–2, done on `dev`); security/Twig interim UI follow in stage 5.
3. Migrate module by module (start with pure CRUD directories), keeping URL compatibility where needed.
4. API-first: versioned JSON endpoints consumed by the Vue frontend (separate repository).
5. Notifications, PDF generation and statistics as services; tech actions become console commands.

## Limitations of this document

- Based on static analysis of the legacy file tree (module/action inventory and front-controller dispatch). Runtime details (exact parameter handling, session guard edge cases, opaque legacy action abbreviations) must be confirmed during migration.
- No business data, credentials, hostnames or client names are included — by design.
