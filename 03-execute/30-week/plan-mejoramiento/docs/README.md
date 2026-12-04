# docs

The written half of film-gear. Code answers *how*; these answer *what* and
*why*, and they are the only place either is decided.

## Read them in this order

| # | Document | What it settles |
|---|---|---|
| 1 | [`constitution.md`](constitution.md) | The twelve articles the rest obeys. Layers, schema ownership, language, evidence |
| 2 | [`spec.md`](spec.md) | Actors, scope, ten user stories with acceptance criteria, six business rules, five non-functional requirements |
| 3 | [`data-model.md`](data-model.md) | The six tables, their constraints and indexes. **The only place the schema is defined** |
| 4 | [`api-contract.md`](api-contract.md) | The twenty endpoints, the one error body, the fourteen codes. **The only place the wire format is defined** |
| 5 | [`architecture.md`](architecture.md) | How the folders map to the layers, and what may import what |
| 6 | [`plan.md`](plan.md) | The order the work was going to be done in, and why that order |
| 7 | [`tasks.md`](tasks.md) | T-01 to T-32, each with the evidence that closes it |
| 8 | [`testing.md`](testing.md) | What each suite proves, and what none of them do |
| 9 | [`verification.md`](verification.md) | The run from an empty machine, with the output each command printed |
| 10 | [`schedule.md`](schedule.md) | The sessions, and what landed in each |
| 11 | [`sources.md`](sources.md) | Decisions taken by the operator, and what is still unproven |
| 12 | [`defense.md`](defense.md) | The live walkthrough, and the questions it has to survive |
| 13 | [`team-project-review.md`](team-project-review.md) | The state of the team repository this delivery sits beside |
| — | [`adr/`](adr/README.md) | Five decisions that were expensive to make and would be expensive to revisit |

## Two rules that keep these honest

**One subject, one document.** The schema is in `data-model.md` and nowhere
else; the wire format is in `api-contract.md` and nowhere else. A rule written
twice is a rule that will disagree with itself by the second week.

**Nothing here declares finished what is not** (article XII). `tasks.md` names
the evidence for each task, `verification.md` holds the output of running it,
and where something has not been executed, both say so.

## Language

These documents are in English, like the code and the comments. Error messages
and screen labels are Spanish, because a user reads them. That split is
article XI, and `tool/check-language.mjs` enforces the code half of it on every
push.
