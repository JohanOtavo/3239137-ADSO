# The team repository, seen from here

This delivery is individual. It sits beside a team project, **Gestión de
Cultivos**, whose documentation is graded separately and shared by everyone on
the team. This is what the team repository looked like when it was examined on
3 December 2026, and what it is missing.

## What it is

A six-folder project of the same shape as this one — `api`, `app`, `docs`,
`infra`, `page`, `tool` — but split across **sixteen repositories** wired
together with git submodules. The services under `api/` are separate
repositories: `auth`, `farms`, `agri`, `tasks`, `alerts`, `gateway`,
`monitoring`, `diagnosis`, `reports`, `files`, `ai`.

## What is missing, measured

The grading of 3 December reports **66.5 of 70** on the sections and **0 of
30** on congruence, where 3.5 would be enough to pass. Named gaps: one file
absent from section 00, two from section 05, and **seven `[Texto]`
placeholders** still in place.

Examining the clone turned up the reason none of that is visible from a normal
checkout:

```
git submodule status
-298d8b95701868d31bb745a20cd427e3b9d2e4f3 docs/project
```

The leading `-` means **not initialised**. `docs/project` is a submodule, and
the graded sections live inside it. A clone without `--recurse-submodules`
shows an empty folder, so anybody checking their own work from a fresh clone
sees nothing to fix.

Ten of the sixteen submodules are in the same state.

## What that means for whoever closes it

```bash
git submodule update --init docs/project
```

Then the three gaps are findable: the missing files in sections 00 and 05, and
the seven placeholders. The congruence score is the one worth the effort —
3.5 of 30 is the margin between the team passing and not, and congruence is
precisely what placeholders and missing sections destroy.

## Why it is recorded here

The team mark is shared, and an individual delivery that ignores it is
defending half a grade. The finding above — that the documentation is not
missing but unfetched — is the kind that stays invisible until somebody runs
`git submodule status` instead of trusting what `ls` shows.
