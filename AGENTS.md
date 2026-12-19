# AGENTS.md

Benchmarks of PHP ORMs against hand-written PDO. [README.md](README.md) explains the method, the scenarios, the commands and how to add a contender: read it before changing anything that affects the numbers.

## Fairness

Every number is a ratio to the PDO baseline, so a change is only valid when the work stays identical:

- `php bin/verify` is the gate: every contender loads and writes exactly the rows PDO does. Run it after touching a contender, `src/Pdo/` or `OrmBench`.
- A scenario lives in six places that change together: the subject in `src/OrmBench.php`, the PDO baseline in `src/Pdo/`, every `contenders/*/bench/*Bench.php`, the metronome in `src/Metronome/`, its forwarding method in `tally/ScenarioBench.php`, and the Scenarios table in the README.
- `src/Metronome/` is frozen: the Testo site scores every published run against its times, so any change to it, even a refactoring, changes the scores and needs every published release rerun. Change it only together with a new scenario.
- `bin/count` counts the scenarios with Tally. The counts depend on the Tally version, the PHP patch release and the runner image, so Tally is pinned exactly in `vendor-bin/tally/composer.json`; bumping it changes every count.
- Each ORM runs its idiomatic, production-like path, and PDO runs at its best. Tuning one contender is a change to the comparison: say so in the PR.

## Contenders

- Each `contenders/<name>` is a separate composer project with its own `vendor/`. ORM packages go into its `composer.json`, never into the root one.
- Contenders pin exact versions of the ORM and its DBAL (`"2.19.1"`, no ranges); supporting packages such as `symfony/cache` take a range and stay out of `renovate.json`. Renovate bumps the pinned ones as `deps:` PRs, and the report names the version it measured. `composer.lock` is ignored everywhere.
- The namespace is `DbInterop\Benchmarks\…` for historical reasons; keep it.

## Generated files

- The README section between `<!-- results:start -->` and `<!-- results:end -->` and `results.json` are written by the Benchmarks workflow on the release PR (`bin/report --write`, `--json`). Numbers from a local machine never go there.
- Every push to `main` rebuilds the release PR and drops its results until the benchmarks commit new ones. The release PR is ready to merge only when its `Release results` status is green; merged earlier, the release ships stale `results.json` and Publish rejects it.
- `CHANGELOG.md` and `.github/version.json` belong to release-please.
- `schema/results.schema.json` is the contract with the Testo site (php-testo.github.io), which renders every published `results.json`. A change that breaks old documents bumps the `schema` const, and the site needs a matching change.

## Code and commits

- PHP 8.5. Code style is spiral/code-style, installed in `vendor-bin/code-style`: `composer bin code-style install`, then `composer cs:fix`. CI also fixes style on every push.
- Commits follow Conventional Commits; release-please builds the changelog from them. `feat`, `fix`, `perf`, `docs`, `deps` and `refactor` reach the changelog, while `ci`, `chore`, `test` and `style` stay out of it (`.github/.release-please-config.json`). A change to how something is measured is `fix` or `feat`, since it moves the numbers.
- Code, comments and docs are in English.
