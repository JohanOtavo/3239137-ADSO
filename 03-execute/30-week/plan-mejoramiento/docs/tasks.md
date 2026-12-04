# Tasks - film-gear

A task is finished when its **evidence** exists and can be executed (article XII). Starting state for all of
them: **pending**.

This document is what the completeness of the project is measured against. It promises what will be delivered,
not what would be nice to deliver.

| # | Task | Depends on | Evidence |
|---|---|---|---|
| T-01 | Laravel skeleton and `GET /health` | - | `GET /api/v1/health` answers `{"status":"ok"}`; the container starts with one command |
| T-02 | Initial migration: six tables, FKs, unique indexes, the three `CHECK` constraints and the five categories | T-01 | The queries in `data-model.md` section 10 return what is documented; no column carries a `DEFAULT` |
| T-03 | Domain: `ModelCode`, `Quantity`, `DocumentNumber`, `DateRange` | T-01 | Unit tests: model code of 4 to 20 characters, quantity above zero, end on or after start |
| T-04 | Domain: `Equipment` (`withdraw`, `restock`, total change, soft delete) | T-03 | Tests: never below zero, never above the total, lowering the total below what is out fails |
| T-05 | Domain: `Rental` (`addItem`, `returnItem`, computed state, four days, at most two lines) | T-04 | Tests with a fake `Clock`: `open`, `overdue`, `closed` |
| T-06 | Domain: `Producer` and `User` (name normalisation, valid role) | T-03 | `"Ana "` becomes `ana`; the `admin` role is rejected through the API |
| T-07 | Ports and **authentication** use cases (`LoginService`, `CreateAdvisorService`) | T-06 | US-01 and US-02 pass against doubles |
| T-08 | Ports and **equipment** use cases (create, search, edit, soft delete, photo) | T-04 | US-03 and US-04 pass against doubles |
| T-09 | **Rent** use case (`RentEquipmentService`) | T-05, T-08 | US-06 in full: the two item limit, overdue items, no units |
| T-10 | **Return** and **overdue** use cases | T-09 | US-07 and US-09; returning twice gives `ITEM_ALREADY_RETURNED` |
| T-11 | **Most-requested report** use case and its read port | T-09 | US-10; the old name survives a rename ([ADR-004](adr/adr-004-aggregated-frozen-report.md)) |
| T-12 | Persistence adapter: equipment, producer and user repositories | T-02, T-08 | Integration tests against a real PostgreSQL |
| T-13 | Persistence adapter: rental repository with conditional write | T-12, T-09 | Two rentals of the last unit: one 201, one 409 (NFR-2) |
| T-14 | Security adapter: password hashing and JWT | T-07 | The password never appears in logs or responses (NFR-3) |
| T-15 | Photo adapter (disk) | T-08 | A 2 MB PNG is accepted; 3 MB gives 422; no photo leaves `photo_key` null |
| T-16 | HTTP adapter: routes from [`api-contract.md`](api-contract.md), single error body, role authorisation | T-10, T-11, T-14, T-15 | A contract test walking every route and the fourteen codes |
| T-17 | Composition root and boot (first admin from the environment) | T-16 | The system starts against an empty database and the admin can sign in |
| T-18 | Language guard: `tool/check-language.mjs` and its workflow | T-01 | The script fails when a Spanish identifier or comment is introduced |
| T-19 | Architecture tests (articles I, II and III) | T-17 | The test fails when a forbidden import is introduced |
| T-20 | `infra`: `docker compose up` starts an empty engine, the API and the frontend | T-17 | One command; the database has no tables until migrations run |
| T-21 | `tool`: seeder through the **API** (40+ equipment, 10 producers, 15 rentals, 3 overdue) | T-17 | After running it, `/rentals/overdue` returns 3 lines and the report has rows |
| T-22 | `app`: sign in, catalogue, producers, rent, return, overdue, report | T-16 | A manual end-to-end run |
| T-23 | `page`: public presentation site | - | Opens without the API; reads well on phone and desktop |

## Test files

The plan asks for **15 or more**. This list is what is promised:

| Folder | Files |
|---|---|
| `tests/Unit/Domain/` | `ModelCodeTest`, `QuantityTest`, `DocumentNumberTest`, `DateRangeTest`, `EquipmentTest`, `RentalTest`, `RentalItemTest`, `ProducerBorrowingLimitTest`, `UserTest` |
| `tests/Unit/Application/` | `LoginServiceTest`, `CreateAdvisorServiceTest`, `RentEquipmentServiceTest`, `ReturnRentalItemServiceTest`, `MostRequestedReportServiceTest`, `EquipmentCatalogServiceTest` |
| `tests/Unit/Adapters/` | `JwtTokenIssuerTest`, `MultipartBodyTest` |
| `tests/Architecture/` | `LayerDependenciesTest` |
| `tests/Integration/` | `EquipmentRepositoryTest`, `RentalRepositoryTest`, `ApiContractTest`, `ConcurrencyTest`, `CatalogSearchPerformanceTest` |

Twenty-three files were promised and thirty exist. Four of the promised
names are not among them, and this is what replaced each one and why (T-30).

| Promised | Shipped as | Why |
|---|---|---|
| `EquipmentRepositoryTest` | `EquipmentCatalogTest` | It drives the catalogue over HTTP, repository included. A name saying "repository" would promise a unit test of one class and deliver an end-to-end one |
| `RentalRepositoryTest` | `RentalFlowTest` | The same: a rental from the producer to the report, not one adapter in isolation |
| `ApiContractTest` | `ErrorContractTest` | It walks the fourteen error codes, which is the part of the contract a client cannot discover by reading a happy path |
| `ConcurrencyTest` | `ConcurrentWithdrawalTest` | There is one race in this system and the name says which |
| `CatalogSearchPerformanceTest` | `tool/load-search.mjs` | NFR-1 is measured from outside the server over 5,000 pieces of equipment. Inside PHPUnit it would measure a query, not what a browser waits for |

Three more exist that were never promised: `AuthFlowTest`, `PasswordNeverLeaksTest`
and `SetEquipmentPhotoServiceTest`, plus four adapter tests. They came from
gaps found while running the finished system.

Five of the integration files need PostgreSQL; the rest run against nothing.

## Definition of done

A task becomes **done** only when its evidence has been executed and has passed. Not when the code exists, not
when it "should work", and not when the test is written but has never been run. That is article XII, and it is
what the reference project broke by declaring twenty-three tasks finished with eleven of them lacking executable
evidence.

The real state of each task lives in the commit history and in the output of `composer test`, not in a table in
this document that somebody has to keep up to date by hand.

## Follow-up findings and current status

The implementation review added T-24 through T-32 after the original twenty-three
tasks. Most defects have code and automated evidence now. The remaining
limitation is runtime verification of the local overdue demo after the clock
override was added on 2026-12-03.

| # | Finding | Current evidence | Status |
|---|---|---|---|
| T-24 | Most-requested report is admin-only | Route middleware, admin-only menu, and `ErrorContractTest` asserts advisor receives 403 | Implemented; PHP suite must be run |
| T-25 | Contract shape matches API | Contract and presenter use `items` and `days_overdue` | Implemented |
| T-26 | Error-code coverage | `ErrorContractTest` exercises the fourteen codes | Implemented; PHP suite must be run |
| T-27 | Photo validation | `SetEquipmentPhotoServiceTest` checks size, content type and null photo key | Implemented; PHP suite must be run |
| T-28 | Password does not leak | `PasswordNeverLeaksTest` checks response and log output | Implemented; PHP suite must be run |
| T-29 | Rental line behavior | `RentalItemTest` checks frozen values and duplicate return | Implemented; PHP suite must be run |
| T-30 | Test-file names reconciled | The substitutions are listed above; the performance check runs from `tool` | Documented |
| T-31 | Three overdue lines for the demo | `FILMGEAR_NOW` is local/testing-only; seeder leaves exactly three lines open and the API computes overdue state | Implemented; end-to-end run still required |
| T-32 | Seven-screen signed-in walk | Operator report in [`verification.md`](verification.md) section 7, dated 2026-11-15 | Reported by operator; not independently repeated |

The repository has 31 PHP test files. The API and integration suites must be
run in the configured PHP 8.3 and PostgreSQL environment; a Compose run must
also execute T-21's two-stage clock procedure before that requirement can be
called verified. `verification.md` distinguishes those new checks from the
earlier run instead of treating the old output as evidence for new code.
