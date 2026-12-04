# ADR-005 - A fixed clock for local demonstrations

- **Status:** accepted
- **Context:** T-21 asks the seeder to leave **three overdue lines**. It cannot.
  A line falls due four days after the rental, the due date is computed by the
  domain from the instant of the rental, and the server owns that clock. The
  API offers no way to ask for a rental dated in the past, and article V
  forbids the seeder from writing rows itself, so the only honest ways to see
  the overdue screen were to wait four days or to leave the task unmet. For
  twelve days the seeder printed what it could not stage rather than faking it.
- **Decision:** the clock is already a port (D-05), so **change the clock, not
  the data**. `FILMGEAR_NOW` holds a UTC instant; when it is set, `SystemClock`
  answers that instant instead of the real one:

  ```php
  $this->app->singleton(Clock::class, static fn (): Clock => new SystemClock(
      $fixedNow === null ? null : (string) $fixedNow,
  ));
  ```

  Seed with the clock fixed in the past, then advance it. The rentals were
  created through the API, validated by the same rules as any other request,
  and the API computes them as overdue because its clock says so.
- **Locked shut.** The composition root refuses to start when the variable is
  set outside `local` or `testing`:

  ```php
  if ($fixedNow !== null && ! $this->app->environment(['local', 'testing'])) {
      throw new RuntimeException('FILMGEAR_NOW is only allowed in local or testing environments.');
  }
  ```

  It is blank by default in both `.env.example` files. A deployment that
  inherits it by accident does not start, which is louder than a deployment
  that silently serves yesterday.
- **Consequences:**
  - The demonstration costs two restarts of one container and no SQL.
  - The seeder leaves exactly three lines open, so after the clock advances
    those three are the overdue ones and nothing else is.
  - A second way to get the system's time now exists. It is one line in one
    adapter, guarded by environment, and `SystemClockTest` covers both halves.
- **Rejected:** writing `due_at` from the seeder, which is the state article V
  exists to prevent; and an offset header per request, which spreads the demo
  switch across every call instead of keeping it in the composition root.
- **Evidence:** `SystemClockTest`, and the procedure in
  [`../verification.md`](../verification.md) section 4. The procedure is
  documented and, at the time of writing, has not been executed end to end.
