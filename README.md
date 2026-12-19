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

PHP 8.5.14, SQLite 3.45.1, Linux 7.0.0-1018-aws, 2026-12-19. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.20.0 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.56 | CakePHP 5.4.5 | Eloquent 13.48.0 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 1.6 µs | **35.6×** · 55.5 µs ±0% | **42.1×** · 65.7 µs ±1% | **44.0×** · 68.8 µs ±1% | **33.9×** · 53.0 µs ±6% | **38.6×** · 60.2 µs ±1% | **71.6×** · 112 µs ±1% | **54.6×** · 85.2 µs ±4% |
| List of 10 rows | 6.1 µs | **18.5×** · 113 µs ±2% | **22.0×** · 135 µs ±1% | **23.5×** · 144 µs ±1% | **15.9×** · 97.2 µs ±3% | **17.8×** · 109 µs ±1% | **27.1×** · 166 µs ±2% | **26.3×** · 161 µs ±1% |
| List of 100 rows | 39.8 µs | **12.8×** · 509 µs ±3% | **15.3×** · 610 µs ±4% | **15.0×** · 596 µs ±5% | **8.6×** · 343 µs ±4% | **8.3×** · 330 µs ±5% | **12.9×** · 515 µs ±3% | **17.6×** · 702 µs ±1% |
| List of 1000 rows | 365 µs | **9.7×** · 3.54 ms ±2% | **11.7×** · 4.26 ms ±3% | **11.4×** · 4.14 ms ±2% | **4.4×** · 1.62 ms ±7% | **4.2×** · 1.52 ms ±3% | **5.8×** · 2.12 ms ±8% | **9.8×** · 3.58 ms ±3% |
| 100 rows fetched again | 40.2 µs | **8.5×** · 344 µs ±4% | **8.3×** · 334 µs ±3% | **9.3×** · 376 µs ±4% | **9.1×** · 367 µs ±4% | **8.2×** · 328 µs ±6% | **12.8×** · 515 µs ±4% | **17.6×** · 710 µs ±2% |
| 100 rows as arrays | 27.4 µs | **8.3×** · 229 µs ±5% | **9.5×** · 260 µs ±3% | **10.0×** · 274 µs ±12% | **12.1×** · 331 µs ±6% | **9.7×** · 266 µs ±4% | **17.2×** · 470 µs ±3% | **9.7×** · 266 µs ±6% |
| Eager belongs-to, 100 posts | 73.5 µs | **17.9×** · 1.32 ms ±7% | **18.8×** · 1.38 ms ±3% | **11.5×** · 843 µs ±4% | **11.1×** · 812 µs ±5% | **10.7×** · 783 µs ±7% | **20.8×** · 1.53 ms ±3% | **22.6×** · 1.66 ms ±4% |
| Eager has-many, 20 users | 132 µs | **11.7×** · 1.54 ms ±3% | **13.4×** · 1.76 ms ±3% | **10.9×** · 1.43 ms ±4% | **7.2×** · 950 µs ±5% | **7.5×** · 983 µs ±6% | **15.0×** · 1.97 ms ±3% | **14.7×** · 1.93 ms ±5% |
| Eager many-to-many, 100 articles | 135 µs | **21.4×** · 2.89 ms ±1% | **24.1×** · 3.24 ms ±2% | **12.5×** · 1.68 ms ±2% | **10.8×** · 1.45 ms ±2% | **10.2×** · 1.37 ms ±3% | **22.5×** · 3.03 ms ±2% | **38.6×** · 5.21 ms ±1% |
| Lazy belongs-to, 100 posts | 74.3 µs | **15.6×** · 1.16 ms ±3% | **17.3×** · 1.29 ms ±3% | **18.8×** · 1.39 ms ±3% | **24.2×** · 1.80 ms ±2% | **27.5×** · 2.05 ms ±3% | **142.4×** · 10.58 ms ±2% | **56.7×** · 4.21 ms ±3% |
| All 10 000 posts | 4.51 ms | **7.6×** · 34.32 ms ±1% | **9.6×** · 43.16 ms ±2% | **9.1×** · 41.18 ms ±1% | **3.5×** · 15.64 ms ±5% | **3.3×** · 14.97 ms ±2% | **3.2×** · 14.56 ms ±3% | **7.2×** · 32.60 ms ±1% |
| Insert 100 users | 141 µs | **16.6×** · 2.35 ms ±2% | **27.7×** · 3.91 ms ±3% | **13.6×** · 1.92 ms ±3% | **13.2×** · 1.86 ms ±3% | **12.3×** · 1.73 ms ±7% | **27.0×** · 3.81 ms ±2% | **25.6×** · 3.61 ms ±2% |
| Insert 20 users + 100 posts | 198 µs | **15.1×** · 2.99 ms ±3% | **21.0×** · 4.16 ms ±1% | **10.9×** · 2.17 ms ±2% | **11.3×** · 2.24 ms ±3% | **10.6×** · 2.10 ms ±3% | **23.7×** · 4.69 ms ±2% | **28.5×** · 5.64 ms ±2% |
| Update 100 users | 119 µs | **29.5×** · 3.50 ms ±5% | **42.0×** · 4.99 ms ±4% | **15.5×** · 1.84 ms ±4% | **15.8×** · 1.88 ms ±6% | **16.4×** · 1.95 ms ±5% | **35.0×** · 4.17 ms ±2% | **43.3×** · 5.14 ms ±3% |
| Delete 100 posts | 129 µs | **20.6×** · 2.65 ms ±3% | **31.3×** · 4.03 ms ±3% | **16.0×** · 2.06 ms ±5% | **10.9×** · 1.40 ms ±6% | **11.1×** · 1.43 ms ±3% | **27.3×** · 3.52 ms ±4% | **22.1×** · 2.84 ms ±4% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Yii3 AR | Yii2 AR | CakePHP | Eloquent |
|---|---|---|---|---|---|---|---|
| 9.5 MiB | 25.3 MiB | 28.5 MiB | 18.8 MiB | 14.7 MiB | 15.4 MiB | 18.2 MiB | 21.3 MiB |

### PostgreSQL

PHP 8.5.14, PostgreSQL 18.7 (Debian 18.7-1.pgdg13+5), Linux 7.0.0-1018-aws, 2026-12-19. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.20.0 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.56 | CakePHP 5.4.5 | Eloquent 13.48.0 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 44.7 µs | **3.0×** · 135 µs ±11% | **3.3×** · 149 µs ±8% | **3.4×** · 154 µs ±8% | **5.8×** · 259 µs ±17% | **5.6×** · 251 µs ±14% | **9.1×** · 406 µs ±7% | **6.9×** · 310 µs ±8% |
| List of 10 rows | 60.9 µs | **3.7×** · 228 µs ±7% | **4.0×** · 246 µs ±5% | **4.1×** · 252 µs ±8% | **4.4×** · 268 µs ±14% | **4.6×** · 281 µs ±12% | **7.2×** · 441 µs ±5% | **6.3×** · 381 µs ±10% |
| List of 100 rows | 109 µs | **5.9×** · 645 µs ±4% | **6.7×** · 738 µs ±3% | **7.1×** · 775 µs ±6% | **4.7×** · 517 µs ±12% | **5.3×** · 582 µs ±9% | **7.8×** · 851 µs ±7% | **9.7×** · 1.06 ms ±6% |
| List of 1000 rows | 797 µs | **4.9×** · 3.93 ms ±3% | **5.9×** · 4.72 ms ±2% | **5.9×** · 4.71 ms ±2% | **2.8×** · 2.25 ms ±5% | **2.5×** · 2.02 ms ±8% | **3.2×** · 2.53 ms ±4% | **4.9×** · 3.88 ms ±2% |
| 100 rows fetched again | 109 µs | **4.3×** · 465 µs ±7% | **4.4×** · 485 µs ±4% | **4.8×** · 524 µs ±7% | **5.1×** · 554 µs ±10% | **5.2×** · 572 µs ±7% | **7.6×** · 825 µs ±8% | **9.0×** · 983 µs ±7% |
| 100 rows as arrays | 97.4 µs | **3.6×** · 353 µs ±7% | **3.6×** · 353 µs ±11% | **4.2×** · 412 µs ±8% | **5.3×** · 513 µs ±6% | **4.0×** · 390 µs ±12% | **8.8×** · 859 µs ±7% | **5.0×** · 485 µs ±10% |
| Eager belongs-to, 100 posts | 331 µs | **4.8×** · 1.59 ms ±6% | **5.3×** · 1.76 ms ±4% | **3.9×** · 1.29 ms ±8% | **3.5×** · 1.17 ms ±7% | **3.8×** · 1.25 ms ±6% | **12.5×** · 4.15 ms ±1% | **7.0×** · 2.31 ms ±4% |
| Eager has-many, 20 users | 406 µs | **5.3×** · 2.14 ms ±4% | **5.1×** · 2.08 ms ±4% | **4.3×** · 1.75 ms ±3% | **3.4×** · 1.38 ms ±5% | **3.6×** · 1.48 ms ±7% | **6.5×** · 2.66 ms ±3% | **6.2×** · 2.52 ms ±3% |
| Eager many-to-many, 100 articles | 393 µs | **8.7×** · 3.40 ms ±2% | **9.0×** · 3.55 ms ±2% | **5.1×** · 2.01 ms ±2% | **5.8×** · 2.28 ms ±4% | **5.4×** · 2.12 ms ±5% | **9.6×** · 3.77 ms ±2% | **15.5×** · 6.09 ms ±2% |
| Lazy belongs-to, 100 posts | 738 µs | **2.7×** · 1.99 ms ±6% | **2.9×** · 2.15 ms ±6% | **3.2×** · 2.39 ms ±5% | **29.3×** · 21.61 ms ±4% | **29.7×** · 21.90 ms ±3% | **75.7×** · 55.85 ms ±2% | **37.8×** · 27.93 ms ±2% |
| All 10 000 posts | 11.33 ms | **3.3×** · 37.92 ms ±2% | **4.5×** · 51.34 ms ±1% | **4.3×** · 48.97 ms ±1% | **2.0×** · 22.32 ms ±2% | **1.8×** · 20.93 ms ±2% | **1.7×** · 18.98 ms ±3% | **3.4×** · 38.72 ms ±11% |
| Insert 100 users | 4.89 ms | **1.9×** · 9.07 ms ±13% | **4.7×** · 22.83 ms ±5% | **2.9×** · 13.94 ms ±11% | **4.1×** · 19.88 ms ±13% | **4.0×** · 19.43 ms ±12% | **5.4×** · 26.57 ms ±5% | **5.4×** · 26.17 ms ±9% |
| Insert 20 users + 100 posts | 7.44 ms | **1.5×** · 11.37 ms ±6% | **2.2×** · 16.51 ms ±8% | **2.6×** · 19.16 ms ±11% | **3.3×** · 24.72 ms ±9% | **3.4×** · 25.16 ms ±4% | **4.8×** · 35.75 ms ±8% | **5.0×** · 36.93 ms ±6% |
| Update 100 users | 5.23 ms | **2.2×** · 11.26 ms ±9% | **4.7×** · 24.65 ms ±7% | **1.7×** · 9.12 ms ±12% | **4.1×** · 21.34 ms ±9% | **4.2×** · 21.92 ms ±10% | **5.4×** · 28.17 ms ±6% | **5.4×** · 28.00 ms ±4% |
| Delete 100 posts | 5.71 ms | **1.6×** · 9.04 ms ±6% | **3.8×** · 21.97 ms ±6% | **1.6×** · 9.14 ms ±5% | **3.4×** · 19.24 ms ±8% | **3.6×** · 20.28 ms ±7% | **4.3×** · 24.53 ms ±8% | **3.9×** · 22.33 ms ±5% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Yii3 AR | Yii2 AR | CakePHP | Eloquent |
|---|---|---|---|---|---|---|---|
| 9.5 MiB | 22.6 MiB | 25.7 MiB | 18.8 MiB | 14.1 MiB | 14.8 MiB | 18.2 MiB | 21.3 MiB |

### MySQL

PHP 8.5.14, MySQL 8.4.13, Linux 7.0.0-1018-aws, 2026-12-19. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.20.0 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.56 | CakePHP 5.4.5 | Eloquent 13.48.0 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 55.0 µs | **2.8×** · 153 µs ±8% | **2.8×** · 155 µs ±10% | **2.5×** · 140 µs ±6% | **2.4×** · 129 µs ±9% | **2.2×** · 124 µs ±12% | **4.5×** · 246 µs ±4% | **4.2×** · 230 µs ±6% |
| List of 10 rows | 66.5 µs | **3.3×** · 221 µs ±5% | **3.5×** · 230 µs ±7% | **3.7×** · 243 µs ±7% | **2.8×** · 189 µs ±10% | **2.7×** · 178 µs ±9% | **4.0×** · 266 µs ±5% | **4.6×** · 306 µs ±5% |
| List of 100 rows | 106 µs | **5.9×** · 628 µs ±4% | **6.9×** · 738 µs ±4% | **6.7×** · 710 µs ±7% | **4.0×** · 426 µs ±8% | **4.1×** · 434 µs ±7% | **5.9×** · 625 µs ±6% | **8.6×** · 913 µs ±7% |
| List of 1000 rows | 637 µs | **5.9×** · 3.77 ms ±2% | **7.3×** · 4.67 ms ±3% | **6.8×** · 4.36 ms ±3% | **2.5×** · 1.62 ms ±7% | **2.6×** · 1.67 ms ±5% | **3.8×** · 2.40 ms ±10% | **6.1×** · 3.89 ms ±2% |
| 100 rows fetched again | 119 µs | **3.9×** · 468 µs ±7% | **4.2×** · 501 µs ±8% | **3.9×** · 469 µs ±6% | **3.5×** · 422 µs ±7% | **3.5×** · 414 µs ±8% | **5.5×** · 653 µs ±8% | **7.5×** · 895 µs ±5% |
| 100 rows as arrays | 128 µs | **2.8×** · 358 µs ±11% | **2.9×** · 375 µs ±9% | **3.0×** · 389 µs ±8% | **2.9×** · 372 µs ±6% | **2.5×** · 315 µs ±5% | **4.8×** · 617 µs ±7% | **3.4×** · 431 µs ±9% |
| Eager belongs-to, 100 posts | 235 µs | **6.4×** · 1.52 ms ±5% | **6.9×** · 1.63 ms ±3% | **4.2×** · 995 µs ±3% | **4.3×** · 1.00 ms ±9% | **4.0×** · 950 µs ±5% | **7.0×** · 1.66 ms ±2% | **8.8×** · 2.07 ms ±3% |
| Eager has-many, 20 users | 521 µs | **3.7×** · 1.95 ms ±5% | **4.3×** · 2.23 ms ±3% | **3.2×** · 1.69 ms ±3% | **2.4×** · 1.25 ms ±7% | **2.5×** · 1.29 ms ±7% | **4.6×** · 2.37 ms ±6% | **4.8×** · 2.50 ms ±5% |
| Eager many-to-many, 100 articles | 466 µs | **8.1×** · 3.77 ms ±2% | **8.8×** · 4.09 ms ±3% | **4.5×** · 2.11 ms ±3% | **4.5×** · 2.10 ms ±6% | **4.2×** · 1.95 ms ±5% | **7.9×** · 3.66 ms ±3% | **13.2×** · 6.16 ms ±2% |
| Lazy belongs-to, 100 posts | 795 µs | **2.6×** · 2.06 ms ±5% | **2.8×** · 2.25 ms ±6% | **2.8×** · 2.20 ms ±6% | **10.8×** · 8.59 ms ±3% | **11.7×** · 9.32 ms ±4% | **35.6×** · 28.31 ms ±6% | **23.4×** · 18.58 ms ±4% |
| All 10 000 posts | 9.55 ms | **4.0×** · 38.28 ms ±1% | **4.8×** · 45.95 ms ±1% | **4.4×** · 41.73 ms ±2% | **1.9×** · 17.87 ms ±4% | **1.9×** · 17.97 ms ±2% | **1.8×** · 17.14 ms ±2% | **3.8×** · 36.56 ms ±10% |
| Insert 100 users | 6.34 ms | **1.6×** · 10.00 ms ±2% | **4.4×** · 27.67 ms ±2% | **1.4×** · 8.67 ms ±4% | **1.4×** · 8.79 ms ±3% | **1.5×** · 9.55 ms ±3% | **2.1×** · 13.11 ms ±3% | **3.2×** · 20.39 ms ±2% |
| Insert 20 users + 100 posts | 8.21 ms | **1.6×** · 13.26 ms ±2% | **2.4×** · 19.47 ms ±2% | **1.4×** · 11.53 ms ±2% | **1.3×** · 11.06 ms ±2% | **1.5×** · 12.17 ms ±3% | **2.2×** · 18.41 ms ±3% | **3.5×** · 28.40 ms ±2% |
| Update 100 users | 7.41 ms | **2.0×** · 14.86 ms ±3% | **4.7×** · 35.17 ms ±2% | **1.3×** · 9.94 ms ±3% | **1.5×** · 10.77 ms ±2% | **1.5×** · 11.47 ms ±4% | **2.3×** · 17.09 ms ±3% | **3.3×** · 24.58 ms ±2% |
| Delete 100 posts | 6.88 ms | **1.7×** · 11.45 ms ±3% | **4.1×** · 28.54 ms ±2% | **1.4×** · 9.42 ms ±2% | **1.3×** · 8.87 ms ±3% | **1.3×** · 9.27 ms ±2% | **1.9×** · 12.87 ms ±3% | **2.8×** · 18.96 ms ±3% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Yii3 AR | Yii2 AR | CakePHP | Eloquent |
|---|---|---|---|---|---|---|---|
| 12.4 MiB | 22.5 MiB | 25.8 MiB | 21.7 MiB | 14.9 MiB | 14.9 MiB | 21.0 MiB | 21.4 MiB |

### CPU work

Tally 1.0.2, PHP 8.5.14, SQLite in memory, one call of each scenario under CodSpeed's CPU simulation. Each cell: cycles relative to hand-written PDO (lower is better), then the cycles. Unlike the times, the counts do not depend on the machine.

| Scenario | PDO | Cycle DM 2.20.0 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.56 | CakePHP 5.4.5 | Eloquent 13.48.0 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 33K | **7.3×** · 239K | **8.6×** · 283K | **7.8×** · 256K | **6.4×** · 209K | **6.5×** · 212K | **14.8×** · 485K | **13.5×** · 443K |
| List of 10 rows | 85K | **8.9×** · 760K | **10.7×** · 910K | **11.2×** · 953K | **5.7×** · 482K | **5.6×** · 472K | **7.6×** · 644K | **11.5×** · 981K |
| List of 100 rows | 682K | **9.1×** · 6.24M | **10.9×** · 7.44M | **11.3×** · 7.72M | **5.0×** · 3.41M | **4.7×** · 3.22M | **4.1×** · 2.77M | **9.6×** · 6.52M |
| List of 1000 rows | 6.67M | **9.1×** · 61.04M | **10.9×** · 72.84M | **11.4×** · 76.17M | **4.9×** · 32.78M | **4.6×** · 30.81M | **3.6×** · 23.95M | **9.3×** · 61.87M |
| 100 rows fetched again | 682K | **5.3×** · 3.59M | **4.1×** · 2.80M | **7.0×** · 4.79M | **5.0×** · 3.40M | **4.7×** · 3.22M | **4.1×** · 2.77M | **9.6×** · 6.52M |
| 100 rows as arrays | 439K | **3.4×** · 1.51M | **3.5×** · 1.55M | **6.7×** · 2.96M | **5.9×** · 2.59M | **1.5×** · 652K | **4.7×** · 2.08M | **1.7×** · 767K |
| Eager belongs-to, 100 posts | 1.11M | **10.7×** · 11.79M | **11.8×** · 13.04M | **9.5×** · 10.51M | **4.3×** · 4.70M | **5.2×** · 5.71M | **7.3×** · 8.12M | **13.3×** · 14.71M |
| Eager has-many, 20 users | 1.93M | **8.2×** · 15.75M | **10.2×** · 19.73M | **9.8×** · 18.95M | **4.4×** · 8.43M | **4.6×** · 8.82M | **4.4×** · 8.51M | **10.5×** · 20.17M |
| Eager many-to-many, 100 articles | 2.16M | **17.8×** · 38.56M | **19.7×** · 42.52M | **11.5×** · 24.80M | **6.4×** · 13.78M | **5.5×** · 11.79M | **11.5×** · 24.94M | **35.3×** · 76.32M |
| Lazy belongs-to, 100 posts | 994K | **9.2×** · 9.17M | **10.9×** · 10.79M | **10.2×** · 10.18M | **26.1×** · 26.00M | **28.2×** · 28.06M | **104.9×** · 104.33M | **59.9×** · 59.56M |
| All 10 000 posts | 90.31M | **8.4×** · 756.21M | **9.9×** · 895.46M | **9.1×** · 821.18M | **4.2×** · 374.81M | **4.0×** · 358.78M | **3.5×** · 320.19M | **8.0×** · 719.15M |
| Insert 100 users | 2.31M | **12.0×** · 27.80M | **18.7×** · 43.27M | **10.2×** · 23.59M | **12.0×** · 27.70M | **9.8×** · 22.75M | **19.2×** · 44.24M | **18.4×** · 42.55M |
| Insert 20 users + 100 posts | 3.33M | **11.6×** · 38.41M | **12.5×** · 41.64M | **8.3×** · 27.50M | **10.5×** · 34.91M | **8.6×** · 28.44M | **17.1×** · 56.80M | **17.5×** · 58.25M |
| Update 100 users | 2.02M | **18.3×** · 37.03M | **25.7×** · 51.85M | **11.7×** · 23.74M | **10.7×** · 21.66M | **10.6×** · 21.35M | **20.3×** · 41.09M | **28.2×** · 57.04M |
| Delete 100 posts | 2.22M | **11.9×** · 26.48M | **19.7×** · 43.76M | **9.3×** · 20.58M | **6.6×** · 14.70M | **6.8×** · 15.07M | **14.8×** · 32.86M | **12.3×** · 27.42M |

<!-- results:end -->

## How it works

- **Same data.** 1000 users with 10 posts each, and 1000 articles with 3 of 50 tags each, apart from users and posts so their relations cost the other scenarios nothing. No column holds a date: most ORMs turn one into an object and Yii 2 keeps it a string, so a date would measure that choice instead of the ORM. SQLite lives in memory and every benchmark process fills its own copy; PostgreSQL and MySQL are filled once per run by `bin/seed`.
- **Same work.** Every contender implements the operations of [`OrmBench`](src/OrmBench.php), and `bin/verify` checks before each run that it loads and writes exactly the rows the PDO baseline does.
- **One process per contender.** Each ORM lives in `contenders/<name>` with its own `composer.json`, so their dependencies never meet. [PHPBench](https://github.com/phpbench/phpbench) runs every iteration in a fresh process.
- **Relative to PDO.** Each ORM runs together with the PDO baseline, all of one database on the same runner, and the tables show ORM time divided by the median PDO time of those runs. The ratio can be compared across databases and runners, where absolute times can't; the absolute time and its relative standard deviation are shown next to it.
- **A reference on every runner.** The PostgreSQL and MySQL runners also measure PDO on SQLite in memory, three times spread over the job, and `results.json` carries the median as `reference`: what the queries cost in PHP without a database server, on the same machine as the contenders.
- **CPU work, counted instead of timed.** Runners differ in CPU model, and PHP code does not speed up on a faster CPU by as much as PDO and SQLite, which are mostly C, so a ratio of times moves by up to a quarter from one runner to another. `bin/count` runs every scenario once more on SQLite in memory under [Tally](https://github.com/phpstan/tally), which counts CPU instructions and estimates cycles under CodSpeed's CPU simulation, the same on any machine. `results.json` carries them as `tally`, and the Testo site scores the ORMs by their cycles.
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
- **Cycle options.** Both Cycle modes run with `withResolveRelationsFromHeap()` and `withDisposeOnHeapClean()`: a lazy to-one relation whose target is already in the heap gets that entity at load time, and `Heap::clean()` between runs unlinks the entities it forgets instead of leaving them to the garbage collector. They also run with `withIgnoreUninitializedRelations()`, the default of the next major version.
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

composer bin tally install      # Linux only
php bin/count cycle-mapper      # PDO and Cycle under Tally: results/tally/*/
```

`bin/run` passes everything after `--` to PHPBench. The connection is set by `DB` (`sqlite`, `pgsql`, `mysql`) and `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`.

## Adding a contender

1. Create `contenders/<name>` with a `composer.json` that autoloads `DbInterop\Benchmarks\<Name>\` from `src/`.
2. Put the entities into `src/` and a `bench/<Name>Bench.php` extending [`OrmBench`](src/OrmBench.php).
3. Register it in [`Contenders`](src/Contenders.php) and make `php bin/verify <name>` pass.
4. Pin the exact versions of the ORM and its DBAL in that `composer.json`, and add both to `matchPackageNames` in [`renovate.json`](.github/renovate.json), so Renovate bumps them.
