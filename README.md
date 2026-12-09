<p align="center">
    <a href="https://php-testo.github.io"><img alt="TESTO"
         src="https://github.com/php-testo/.github/blob/1.x/resources/logo-full.svg?raw=true"
         style="width: 2in; display: block"
    /></a>
</p>

<p align="center">PHP ORM benchmarks</p>

<div align="center">

[![Documentation](https://img.shields.io/badge/Documentation-blue?style=for-the-badge&logo=gitbook&logoColor=white)](https://php-testo.github.io)
[![Support on Boosty](https://img.shields.io/static/v1?style=for-the-badge&label=&message=Sponsorship&logo=Boosty&logoColor=white&color=%23F15F2C)](https://boosty.to/roxblnfk)

[![Latest release](https://img.shields.io/github/v/release/php-testo/benchmarks-orm?style=flat-square)](https://github.com/php-testo/benchmarks-orm/releases/latest)
[![Verify](https://img.shields.io/github/actions/workflow/status/php-testo/benchmarks-orm/verify.yml?branch=main&style=flat-square&label=verify)](https://github.com/php-testo/benchmarks-orm/actions/workflows/verify.yml?query=branch%3Amain)
[![Security](https://img.shields.io/github/actions/workflow/status/php-testo/benchmarks-orm/security.yml?branch=main&style=flat-square&label=security)](https://github.com/php-testo/benchmarks-orm/actions/workflows/security.yml?query=branch%3Amain)
[![License](https://img.shields.io/github/license/php-testo/benchmarks-orm?style=flat-square)](LICENSE.md)

</div>

<br />

The same scenarios on Cycle ORM (as a data mapper with [PromiseMapper](https://github.com/cycle/orm-promise-mapper) and as [ActiveRecord](https://github.com/cycle/active-record)), Doctrine ORM, Eloquent, CakePHP ORM, and the ActiveRecord of Yii 3 and of Yii 2, each measured against hand-written PDO code doing the same work, on SQLite, PostgreSQL and MySQL.

## Results

The tables below are written by the [Benchmarks](.github/workflows/benchmarks.yml) workflow on a GitHub-hosted runner (ubuntu-24.04). Each release of this repository carries the results of the ORM versions it ships:

1. [Renovate](.github/renovate.json) opens a `deps:` PR for every new release of an ORM under test, and [Verify](.github/workflows/verify.yml) checks that every contender still does the same work as PDO.
2. Once merged, [release-please](.github/workflows/create-release.yml) opens or updates the release PR, and the benchmarks run on its branch and commit these tables into it, along with [`results.json`](results.json): the same numbers with the metadata of the run, in the format of [`schema/results.schema.json`](schema/results.schema.json). The `Release results` status of the release PR turns green once they are committed.
3. Merging the release PR publishes the release with its changelog and its results. [Publish](.github/workflows/publish.yml) attaches `results.json` to the release and sends it to the [Testo site](https://php-testo.github.io), which keeps every published run. It opens a PR there, or pushes directly when the repository variable `DOCS_PUBLISH_MODE` is `push`.

<!-- results:start -->
### SQLite (in memory)

PHP 8.5.13, SQLite 3.45.1, Linux 7.0.0-1018-aws, 2026-12-09. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.19.1 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Eloquent 13.45.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.55 | CakePHP 5.4.5 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 2.4 µs | **22.7×** · 54.2 µs ±2% | **27.3×** · 65.1 µs ±4% | **29.9×** · 71.3 µs ±1% | **41.0×** · 98.0 µs ±3% | **24.0×** · 57.2 µs ±1% | **25.5×** · 61.0 µs ±1% | **50.2×** · 120 µs ±4% |
| List of 10 rows | 12.7 µs | **9.7×** · 122 µs ±1% | **11.4×** · 145 µs ±1% | **12.7×** · 161 µs ±4% | **14.2×** · 180 µs ±1% | **8.7×** · 111 µs ±6% | **8.9×** · 113 µs ±1% | **14.7×** · 186 µs ±2% |
| List of 100 rows | 101 µs | **6.1×** · 614 µs ±3% | **6.9×** · 694 µs ±3% | **7.4×** · 749 µs ±2% | **7.8×** · 791 µs ±2% | **4.6×** · 467 µs ±4% | **3.5×** · 350 µs ±5% | **6.1×** · 619 µs ±5% |
| List of 1000 rows | 962 µs | **4.6×** · 4.41 ms ±3% | **5.4×** · 5.18 ms ±8% | **5.6×** · 5.36 ms ±1% | **4.2×** · 4.06 ms ±3% | **2.7×** · 2.59 ms ±6% | **1.9×** · 1.83 ms ±5% | **3.4×** · 3.31 ms ±3% |
| 100 rows fetched again | 101 µs | **3.7×** · 376 µs ±9% | **3.6×** · 359 µs ±8% | **4.9×** · 495 µs ±4% | **7.8×** · 785 µs ±2% | **4.6×** · 462 µs ±4% | **3.3×** · 335 µs ±5% | **6.2×** · 620 µs ±4% |
| 100 rows as arrays | 33.1 µs | **8.8×** · 291 µs ±11% | **9.7×** · 322 µs ±3% | **11.3×** · 374 µs ±3% | **9.7×** · 323 µs ±6% | **12.9×** · 427 µs ±4% | **7.0×** · 233 µs ±4% | **17.9×** · 593 µs ±3% |
| Eager belongs-to, 100 posts | 152 µs | **10.3×** · 1.57 ms ±4% | **10.9×** · 1.65 ms ±3% | **7.1×** · 1.08 ms ±2% | **12.6×** · 1.91 ms ±4% | **6.0×** · 913 µs ±11% | **5.4×** · 823 µs ±4% | **11.3×** · 1.71 ms ±4% |
| Eager has-many, 20 users | 293 µs | **6.4×** · 1.88 ms ±4% | **6.8×** · 2.00 ms ±5% | **6.0×** · 1.77 ms ±1% | **7.5×** · 2.20 ms ±2% | **4.2×** · 1.23 ms ±3% | **3.6×** · 1.06 ms ±3% | **7.6×** · 2.22 ms ±2% |
| Lazy belongs-to, 100 posts | 147 µs | **8.4×** · 1.23 ms ±3% | **9.2×** · 1.35 ms ±3% | **10.8×** · 1.58 ms ±2% | **32.4×** · 4.75 ms ±3% | **14.8×** · 2.17 ms ±2% | **14.7×** · 2.15 ms ±2% | **86.1×** · 12.63 ms ±2% |
| All 10 000 posts | 10.71 ms | **4.6×** · 49.73 ms ±6% | **5.3×** · 56.40 ms ±3% | **5.4×** · 57.65 ms ±1% | **3.8×** · 40.43 ms ±2% | **2.4×** · 26.07 ms ±2% | **1.6×** · 17.31 ms ±1% | **2.2×** · 23.91 ms ±2% |
| Insert 100 users | 233 µs | **11.3×** · 2.65 ms ±8% | **18.5×** · 4.31 ms ±2% | **9.2×** · 2.15 ms ±6% | **22.8×** · 5.31 ms ±3% | **9.9×** · 2.31 ms ±2% | **8.9×** · 2.07 ms ±3% | **18.5×** · 4.31 ms ±1% |
| Insert 20 users + 100 posts | 334 µs | **9.5×** · 3.18 ms ±5% | **13.9×** · 4.62 ms ±6% | **7.7×** · 2.58 ms ±2% | **24.1×** · 8.03 ms ±3% | **8.0×** · 2.66 ms ±2% | **6.7×** · 2.25 ms ±2% | **16.4×** · 5.46 ms ±5% |
| Update 100 users | 188 µs | **18.9×** · 3.54 ms ±5% | **27.7×** · 5.19 ms ±4% | **11.4×** · 2.15 ms ±3% | **32.4×** · 6.07 ms ±4% | **10.3×** · 1.94 ms ±7% | **10.5×** · 1.98 ms ±4% | **23.1×** · 4.33 ms ±3% |
| Delete 100 posts | 196 µs | **14.0×** · 2.75 ms ±4% | **21.9×** · 4.29 ms ±2% | **11.6×** · 2.28 ms ±4% | **16.2×** · 3.18 ms ±4% | **7.4×** · 1.46 ms ±4% | **7.4×** · 1.45 ms ±9% | **18.9×** · 3.70 ms ±3% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Eloquent | Yii3 AR | Yii2 AR | CakePHP |
|---|---|---|---|---|---|---|---|
| 13.6 MiB | 36.7 MiB | 40.2 MiB | 22.2 MiB | 21.9 MiB | 18.7 MiB | 16.0 MiB | 21.3 MiB |

### PostgreSQL

PHP 8.5.13, PostgreSQL 18.7 (Debian 18.7-1.pgdg13+5), Linux 7.0.0-1020-azure, 2026-12-09. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.19.1 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Eloquent 13.45.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.55 | CakePHP 5.4.5 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 64.5 µs | **1.9×** · 124 µs ±4% | **2.2×** · 141 µs ±2% | **2.7×** · 171 µs ±4% | **5.3×** · 343 µs ±3% | **4.2×** · 273 µs ±9% | **4.4×** · 281 µs ±7% | **6.3×** · 405 µs ±6% |
| List of 10 rows | 83.9 µs | **2.7×** · 223 µs ±4% | **2.8×** · 237 µs ±5% | **3.3×** · 281 µs ±5% | **4.8×** · 399 µs ±3% | **4.0×** · 333 µs ±3% | **4.1×** · 344 µs ±3% | **5.5×** · 461 µs ±6% |
| List of 100 rows | 188 µs | **3.5×** · 659 µs ±4% | **4.0×** · 755 µs ±11% | **4.5×** · 841 µs ±10% | **5.1×** · 952 µs ±6% | **3.4×** · 645 µs ±3% | **2.9×** · 549 µs ±6% | **4.8×** · 905 µs ±2% |
| List of 1000 rows | 1.28 ms | **3.3×** · 4.24 ms ±10% | **3.7×** · 4.73 ms ±2% | **4.9×** · 6.29 ms ±14% | **3.2×** · 4.04 ms ±3% | **2.1×** · 2.72 ms ±4% | **2.0×** · 2.60 ms ±10% | **2.7×** · 3.44 ms ±3% |
| 100 rows fetched again | 180 µs | **2.6×** · 468 µs ±3% | **2.5×** · 458 µs ±5% | **3.2×** · 572 µs ±4% | **5.4×** · 970 µs ±8% | **3.6×** · 655 µs ±13% | **3.0×** · 538 µs ±5% | **5.1×** · 917 µs ±5% |
| 100 rows as arrays | 119 µs | **3.1×** · 364 µs ±7% | **3.3×** · 397 µs ±4% | **3.7×** · 445 µs ±11% | **4.3×** · 514 µs ±10% | **4.9×** · 589 µs ±4% | **3.6×** · 425 µs ±5% | **7.1×** · 845 µs ±4% |
| Eager belongs-to, 100 posts | 410 µs | **4.0×** · 1.64 ms ±10% | **4.4×** · 1.79 ms ±5% | **3.3×** · 1.35 ms ±10% | **5.6×** · 2.29 ms ±4% | **3.2×** · 1.29 ms ±4% | **3.1×** · 1.27 ms ±5% | **4.8×** · 1.99 ms ±6% |
| Eager has-many, 20 users | 570 µs | **3.9×** · 2.20 ms ±4% | **3.6×** · 2.05 ms ±3% | **3.5×** · 2.01 ms ±5% | **4.7×** · 2.66 ms ±13% | **2.8×** · 1.61 ms ±9% | **2.6×** · 1.51 ms ±4% | **4.9×** · 2.77 ms ±9% |
| Lazy belongs-to, 100 posts | 907 µs | **2.2×** · 1.99 ms ±10% | **2.3×** · 2.10 ms ±3% | **3.0×** · 2.73 ms ±6% | **36.4×** · 33.00 ms ±8% | **27.3×** · 24.74 ms ±6% | **27.5×** · 24.95 ms ±2% | **57.7×** · 52.35 ms ±2% |
| All 10 000 posts | 22.59 ms | **2.7×** · 61.14 ms ±2% | **3.1×** · 71.07 ms ±3% | **3.3×** · 73.59 ms ±1% | **2.5×** · 56.34 ms ±2% | **1.7×** · 37.69 ms ±12% | **1.2×** · 26.94 ms ±2% | **1.6×** · 35.48 ms ±6% |
| Insert 100 users | 6.60 ms | **1.5×** · 10.12 ms ±2% | **4.1×** · 26.96 ms ±12% | **2.8×** · 18.75 ms ±4% | **5.0×** · 33.18 ms ±4% | **3.7×** · 24.44 ms ±7% | **3.8×** · 25.05 ms ±4% | **4.4×** · 29.29 ms ±2% |
| Insert 20 users + 100 posts | 8.70 ms | **1.5×** · 13.03 ms ±6% | **2.2×** · 19.25 ms ±7% | **2.7×** · 23.10 ms ±4% | **4.9×** · 42.77 ms ±4% | **3.7×** · 32.28 ms ±5% | **3.7×** · 32.47 ms ±4% | **4.7×** · 41.10 ms ±4% |
| Update 100 users | 6.75 ms | **1.7×** · 11.48 ms ±10% | **4.3×** · 28.82 ms ±12% | **1.7×** · 11.16 ms ±3% | **4.9×** · 32.93 ms ±2% | **3.8×** · 25.42 ms ±1% | **3.8×** · 25.85 ms ±3% | **4.5×** · 30.50 ms ±4% |
| Delete 100 posts | 6.41 ms | **1.5×** · 9.85 ms ±13% | **3.9×** · 24.87 ms ±6% | **1.5×** · 9.87 ms ±4% | **3.9×** · 25.13 ms ±3% | **3.4×** · 21.83 ms ±5% | **3.4×** · 21.96 ms ±2% | **4.0×** · 25.82 ms ±3% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Eloquent | Yii3 AR | Yii2 AR | CakePHP |
|---|---|---|---|---|---|---|---|
| 13.6 MiB | 33.8 MiB | 37.2 MiB | 22.1 MiB | 21.9 MiB | 18.1 MiB | 15.4 MiB | 21.3 MiB |

### MySQL

PHP 8.5.13, MySQL 8.4.13, Linux 7.0.0-1020-azure, 2026-12-09. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.19.1 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Eloquent 13.45.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.55 | CakePHP 5.4.5 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 117 µs | **1.9×** · 223 µs ±3% | **2.1×** · 245 µs ±3% | **2.0×** · 234 µs ±4% | **3.3×** · 383 µs ±1% | **1.9×** · 218 µs ±4% | **1.8×** · 206 µs ±4% | **2.8×** · 327 µs ±5% |
| List of 10 rows | 135 µs | **2.4×** · 325 µs ±4% | **2.5×** · 344 µs ±6% | **2.5×** · 338 µs ±5% | **3.5×** · 470 µs ±2% | **2.1×** · 284 µs ±4% | **1.9×** · 263 µs ±4% | **2.8×** · 377 µs ±3% |
| List of 100 rows | 285 µs | **3.1×** · 878 µs ±4% | **3.4×** · 980 µs ±5% | **3.6×** · 1.03 ms ±3% | **4.5×** · 1.27 ms ±4% | **2.4×** · 682 µs ±3% | **1.9×** · 540 µs ±3% | **3.1×** · 882 µs ±3% |
| List of 1000 rows | 1.75 ms | **3.6×** · 6.29 ms ±9% | **3.9×** · 6.90 ms ±10% | **3.8×** · 6.57 ms ±2% | **3.5×** · 6.05 ms ±4% | **1.9×** · 3.38 ms ±7% | **1.4×** · 2.45 ms ±7% | **2.3×** · 4.05 ms ±3% |
| 100 rows fetched again | 279 µs | **2.3×** · 639 µs ±3% | **2.2×** · 603 µs ±7% | **2.6×** · 736 µs ±4% | **4.5×** · 1.25 ms ±2% | **2.4×** · 667 µs ±4% | **1.9×** · 537 µs ±7% | **3.2×** · 890 µs ±4% |
| 100 rows as arrays | 184 µs | **2.7×** · 492 µs ±6% | **2.9×** · 537 µs ±5% | **3.2×** · 584 µs ±5% | **3.2×** · 584 µs ±4% | **3.3×** · 608 µs ±3% | **2.1×** · 383 µs ±8% | **4.4×** · 812 µs ±3% |
| Eager belongs-to, 100 posts | 474 µs | **4.2×** · 2.00 ms ±4% | **4.3×** · 2.05 ms ±5% | **3.0×** · 1.43 ms ±6% | **6.0×** · 2.84 ms ±3% | **2.8×** · 1.31 ms ±6% | **2.6×** · 1.24 ms ±6% | **4.4×** · 2.08 ms ±4% |
| Eager has-many, 20 users | 915 µs | **3.2×** · 2.89 ms ±6% | **3.1×** · 2.81 ms ±3% | **2.5×** · 2.25 ms ±4% | **3.9×** · 3.55 ms ±3% | **2.1×** · 1.90 ms ±3% | **1.8×** · 1.68 ms ±4% | **3.2×** · 2.93 ms ±4% |
| Lazy belongs-to, 100 posts | 1.47 ms | **2.1×** · 3.12 ms ±5% | **2.3×** · 3.38 ms ±3% | **2.3×** · 3.35 ms ±4% | **24.3×** · 35.65 ms ±2% | **12.1×** · 17.74 ms ±3% | **12.5×** · 18.32 ms ±2% | **24.4×** · 35.83 ms ±1% |
| All 10 000 posts | 21.46 ms | **3.8×** · 81.30 ms ±2% | **4.1×** · 88.30 ms ±1% | **3.6×** · 76.24 ms ±2% | **3.1×** · 66.60 ms ±2% | **2.2×** · 46.80 ms ±4% | **1.7×** · 36.65 ms ±5% | **1.8×** · 38.34 ms ±3% |
| Insert 100 users | 14.61 ms | **2.0×** · 28.97 ms ±56% | **4.0×** · 59.11 ms ±12% | **2.0×** · 29.38 ms ±35% | **3.1×** · 45.65 ms ±29% | **1.3×** · 18.87 ms ±24% | **1.2×** · 18.15 ms ±14% | **1.9×** · 27.56 ms ±16% |
| Insert 20 users + 100 posts | 19.49 ms | **1.8×** · 35.47 ms ±42% | **2.5×** · 49.22 ms ±29% | **1.3×** · 25.64 ms ±35% | **2.7×** · 53.35 ms ±32% | **2.4×** · 46.12 ms ±37% | **1.2×** · 22.56 ms ±2% | **1.6×** · 31.30 ms ±13% |
| Update 100 users | 20.19 ms | **1.4×** · 29.17 ms ±45% | **3.4×** · 68.86 ms ±20% | **1.3×** · 25.42 ms ±54% | **3.1×** · 61.62 ms ±26% | **2.1×** · 43.00 ms ±21% | **1.0×** · 20.83 ms ±5% | **1.4×** · 28.54 ms ±10% |
| Delete 100 posts | 17.59 ms | **1.3×** · 23.09 ms ±31% | **3.1×** · 54.04 ms ±22% | **1.2×** · 21.17 ms ±22% | **2.3×** · 40.98 ms ±27% | **1.2×** · 20.77 ms ±22% | **1.1×** · 18.52 ms ±23% | **1.3×** · 22.48 ms ±8% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Eloquent | Yii3 AR | Yii2 AR | CakePHP |
|---|---|---|---|---|---|---|---|
| 16.7 MiB | 33.8 MiB | 37.3 MiB | 25.3 MiB | 21.9 MiB | 18.9 MiB | 15.4 MiB | 24.4 MiB |

<!-- results:end -->

## How it works

- **Same data.** 1000 users with 10 posts each, and 1000 articles with 3 of 50 tags each, apart from users and posts so their relations cost the other scenarios nothing. SQLite lives in memory and every benchmark process fills its own copy; PostgreSQL and MySQL are filled once per run by `bin/seed`.
- **Same work.** Every contender implements the operations of [`OrmBench`](src/OrmBench.php), and `bin/verify` checks before each run that it loads and writes exactly the rows the PDO baseline does.
- **One process per contender.** Each ORM lives in `contenders/<name>` with its own `composer.json`, so their dependencies never meet. [PHPBench](https://github.com/phpbench/phpbench) runs every iteration in a fresh process.
- **Relative to PDO.** Each ORM runs together with the PDO baseline, all of one database on the same runner, and the tables show ORM time divided by the median PDO time of those runs. The ratio can be compared across databases and runners, where absolute times can't; the absolute time and its relative standard deviation are shown next to it.
- **PDO at its best.** The baseline uses prepared statements and one round trip per row written: `INSERT … RETURNING id` on PostgreSQL, where `lastInsertId()` would query the sequence again.
- **Reads start cold.** The identity map is cleared before each read, except in "100 rows fetched again", which repeats a query while its entities are still loaded.
- **Writes are rolled back.** Each write runs in a transaction that is rolled back, so the data never drifts.
- **Production-like setup.** OPcache on, Xdebug off; Doctrine caches metadata and DQL in memory, as a production setup would; Yii 2 runs with its query logging and profiling off, as its guide advises for production.

### Scenarios

| Scenario | What it does |
|---|---|
| Find by primary key | One user by id |
| List of 10 / 100 / 1000 rows | The first users ordered by id |
| 100 rows fetched again | The same 100 users while they are still in the identity map |
| 100 rows as arrays | 100 users through the ORM query layer, without entities |
| Eager belongs-to, 100 posts | 100 posts with their authors loaded up front (10 distinct users) |
| Eager has-many, 20 users | 20 users with all their posts (200 posts) |
| Eager many-to-many, 100 articles | 100 articles with all their tags: 300 links to 50 distinct tags, each tag shared by 6 articles |
| Lazy belongs-to, 100 posts | 100 posts, then each author through the relation |
| All 10 000 posts | Every post at once; the memory table comes from this one |
| Insert 100 users | 100 new users saved |
| Insert 20 users + 100 posts | 20 users with 5 posts each saved together |
| Update 100 users | Load 100 users, change a field, save |
| Delete 100 posts | Load 100 posts, delete each one |

### Differences between the ORMs that show in the numbers

- **Identity map.** Cycle (both modes) and Doctrine keep one object per row: a lazy relation loads each of the 10 authors once, and a repeated query reuses the loaded entities. Eloquent, CakePHP and both Yii ActiveRecords have no identity map: a lazy relation queries once per post (100 queries), and a repeated query builds new models.
- **Shared tags.** The 300 links of the many-to-many scenario point to 50 tags. Cycle and Doctrine build 50 tag objects through the identity map; both Yii ActiveRecords build 50 too, since they read the link table first and then fetch each tag once with `IN`. Eloquent and CakePHP join the link table into the tags query and build an object per link: 300 tags, Eloquent also a pivot model for each.
- **Lazy relations.** With Cycle DataMapper (PromiseMapper) a lazy relation holds a `Promise` the code calls `fetch()` on; Cycle ActiveRecord and Doctrine put a proxy object there; Eloquent and Yii load it on property or method access. CakePHP has no lazy relations: the code loads one into an entity with `loadInto()`, which queries the post again with its author.
- **Eager loading.** Cycle, Doctrine and CakePHP join the author into the posts query; Cycle and CakePHP load a has-many or many-to-many collection with a second query, Doctrine fetch-joins it. Eloquent and Yii load every eager relation with a second query.
- **Writing.** The data mappers collect the changes and flush them in one unit of work: one `run()` for Cycle DataMapper, one `flush()` for Doctrine. CakePHP writes a list with `saveMany()` or `deleteMany()`: one statement per entity, the whole list in one transaction. The ActiveRecords save one record per call, each in its own unit of work: `saveOrFail()` for Cycle ActiveRecord, `save()` for Eloquent and Yii.
- **Saving a graph.** Both Cycle modes, Doctrine and CakePHP save the posts by cascade from their user; with Eloquent the posts are saved through the relation, with Yii one by one.

## Running locally

Requires PHP 8.5 with `pdo_sqlite` (and `pdo_pgsql`, `pdo_mysql` for those databases).

```shell
composer install
for c in contenders/*/; do composer install --working-dir="$c"; done

php bin/verify                  # every contender does the same work as PDO
php bin/run                     # all contenders on SQLite: results/sqlite/*.xml
php bin/report                  # the tables
php bin/report --json=results.json && php bin/validate results.json

docker compose up -d --wait     # PostgreSQL on 15432, MySQL on 13306
DB=pgsql php bin/run cycle doctrine -- --iterations=5
```

`bin/run` passes everything after `--` to PHPBench. The connection is set by `DB` (`sqlite`, `pgsql`, `mysql`) and `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`.

## Adding a contender

1. Create `contenders/<name>` with a `composer.json` that autoloads `DbInterop\Benchmarks\<Name>\` from `src/`.
2. Put the entities into `src/` and a `bench/<Name>Bench.php` extending [`OrmBench`](src/OrmBench.php).
3. Register it in [`Contenders`](src/Contenders.php) and make `php bin/verify <name>` pass.
4. Add its packages to `matchPackageNames` in [`renovate.json`](.github/renovate.json), so Renovate bumps them.
