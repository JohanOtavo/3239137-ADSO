# Defending this in person

What to show, in what order, and the questions the walkthrough has to survive.
The point is not to recite the documents: it is to be able to open any one of
them and answer *why* without hedging.

## The walkthrough, in order

| # | Show | Say |
|---|---|---|
| 1 | `docker compose up --build` from `infra` | One command. The engine arrives with **zero tables** across both schemas; the migration creates six; the administrator is provisioned at boot |
| 2 | `psql -c "\dt filmgear.*"` before and after | Article V: the schema belongs to the migration, and `infra` holds not one `CREATE TABLE` |
| 3 | Sign in as `admin`, then as `asesor` | The menu changes. Then show that the menu is **not** the control |
| 4 | `curl` the report with the advisor's token | **403.** The server refuses what the menu hides |
| 5 | Catalogue: create, search, retire | The model code frees up when equipment is retired. The partial unique index is why |
| 6 | Rent two pieces, then a third | **422 PRODUCER_LIMIT_EXCEEDED**, with the current count in the body |
| 7 | Return one line, then return it again | **409 ITEM_ALREADY_RETURNED**, and the unit came back once |
| 8 | The most-requested report | Rename the equipment first. The report does not follow the rename |

## The questions, and where the answer lives

| Question | Answer |
|---|---|
| Why hexagonal for a CRUD this size? | The rules are the valuable part and they are testable without a database. `LayerDependenciesTest` enforces it, and it has fixtures proving it can fail |
| Two advisors, one unit left. What happens? | ADR-002. The units are the version token; the conditional write makes one caller win and tells the other it lost. `ConcurrentWithdrawalTest` races two real PostgreSQL sessions |
| Where is the rental state stored? | Nowhere. It is computed. The filters are `EXISTS` subqueries over the lines (article VII, AC-08.3) |
| Equipment gets renamed. What happens to last month's report? | Nothing. The line froze the name at the instant of the rental. ADR-004 |
| Why soft delete? | ADR-003. A rental that names retired equipment must still read, and the code frees up for a new piece |
| How do you know the password never leaks? | `PasswordNeverLeaksTest` signs in, creates an advisor, and reads the log back. NFR-3 is tested, not asserted |
| 300 ms with 5,000 pieces — is that repeatable? | It was run twice: 40.2 ms and 46.2 ms at p95. Both are in `verification.md`; the difference is the machine |
| Why is the overdue screen empty? | The clock belongs to the server. ADR-005 is how the demonstration moves it, and nothing writes a date behind the API's back |
| What is not finished? | Say it plainly. `tasks.md` and `verification.md` both name what was not executed |

## The live change

Expect to be asked to change something while they watch. The safe one is a
**business number**, because they live in one file by design (BR-2):

```php
// api/config/filmgear.php
'rental_days' => 4,
'max_open_equipment_per_producer' => 2,
```

Change `rental_days`, restart the API container, record a rental, show the new
due date. It touches no code, and it demonstrates the reason the numbers were
put in config in the first place.

Do **not** volunteer a change to the domain under time pressure. If pushed,
the honest answer is which test would have to change first.

## Two things to admit before being asked

- The overdue screen needs the clock moved; the procedure is documented and
  was not executed end to end.
- The documentation is in English by decision. Article XI states the split and
  the reason.

Saying these first costs two sentences. Being caught on them costs the room.
