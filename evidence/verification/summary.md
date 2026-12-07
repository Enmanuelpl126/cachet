# Verification results

## Property and unit tests

The latest Infection initial test run completed successfully with 7 unit tests in approximately 7 seconds.

## Mutation testing

Latest reported run:

- Mutations generated: 10
- Killed by tests: 8
- Escaped: 1 (`PublicVisibility` on `AppServiceProvider::bootRoute()`)
- Timed out: 1 (`ArrayItemRemoval` on the `email_verified_at` cast in `User`)
- Mutation code coverage: 100%
- Covered Code MSI: 90%

The timeout is inconclusive and is not a killed mutant. The escaped visibility mutant remains undetected by the current assertions.

Infection is configured to write its text log to `evidence/verification/infection.log`.
