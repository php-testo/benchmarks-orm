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
| Find by primary key | 1.6 µs | **35.6×** · 55.6 µs ±1% | **42.1×** · 65.8 µs ±1% | **43.7×** · 68.3 µs ±2% | **34.3×** · 53.6 µs ±1% | **38.2×** · 59.7 µs ±2% | **71.6×** · 112 µs ±2% | **54.8×** · 85.6 µs ±1% |
| List of 10 rows | 6.2 µs | **18.5×** · 114 µs ±1% | **22.0×** · 136 µs ±2% | **23.3×** · 144 µs ±3% | **16.0×** · 98.4 µs ±1% | **17.7×** · 109 µs ±1% | **27.0×** · 166 µs ±2% | **26.1×** · 161 µs ±1% |
| List of 100 rows | 39.7 µs | **13.0×** · 518 µs ±5% | **15.5×** · 614 µs ±4% | **15.2×** · 605 µs ±2% | **9.0×** · 359 µs ±5% | **8.2×** · 327 µs ±4% | **12.9×** · 511 µs ±4% | **17.7×** · 701 µs ±4% |
| List of 1000 rows | 364 µs | **9.3×** · 3.37 ms ±4% | **11.5×** · 4.18 ms ±3% | **10.9×** · 3.97 ms ±2% | **4.2×** · 1.52 ms ±6% | **4.2×** · 1.51 ms ±4% | **5.9×** · 2.16 ms ±9% | **9.8×** · 3.56 ms ±2% |
| 100 rows fetched again | 39.6 µs | **9.2×** · 363 µs ±4% | **8.5×** · 337 µs ±5% | **9.9×** · 391 µs ±2% | **8.8×** · 350 µs ±4% | **8.0×** · 317 µs ±5% | **13.4×** · 529 µs ±4% | **17.8×** · 704 µs ±3% |
| 100 rows as arrays | 27.5 µs | **8.6×** · 236 µs ±4% | **9.7×** · 267 µs ±4% | **10.1×** · 278 µs ±4% | **11.6×** · 318 µs ±7% | **9.8×** · 270 µs ±5% | **17.7×** · 488 µs ±4% | **9.4×** · 259 µs ±6% |
| Eager belongs-to, 100 posts | 73.7 µs | **17.9×** · 1.32 ms ±3% | **19.4×** · 1.43 ms ±2% | **11.5×** · 846 µs ±3% | **10.6×** · 783 µs ±9% | **11.1×** · 822 µs ±5% | **20.2×** · 1.49 ms ±2% | **23.0×** · 1.69 ms ±1% |
| Eager has-many, 20 users | 132 µs | **12.1×** · 1.59 ms ±3% | **14.0×** · 1.85 ms ±3% | **11.0×** · 1.45 ms ±2% | **7.2×** · 952 µs ±4% | **7.4×** · 982 µs ±3% | **14.8×** · 1.95 ms ±2% | **14.5×** · 1.91 ms ±3% |
| Eager many-to-many, 100 articles | 134 µs | **21.6×** · 2.90 ms ±1% | **24.4×** · 3.27 ms ±2% | **12.6×** · 1.69 ms ±2% | **10.5×** · 1.42 ms ±3% | **10.0×** · 1.34 ms ±5% | **22.8×** · 3.06 ms ±3% | **38.8×** · 5.22 ms ±2% |
| Lazy belongs-to, 100 posts | 74.7 µs | **15.0×** · 1.12 ms ±3% | **16.9×** · 1.26 ms ±5% | **18.7×** · 1.40 ms ±4% | **24.2×** · 1.81 ms ±2% | **27.4×** · 2.05 ms ±2% | **143.1×** · 10.68 ms ±2% | **56.7×** · 4.23 ms ±2% |
| All 10 000 posts | 4.48 ms | **7.8×** · 35.03 ms ±1% | **9.8×** · 44.08 ms ±1% | **9.4×** · 41.93 ms ±2% | **3.5×** · 15.63 ms ±1% | **3.4×** · 15.20 ms ±1% | **3.3×** · 14.86 ms ±3% | **7.6×** · 34.20 ms ±1% |
| Insert 100 users | 141 µs | **17.0×** · 2.41 ms ±6% | **27.7×** · 3.92 ms ±4% | **13.6×** · 1.93 ms ±3% | **13.4×** · 1.89 ms ±2% | **12.8×** · 1.82 ms ±5% | **26.9×** · 3.81 ms ±1% | **25.6×** · 3.62 ms ±2% |
| Insert 20 users + 100 posts | 199 µs | **14.6×** · 2.91 ms ±5% | **21.1×** · 4.21 ms ±4% | **10.9×** · 2.18 ms ±4% | **11.3×** · 2.26 ms ±2% | **10.8×** · 2.15 ms ±2% | **23.7×** · 4.71 ms ±4% | **28.1×** · 5.59 ms ±3% |
| Update 100 users | 119 µs | **28.8×** · 3.41 ms ±10% | **40.4×** · 4.79 ms ±3% | **15.8×** · 1.87 ms ±4% | **14.9×** · 1.76 ms ±4% | **15.9×** · 1.89 ms ±4% | **35.5×** · 4.22 ms ±2% | **43.4×** · 5.15 ms ±2% |
| Delete 100 posts | 127 µs | **20.2×** · 2.57 ms ±3% | **31.4×** · 4.00 ms ±3% | **16.5×** · 2.10 ms ±6% | **10.8×** · 1.38 ms ±8% | **10.4×** · 1.33 ms ±10% | **28.0×** · 3.57 ms ±2% | **22.6×** · 2.87 ms ±3% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Yii3 AR | Yii2 AR | CakePHP | Eloquent |
|---|---|---|---|---|---|---|---|
| 9.5 MiB | 25.3 MiB | 28.5 MiB | 18.8 MiB | 14.7 MiB | 15.4 MiB | 18.2 MiB | 21.3 MiB |

### PostgreSQL

PHP 8.5.14, PostgreSQL 18.7 (Debian 18.7-1.pgdg13+5), Linux 7.0.0-1020-azure, 2026-12-19. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.20.0 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.56 | CakePHP 5.4.5 | Eloquent 13.48.0 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 141 µs | **1.9×** · 272 µs ±1% | **2.1×** · 293 µs ±3% | **2.4×** · 340 µs ±3% | **3.9×** · 547 µs ±1% | **4.0×** · 557 µs ±1% | **4.9×** · 687 µs ±1% | **4.4×** · 620 µs ±2% |
| List of 10 rows | 182 µs | **2.1×** · 391 µs ±14% | **2.4×** · 434 µs ±2% | **2.5×** · 457 µs ±4% | **3.3×** · 606 µs ±2% | **3.4×** · 623 µs ±2% | **4.0×** · 733 µs ±2% | **3.9×** · 714 µs ±3% |
| List of 100 rows | 292 µs | **3.4×** · 986 µs ±5% | **4.0×** · 1.17 ms ±7% | **3.9×** · 1.14 ms ±8% | **3.2×** · 945 µs ±4% | **3.3×** · 956 µs ±4% | **4.4×** · 1.29 ms ±3% | **5.4×** · 1.58 ms ±5% |
| List of 1000 rows | 1.33 ms | **4.6×** · 6.15 ms ±2% | **5.4×** · 7.18 ms ±4% | **5.1×** · 6.76 ms ±11% | **2.4×** · 3.22 ms ±2% | **2.7×** · 3.58 ms ±7% | **3.0×** · 3.95 ms ±5% | **5.0×** · 6.64 ms ±1% |
| 100 rows fetched again | 265 µs | **2.7×** · 712 µs ±3% | **2.8×** · 743 µs ±3% | **3.0×** · 808 µs ±13% | **3.6×** · 952 µs ±5% | **3.5×** · 938 µs ±2% | **4.8×** · 1.28 ms ±3% | **6.0×** · 1.61 ms ±2% |
| 100 rows as arrays | 232 µs | **2.3×** · 531 µs ±3% | **2.5×** · 583 µs ±2% | **2.8×** · 651 µs ±5% | **3.7×** · 863 µs ±4% | **3.3×** · 759 µs ±4% | **5.2×** · 1.21 ms ±3% | **3.8×** · 880 µs ±3% |
| Eager belongs-to, 100 posts | 616 µs | **3.8×** · 2.36 ms ±2% | **4.2×** · 2.60 ms ±5% | **3.0×** · 1.83 ms ±8% | **3.3×** · 2.03 ms ±2% | **3.4×** · 2.12 ms ±3% | **4.6×** · 2.81 ms ±3% | **5.7×** · 3.52 ms ±2% |
| Eager has-many, 20 users | 785 µs | **3.5×** · 2.77 ms ±4% | **4.0×** · 3.12 ms ±1% | **4.5×** · 3.55 ms ±1% | **3.0×** · 2.34 ms ±4% | **3.1×** · 2.46 ms ±2% | **4.9×** · 3.82 ms ±4% | **5.1×** · 4.02 ms ±4% |
| Eager many-to-many, 100 articles | 771 µs | **6.4×** · 4.93 ms ±2% | **6.9×** · 5.31 ms ±2% | **4.2×** · 3.23 ms ±2% | **4.5×** · 3.45 ms ±4% | **4.4×** · 3.41 ms ±3% | **7.3×** · 5.62 ms ±2% | **12.2×** · 9.37 ms ±2% |
| Lazy belongs-to, 100 posts | 1.76 ms | **2.2×** · 3.81 ms ±2% | **2.3×** · 4.08 ms ±2% | **2.6×** · 4.65 ms ±2% | **28.7×** · 50.69 ms ±0% | **29.8×** · 52.66 ms ±0% | **46.8×** · 82.50 ms ±0% | **33.7×** · 59.42 ms ±0% |
| All 10 000 posts | 20.17 ms | **3.5×** · 69.99 ms ±4% | **4.0×** · 79.75 ms ±3% | **3.6×** · 71.87 ms ±4% | **2.0×** · 39.91 ms ±5% | **2.0×** · 40.19 ms ±4% | **1.7×** · 34.73 ms ±5% | **3.7×** · 73.97 ms ±5% |
| Insert 100 users | 14.69 ms | **1.6×** · 22.80 ms ±2% | **3.7×** · 54.02 ms ±0% | **2.5×** · 37.01 ms ±2% | **3.3×** · 48.00 ms ±1% | **3.4×** · 50.57 ms ±1% | **3.8×** · 56.35 ms ±1% | **3.8×** · 56.07 ms ±1% |
| Insert 20 users + 100 posts | 19.90 ms | **1.5×** · 29.75 ms ±2% | **1.9×** · 37.19 ms ±2% | **2.4×** · 46.88 ms ±2% | **3.0×** · 60.17 ms ±1% | **3.1×** · 62.61 ms ±1% | **3.6×** · 70.88 ms ±1% | **3.6×** · 70.81 ms ±1% |
| Update 100 users | 15.06 ms | **1.8×** · 26.37 ms ±1% | **3.8×** · 57.03 ms ±1% | **1.7×** · 25.21 ms ±2% | **3.3×** · 50.03 ms ±1% | **3.5×** · 52.03 ms ±1% | **3.9×** · 58.27 ms ±1% | **3.9×** · 58.93 ms ±1% |
| Delete 100 posts | 13.59 ms | **1.6×** · 22.01 ms ±2% | **3.9×** · 52.91 ms ±2% | **1.7×** · 23.56 ms ±1% | **3.3×** · 45.51 ms ±1% | **3.5×** · 47.37 ms ±1% | **3.9×** · 53.07 ms ±1% | **3.8×** · 51.33 ms ±1% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Yii3 AR | Yii2 AR | CakePHP | Eloquent |
|---|---|---|---|---|---|---|---|
| 9.5 MiB | 22.6 MiB | 25.8 MiB | 18.8 MiB | 14.1 MiB | 14.8 MiB | 18.2 MiB | 21.3 MiB |

### MySQL

PHP 8.5.14, MySQL 8.4.13, Linux 7.0.0-1018-aws, 2026-12-19. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.20.0 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.56 | CakePHP 5.4.5 | Eloquent 13.48.0 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 48.7 µs | **2.7×** · 133 µs ±8% | **3.4×** · 165 µs ±7% | **2.9×** · 140 µs ±10% | **2.3×** · 111 µs ±14% | **2.6×** · 125 µs ±10% | **4.7×** · 229 µs ±5% | **4.8×** · 234 µs ±3% |
| List of 10 rows | 64.8 µs | **3.4×** · 223 µs ±5% | **4.0×** · 259 µs ±6% | **3.6×** · 232 µs ±8% | **2.5×** · 163 µs ±10% | **2.6×** · 169 µs ±9% | **4.2×** · 274 µs ±7% | **4.8×** · 308 µs ±6% |
| List of 100 rows | 137 µs | **4.6×** · 626 µs ±6% | **5.4×** · 745 µs ±5% | **5.1×** · 703 µs ±3% | **2.9×** · 402 µs ±6% | **3.0×** · 407 µs ±8% | **5.1×** · 699 µs ±6% | **6.6×** · 900 µs ±5% |
| List of 1000 rows | 559 µs | **6.7×** · 3.73 ms ±3% | **8.1×** · 4.54 ms ±3% | **7.6×** · 4.26 ms ±3% | **2.8×** · 1.59 ms ±6% | **3.2×** · 1.77 ms ±4% | **4.0×** · 2.24 ms ±6% | **6.8×** · 3.80 ms ±5% |
| 100 rows fetched again | 99.0 µs | **4.6×** · 459 µs ±7% | **4.8×** · 475 µs ±6% | **5.0×** · 494 µs ±7% | **4.2×** · 416 µs ±7% | **4.0×** · 395 µs ±7% | **6.3×** · 621 µs ±7% | **8.9×** · 878 µs ±4% |
| 100 rows as arrays | 126 µs | **2.7×** · 342 µs ±9% | **3.2×** · 408 µs ±9% | **3.0×** · 378 µs ±6% | **2.9×** · 371 µs ±9% | **2.7×** · 338 µs ±9% | **4.9×** · 620 µs ±7% | **3.4×** · 429 µs ±9% |
| Eager belongs-to, 100 posts | 213 µs | **7.1×** · 1.52 ms ±3% | **7.5×** · 1.60 ms ±3% | **4.6×** · 977 µs ±3% | **4.4×** · 938 µs ±8% | **4.9×** · 1.05 ms ±7% | **8.0×** · 1.72 ms ±3% | **9.7×** · 2.08 ms ±5% |
| Eager has-many, 20 users | 499 µs | **4.0×** · 1.98 ms ±6% | **4.6×** · 2.28 ms ±3% | **3.5×** · 1.72 ms ±3% | **2.6×** · 1.31 ms ±5% | **2.9×** · 1.44 ms ±6% | **4.7×** · 2.33 ms ±4% | **5.2×** · 2.57 ms ±4% |
| Eager many-to-many, 100 articles | 465 µs | **8.1×** · 3.75 ms ±3% | **8.6×** · 3.98 ms ±3% | **4.4×** · 2.04 ms ±4% | **4.6×** · 2.13 ms ±6% | **3.9×** · 1.82 ms ±6% | **7.8×** · 3.64 ms ±3% | **13.1×** · 6.12 ms ±1% |
| Lazy belongs-to, 100 posts | 769 µs | **2.7×** · 2.04 ms ±7% | **2.8×** · 2.17 ms ±10% | **2.9×** · 2.24 ms ±5% | **11.2×** · 8.59 ms ±4% | **12.0×** · 9.20 ms ±4% | **35.3×** · 27.14 ms ±4% | **25.2×** · 19.37 ms ±2% |
| All 10 000 posts | 9.10 ms | **4.2×** · 38.21 ms ±4% | **5.0×** · 45.39 ms ±1% | **4.7×** · 42.70 ms ±3% | **2.0×** · 18.02 ms ±1% | **1.9×** · 17.67 ms ±1% | **1.9×** · 16.95 ms ±2% | **3.9×** · 35.84 ms ±1% |
| Insert 100 users | 6.08 ms | **1.6×** · 9.80 ms ±3% | **4.4×** · 27.05 ms ±2% | **1.5×** · 9.01 ms ±4% | **1.5×** · 9.01 ms ±4% | **1.6×** · 9.48 ms ±2% | **2.1×** · 13.03 ms ±4% | **3.3×** · 20.31 ms ±3% |
| Insert 20 users + 100 posts | 8.31 ms | **1.6×** · 13.34 ms ±2% | **2.3×** · 19.50 ms ±2% | **1.3×** · 11.17 ms ±4% | **1.3×** · 10.91 ms ±3% | **1.5×** · 12.32 ms ±2% | **2.2×** · 18.57 ms ±2% | **3.4×** · 28.07 ms ±2% |
| Update 100 users | 7.33 ms | **2.0×** · 14.69 ms ±3% | **4.7×** · 34.24 ms ±2% | **1.4×** · 10.05 ms ±4% | **1.5×** · 11.18 ms ±2% | **1.6×** · 11.58 ms ±2% | **2.3×** · 16.89 ms ±2% | **3.3×** · 24.35 ms ±3% |
| Delete 100 posts | 6.76 ms | **1.6×** · 11.09 ms ±2% | **4.2×** · 28.68 ms ±2% | **1.4×** · 9.48 ms ±2% | **1.3×** · 9.02 ms ±3% | **1.4×** · 9.17 ms ±3% | **1.9×** · 12.97 ms ±3% | **2.9×** · 19.46 ms ±2% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Yii3 AR | Yii2 AR | CakePHP | Eloquent |
|---|---|---|---|---|---|---|---|
| 12.4 MiB | 22.5 MiB | 25.8 MiB | 22.0 MiB | 14.9 MiB | 14.9 MiB | 21.0 MiB | 21.4 MiB |

<!-- results:end -->

## How it works

- **Same data.** 1000 users with 10 posts each, and 1000 articles with 3 of 50 tags each, apart from users and posts so their relations cost the other scenarios nothing. No column holds a date: most ORMs turn one into an object and Yii 2 keeps it a string, so a date would measure that choice instead of the ORM. SQLite lives in memory and every benchmark process fills its own copy; PostgreSQL and MySQL are filled once per run by `bin/seed`.
- **Same work.** Every contender implements the operations of [`OrmBench`](src/OrmBench.php), and `bin/verify` checks before each run that it loads and writes exactly the rows the PDO baseline does.
- **One process per contender.** Each ORM lives in `contenders/<name>` with its own `composer.json`, so their dependencies never meet. [PHPBench](https://github.com/phpbench/phpbench) runs every iteration in a fresh process.
- **Relative to PDO.** Each ORM runs together with the PDO baseline, all of one database on the same runner, and the tables show ORM time divided by the median PDO time of those runs. The ratio can be compared across databases and runners, where absolute times can't; the absolute time and its relative standard deviation are shown next to it.
- **A reference on every runner.** The PostgreSQL and MySQL runners also measure PDO on SQLite in memory, three times spread over the job, and `results.json` carries the median as `reference`: what the queries cost in PHP without a database server, on the same machine as the contenders. The Testo site measures the overhead of an ORM against it, so neither the latency of the database nor the speed of the runner moves the score.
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
```

`bin/run` passes everything after `--` to PHPBench. The connection is set by `DB` (`sqlite`, `pgsql`, `mysql`) and `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`.

## Adding a contender

1. Create `contenders/<name>` with a `composer.json` that autoloads `DbInterop\Benchmarks\<Name>\` from `src/`.
2. Put the entities into `src/` and a `bench/<Name>Bench.php` extending [`OrmBench`](src/OrmBench.php).
3. Register it in [`Contenders`](src/Contenders.php) and make `php bin/verify <name>` pass.
4. Pin the exact versions of the ORM and its DBAL in that `composer.json`, and add both to `matchPackageNames` in [`renovate.json`](.github/renovate.json), so Renovate bumps them.
