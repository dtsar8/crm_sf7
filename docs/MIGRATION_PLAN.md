# Migration plan (SDLC) — legacy controllers → Symfony 7 modules

Goal: rebuild the legacy file-based CRM (see `README.md` for the controller
inventory, legacy routing and interaction diagrams) as a Symfony 7 application
with a Vue frontend (separate repository). All module and route names in this
plan are neutral/generic English.

## Process rules (all stages)

- Branch per stage: `feature/stage-<n>-<slug>` → PR description (what/why/how verified) → merge to `main`.
- Conventional Commits (`feat:`, `fix:`, `test:`, `docs:`, `chore:`, `ci:`), no direct pushes of unfinished work to `main` in later stages.
- **Tests first at each stage boundary:** route/behaviour tests are committed with or before the code they cover.
- Coverage gates (PCOV/Xdebug in CI): controllers ≥ 90% line coverage from stage 2 on; domain layer ≥ 80% from stage 3 on; overall ≥ 80% from stage 4 on. A stage is not done below its gate.
- Every stage: `composer install` from lock file must be clean; CI green (lint + tests) is a merge precondition.
- No secrets, hostnames, client data or real names in code, tests, fixtures or docs. Test DB is SQLite, fixtures are fictional.

## Stage 0 — Inventory (done)

- Static analysis of the legacy codebase: module/action inventory, file-based routing (`/<module>/<action>` via front controller), module interaction map.
- Output: `README.md` (controller table, legacy + target diagrams).
- Commits: `docs: detailed README …`.

## Stage 1 — Foundation skeleton (done with this series)

Tasks:

- Symfony 7 LTS skeleton (`symfony/skeleton`, PHP ≥ 8.2), `symfony/test-pack` (PHPUnit, BrowserKit).
- GitHub Actions CI: composer validate/install, PHPUnit.
- Commits:
  - `docs: SDLC migration plan with stages, commits and test/coverage gates` (this file)
  - `chore: Symfony 7 skeleton with test-pack`
  - `ci: GitHub Actions workflow (composer install + phpunit)`

DoD:

- [x] `bin/console` boots, kernel compiles cache in test env
- [x] `vendor/bin/phpunit` runs (0 tests yet is acceptable at this commit)
- [x] CI workflow present and green on a clean runner

## Stage 2 — Controller skeleton for all modules (done with this series)

Tasks:

- One controller class per neutral module (Auth, Users, Clients, Partners, Catalog, Trips,
  Locations, Payments, Promotions, Inventory, Notifications, Statistics, Guides, Transport,
  API, ExternalAPI, Tech) — 17 controllers.
- Attribute routes mirroring the legacy convention, cleaned up:
  CRUD modules → `GET /<module>`, `POST /<module>/add`, `POST /<module>/{id}/edit`, `POST /<module>/{id}/delete`;
  Trips extra actions (sell, ticket view/print/PDF, status update, helper selects);
  API under `/api/v1/...`, integration endpoints under `/api/external/...`;
  Tech actions under `/tech/...` (to become console commands in stage 6).
- Stub responses: JSON `{module, action, legacy, status: "skeleton"}` — no business logic yet.
- Tests: `ModulesRouteTest` (WebTestCase) — one case per route group (delivered: 119 tests / 524 assertions, all 94 routes):
  every module list route, sample CRUD routes for Users/Catalog/Trips, Trips sell + ticket-pdf,
  API + ExternalAPI routes, Tech routes. All must return HTTP 200 with the expected JSON shape.
- Coverage gate: **100% of routes exercised by tests; controller line coverage ≥ 90%** (measured 2026-12-16: 100% of stub lines, 564/564; CI uploads the report, hard fail threshold from stage 3).

Commits:

- `feat: controller skeletons for 17 modules (attribute routes, JSON stubs)`
- `test: WebTestCase route smoke for all module routes`

DoD:

- [x] All 17 controllers + routes registered (`bin/console debug:router` lists them)
- [x] Route tests green locally and in CI
- [x] Coverage report generated in CI (PCOV); gate checked by reviewer until a hard CI threshold is wired

## Stage 3 — Domain layer per module group

Groups (order by risk):

1. Reference directories: Users, Clients, Locations, Guides, Transport (CRUD, low coupling)
2. Catalog + Inventory + Promotions (pricing/stock inputs)
3. Payments (cashbox entries)

Tasks per group:

- Entities + Doctrine mappings (SQLite for tests, production DB driver decided here), repositories, fixtures (fictional data only).
- Services for write operations; controllers delegate and validate input.
- Replace stubs module by module; keep route URLs stable from stage 2.

Tests (per group):

- Unit tests for services (validation, invariants): ≥ 15 cases per group.
- Repository/integration tests against SQLite test DB: ≥ 10 cases per group.
- Existing route tests extended with persisted-data assertions (list shows fixture rows).

Coverage gate: domain layer (Entity/Service/Repository) ≥ 80% line coverage; no stage merge below gate.

Commits (pattern per group): `feat(<module>): entities, repository and service` → `test(<module>): repository + service tests` → `feat(<module>): wire controller to service`.

## Stage 4 — Core business flow: Trips sales

Tasks:

- Trips scheduling (date/time, guides/transport/location assignment rules as services).
- Sales flow: `sell` → ticket creation → payment entry (Payments) → promotion application.
- Ticket rendering: PDF generation service (view + print), status workflow (`update_ticket_status`, status log).
- Notifications on status changes (SMS/mail gateway abstraction; fake transport in tests).

Tests:

- Functional end-to-end test of the sales flow (create trip → sell → pay → ticket PDF contains expected data): ≥ 5 scenarios incl. failure paths (sold out, missing guide, inactive client).
- Unit tests for pricing/status invariants: ≥ 20 cases.
- PDF smoke test (non-empty output, expected header/footer markers).

Coverage gate: overall project ≥ 80%; Trips/Payments services ≥ 85%.

## Stage 5 — Security and interim UI

Tasks:

- Authenticator (session), role model; impersonation (`login_as`) as an explicit, audited feature.
- Account-state guard from the legacy front controller (disabled accounts → blocked page), covered by tests.
- Twig interim pages mirroring legacy views for the migrated modules.

Tests:

- Security tests: anonymous redirect, role matrix per module, impersonation audit log, disabled-account block: ≥ 15 cases.
- Twig rendering smoke tests per migrated module.

## Stage 6 — API hardening and Vue integration

Tasks:

- `/api/v1` contract freeze (OpenAPI), error format unification (problem+json), pagination/filter conventions.
- ExternalAPI endpoints documented as integration contract (reserve → confirm flow).
- Tech actions → console commands + scheduler; web routes removed or kept as admin triggers behind roles.
- Vue frontend lives in its separate repository; this repo guarantees the contract via tests.

Tests:

- Contract tests against OpenAPI schema (response shapes for all API routes).
- Handover test: scripted client flow (catalog → trips → reserve → ticket) against the API only.

Coverage gate: API controllers ≥ 90%, overall ≥ 80% maintained.

## Stage 7 — Hardening and release v1.0.0

Tasks:

- Healthcheck endpoint, structured logging, profiler disabled in prod, security headers.
- README final: runbook pointer, deployment (Docker), configuration via env vars (`.env.example` only placeholders).
- Release: tag `v1.0.0`, CHANGELOG finalized, coverage badge in README.

Tests:

- Full suite in CI with coverage gate enforced (fail below 80% overall / 90% controllers).
- Smoke deploy test: `docker compose up` → healthcheck green → API smoke script passes.

## Test volume summary (planned)

| Stage | Test types | New tests (target) | Coverage gate |
|---|---|---|---|
| 1 | smoke (kernel boot) | 0–1 | — |
| 2 | WebTestCase route smoke | ≥ 35 | routes 100%, controllers ≥ 90% |
| 3 | unit + integration per group | ≥ 25/group | domain ≥ 80% |
| 4 | functional E2E + unit | ≥ 25 | overall ≥ 80%, sales ≥ 85% |
| 5 | security + rendering | ≥ 15 | auth code ≥ 90% |
| 6 | contract + client flow | ≥ 20 | API ≥ 90% |
| 7 | deploy smoke | full suite | gates enforced in CI |

## Explicit non-goals / constraints

- No legacy code, templates, credentials, hostnames or business data are copied into this repository.
- Legacy action abbreviations that are opaque (e.g. in Partners/Statistics) are kept as-is in inventories and renamed only when their behaviour is understood and tested.
- The Vue frontend is a separate repository; this plan covers only the backend contract it consumes.
