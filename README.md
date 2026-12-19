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

PHP 8.5.14, SQLite 3.45.1, Linux 7.0.0-1020-azure, 2026-12-19. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.20.0 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.56 | CakePHP 5.4.5 | Eloquent 13.48.0 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 1.8 µs | **35.5×** · 63.1 µs ±2% | **42.6×** · 75.6 µs ±3% | **43.7×** · 77.6 µs ±3% | **34.8×** · 61.8 µs ±5% | **38.0×** · 67.5 µs ±11% | **72.7×** · 129 µs ±2% | **55.3×** · 98.2 µs ±4% |
| List of 10 rows | 7.0 µs | **18.4×** · 129 µs ±2% | **22.1×** · 155 µs ±3% | **23.6×** · 165 µs ±1% | **16.2×** · 113 µs ±4% | **17.7×** · 124 µs ±1% | **27.6×** · 193 µs ±2% | **26.4×** · 185 µs ±2% |
| List of 100 rows | 47.0 µs | **12.5×** · 589 µs ±8% | **14.9×** · 702 µs ±4% | **14.3×** · 673 µs ±7% | **8.8×** · 415 µs ±4% | **8.4×** · 396 µs ±5% | **12.3×** · 580 µs ±5% | **17.2×** · 806 µs ±3% |
| List of 1000 rows | 432 µs | **8.9×** · 3.86 ms ±4% | **10.9×** · 4.70 ms ±9% | **10.2×** · 4.40 ms ±8% | **4.1×** · 1.79 ms ±8% | **3.9×** · 1.69 ms ±4% | **6.0×** · 2.57 ms ±6% | **9.4×** · 4.06 ms ±2% |
| 100 rows fetched again | 46.9 µs | **8.5×** · 397 µs ±9% | **8.4×** · 394 µs ±10% | **9.3×** · 434 µs ±2% | **8.9×** · 416 µs ±5% | **7.6×** · 355 µs ±5% | **12.3×** · 577 µs ±5% | **16.9×** · 794 µs ±3% |
| 100 rows as arrays | 32.4 µs | **8.1×** · 263 µs ±14% | **9.3×** · 302 µs ±3% | **9.9×** · 322 µs ±5% | **11.4×** · 368 µs ±4% | **9.0×** · 292 µs ±9% | **16.9×** · 546 µs ±5% | **10.1×** · 327 µs ±5% |
| Eager belongs-to, 100 posts | 86.8 µs | **17.1×** · 1.48 ms ±2% | **18.6×** · 1.62 ms ±2% | **10.8×** · 935 µs ±3% | **10.2×** · 884 µs ±4% | **10.6×** · 918 µs ±3% | **19.2×** · 1.67 ms ±4% | **21.8×** · 1.89 ms ±2% |
| Eager has-many, 20 users | 153 µs | **11.5×** · 1.76 ms ±2% | **12.9×** · 1.97 ms ±4% | **10.4×** · 1.59 ms ±4% | **7.0×** · 1.07 ms ±5% | **7.5×** · 1.16 ms ±4% | **14.2×** · 2.18 ms ±3% | **14.6×** · 2.24 ms ±1% |
| Eager many-to-many, 100 articles | 160 µs | **20.3×** · 3.24 ms ±1% | **22.4×** · 3.57 ms ±2% | **11.8×** · 1.89 ms ±7% | **10.2×** · 1.63 ms ±9% | **9.5×** · 1.51 ms ±3% | **21.2×** · 3.39 ms ±3% | **36.6×** · 5.84 ms ±1% |
| Lazy belongs-to, 100 posts | 86.6 µs | **14.9×** · 1.29 ms ±2% | **16.1×** · 1.40 ms ±3% | **18.6×** · 1.61 ms ±3% | **23.4×** · 2.03 ms ±4% | **26.7×** · 2.32 ms ±4% | **151.2×** · 13.10 ms ±4% | **54.9×** · 4.76 ms ±3% |
| All 10 000 posts | 5.26 ms | **7.2×** · 37.94 ms ±1% | **8.8×** · 46.39 ms ±4% | **8.3×** · 43.57 ms ±2% | **3.3×** · 17.25 ms ±2% | **3.3×** · 17.13 ms ±11% | **3.0×** · 15.64 ms ±3% | **7.2×** · 37.91 ms ±1% |
| Insert 100 users | 159 µs | **17.1×** · 2.72 ms ±4% | **27.7×** · 4.40 ms ±4% | **13.2×** · 2.10 ms ±6% | **13.5×** · 2.15 ms ±5% | **12.2×** · 1.94 ms ±5% | **26.6×** · 4.23 ms ±3% | **25.2×** · 4.02 ms ±4% |
| Insert 20 users + 100 posts | 226 µs | **14.9×** · 3.36 ms ±4% | **21.6×** · 4.88 ms ±2% | **10.7×** · 2.42 ms ±3% | **11.0×** · 2.49 ms ±4% | **10.4×** · 2.36 ms ±5% | **24.2×** · 5.46 ms ±5% | **27.5×** · 6.21 ms ±3% |
| Update 100 users | 139 µs | **28.0×** · 3.89 ms ±5% | **39.9×** · 5.54 ms ±6% | **15.2×** · 2.12 ms ±4% | **14.3×** · 1.98 ms ±3% | **15.9×** · 2.21 ms ±4% | **34.4×** · 4.78 ms ±4% | **41.6×** · 5.77 ms ±3% |
| Delete 100 posts | 146 µs | **20.1×** · 2.93 ms ±5% | **30.6×** · 4.48 ms ±3% | **15.7×** · 2.30 ms ±9% | **9.9×** · 1.45 ms ±5% | **10.3×** · 1.51 ms ±5% | **27.5×** · 4.02 ms ±3% | **21.9×** · 3.21 ms ±3% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Yii3 AR | Yii2 AR | CakePHP | Eloquent |
|---|---|---|---|---|---|---|---|
| 9.5 MiB | 25.3 MiB | 28.5 MiB | 18.8 MiB | 14.7 MiB | 15.4 MiB | 18.2 MiB | 21.3 MiB |

### PostgreSQL

PHP 8.5.14, PostgreSQL 18.7 (Debian 18.7-1.pgdg13+5), Linux 7.0.0-1020-azure, 2026-12-19. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.20.0 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.56 | CakePHP 5.4.5 | Eloquent 13.48.0 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 149 µs | **1.9×** · 275 µs ±2% | **2.0×** · 302 µs ±3% | **2.3×** · 345 µs ±2% | **3.7×** · 557 µs ±1% | **3.8×** · 569 µs ±2% | **4.9×** · 731 µs ±2% | **4.3×** · 646 µs ±2% |
| List of 10 rows | 189 µs | **2.1×** · 403 µs ±3% | **2.3×** · 439 µs ±2% | **2.5×** · 470 µs ±2% | **3.3×** · 616 µs ±3% | **3.3×** · 631 µs ±2% | **4.0×** · 757 µs ±3% | **3.8×** · 723 µs ±3% |
| List of 100 rows | 266 µs | **3.9×** · 1.05 ms ±4% | **4.5×** · 1.20 ms ±2% | **4.5×** · 1.20 ms ±2% | **3.6×** · 957 µs ±14% | **3.7×** · 978 µs ±3% | **4.8×** · 1.28 ms ±6% | **5.9×** · 1.57 ms ±2% |
| List of 1000 rows | 1.37 ms | **5.1×** · 6.95 ms ±4% | **5.7×** · 7.81 ms ±5% | **5.1×** · 6.99 ms ±4% | **2.4×** · 3.25 ms ±3% | **3.1×** · 4.18 ms ±6% | **2.9×** · 3.97 ms ±7% | **5.0×** · 6.79 ms ±2% |
| 100 rows fetched again | 266 µs | **2.9×** · 766 µs ±2% | **2.7×** · 730 µs ±2% | **3.3×** · 889 µs ±4% | **3.6×** · 952 µs ±4% | **3.6×** · 962 µs ±4% | **4.9×** · 1.30 ms ±2% | **6.1×** · 1.63 ms ±3% |
| 100 rows as arrays | 234 µs | **2.4×** · 572 µs ±7% | **2.5×** · 588 µs ±2% | **3.1×** · 716 µs ±5% | **3.9×** · 909 µs ±4% | **3.3×** · 760 µs ±5% | **5.2×** · 1.22 ms ±2% | **3.9×** · 909 µs ±4% |
| Eager belongs-to, 100 posts | 633 µs | **3.9×** · 2.50 ms ±5% | **4.1×** · 2.60 ms ±4% | **2.8×** · 1.77 ms ±4% | **3.2×** · 2.05 ms ±7% | **3.4×** · 2.16 ms ±5% | **4.6×** · 2.90 ms ±3% | **5.7×** · 3.61 ms ±3% |
| Eager has-many, 20 users | 803 µs | **3.6×** · 2.88 ms ±4% | **4.0×** · 3.23 ms ±6% | **3.3×** · 2.69 ms ±2% | **2.9×** · 2.36 ms ±5% | **3.2×** · 2.55 ms ±4% | **4.9×** · 3.90 ms ±3% | **5.1×** · 4.09 ms ±4% |
| Eager many-to-many, 100 articles | 788 µs | **6.4×** · 5.06 ms ±5% | **6.9×** · 5.47 ms ±3% | **4.2×** · 3.35 ms ±4% | **4.4×** · 3.49 ms ±6% | **4.4×** · 3.47 ms ±3% | **7.5×** · 5.91 ms ±2% | **11.9×** · 9.39 ms ±2% |
| Lazy belongs-to, 100 posts | 1.82 ms | **2.2×** · 3.95 ms ±3% | **2.3×** · 4.21 ms ±5% | **2.6×** · 4.79 ms ±2% | **28.8×** · 52.42 ms ±0% | **29.9×** · 54.33 ms ±0% | **46.4×** · 84.31 ms ±0% | **33.4×** · 60.75 ms ±1% |
| All 10 000 posts | 23.29 ms | **3.3×** · 77.68 ms ±2% | **4.2×** · 98.40 ms ±3% | **3.8×** · 88.26 ms ±6% | **1.8×** · 41.55 ms ±2% | **1.8×** · 42.34 ms ±5% | **1.7×** · 40.61 ms ±1% | **3.4×** · 78.62 ms ±5% |
| Insert 100 users | 15.29 ms | **1.5×** · 23.25 ms ±2% | **3.6×** · 54.91 ms ±1% | **2.5×** · 38.66 ms ±2% | **3.3×** · 49.94 ms ±2% | **3.4×** · 51.22 ms ±1% | **3.7×** · 57.25 ms ±1% | **3.7×** · 56.74 ms ±2% |
| Insert 20 users + 100 posts | 20.60 ms | **1.5×** · 31.60 ms ±2% | **1.9×** · 39.66 ms ±3% | **2.4×** · 48.84 ms ±1% | **3.0×** · 61.70 ms ±5% | **3.1×** · 64.15 ms ±1% | **3.5×** · 72.58 ms ±1% | **3.5×** · 72.28 ms ±1% |
| Update 100 users | 15.88 ms | **1.7×** · 27.45 ms ±2% | **3.8×** · 59.89 ms ±1% | **1.7×** · 26.55 ms ±2% | **3.2×** · 51.54 ms ±1% | **3.4×** · 53.33 ms ±1% | **3.7×** · 59.23 ms ±1% | **3.8×** · 59.84 ms ±1% |
| Delete 100 posts | 14.17 ms | **1.6×** · 23.21 ms ±3% | **3.8×** · 54.32 ms ±1% | **1.8×** · 25.08 ms ±2% | **3.3×** · 46.55 ms ±1% | **3.4×** · 48.53 ms ±1% | **3.8×** · 54.29 ms ±1% | **3.7×** · 52.98 ms ±1% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Yii3 AR | Yii2 AR | CakePHP | Eloquent |
|---|---|---|---|---|---|---|---|
| 9.5 MiB | 22.6 MiB | 25.8 MiB | 18.8 MiB | 14.1 MiB | 14.8 MiB | 18.2 MiB | 21.3 MiB |

### MySQL

PHP 8.5.14, MySQL 8.4.13, Linux 7.0.0-1018-aws, 2026-12-19. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.20.0 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.56 | CakePHP 5.4.5 | Eloquent 13.48.0 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 55.0 µs | **2.5×** · 140 µs ±8% | **2.9×** · 160 µs ±9% | **2.9×** · 157 µs ±5% | **2.3×** · 125 µs ±9% | **2.5×** · 136 µs ±8% | **4.4×** · 241 µs ±6% | **4.5×** · 246 µs ±4% |
| List of 10 rows | 63.4 µs | **3.4×** · 213 µs ±7% | **4.0×** · 254 µs ±5% | **3.8×** · 240 µs ±6% | **3.2×** · 201 µs ±8% | **3.3×** · 207 µs ±6% | **4.7×** · 299 µs ±6% | **5.0×** · 315 µs ±6% |
| List of 100 rows | 148 µs | **4.3×** · 630 µs ±6% | **5.1×** · 746 µs ±6% | **4.9×** · 723 µs ±5% | **2.8×** · 408 µs ±7% | **2.9×** · 436 µs ±8% | **4.3×** · 638 µs ±8% | **6.4×** · 945 µs ±5% |
| List of 1000 rows | 570 µs | **6.8×** · 3.87 ms ±2% | **8.3×** · 4.71 ms ±2% | **7.7×** · 4.37 ms ±3% | **2.8×** · 1.61 ms ±3% | **3.0×** · 1.73 ms ±7% | **4.3×** · 2.46 ms ±5% | **6.9×** · 3.93 ms ±9% |
| 100 rows fetched again | 103 µs | **4.5×** · 462 µs ±3% | **5.0×** · 516 µs ±8% | **4.7×** · 486 µs ±6% | **4.3×** · 443 µs ±13% | **4.3×** · 444 µs ±4% | **6.4×** · 657 µs ±7% | **8.9×** · 918 µs ±5% |
| 100 rows as arrays | 129 µs | **2.6×** · 339 µs ±7% | **3.1×** · 400 µs ±8% | **3.0×** · 393 µs ±9% | **3.3×** · 431 µs ±11% | **2.8×** · 354 µs ±5% | **4.5×** · 586 µs ±9% | **3.5×** · 449 µs ±8% |
| Eager belongs-to, 100 posts | 241 µs | **6.7×** · 1.61 ms ±5% | **7.0×** · 1.69 ms ±4% | **4.1×** · 985 µs ±8% | **4.1×** · 985 µs ±11% | **4.2×** · 1.01 ms ±6% | **6.8×** · 1.63 ms ±7% | **8.7×** · 2.10 ms ±4% |
| Eager has-many, 20 users | 554 µs | **3.9×** · 2.16 ms ±4% | **4.2×** · 2.30 ms ±3% | **3.3×** · 1.80 ms ±3% | **2.3×** · 1.26 ms ±2% | **2.4×** · 1.32 ms ±6% | **4.4×** · 2.42 ms ±4% | **4.6×** · 2.53 ms ±4% |
| Eager many-to-many, 100 articles | 481 µs | **7.7×** · 3.72 ms ±4% | **8.4×** · 4.04 ms ±3% | **4.5×** · 2.17 ms ±3% | **4.4×** · 2.11 ms ±5% | **4.1×** · 1.98 ms ±5% | **7.7×** · 3.69 ms ±4% | **13.1×** · 6.31 ms ±2% |
| Lazy belongs-to, 100 posts | 808 µs | **2.8×** · 2.27 ms ±7% | **2.8×** · 2.26 ms ±8% | **2.8×** · 2.26 ms ±6% | **10.8×** · 8.76 ms ±3% | **11.0×** · 8.88 ms ±5% | **36.9×** · 29.82 ms ±4% | **24.4×** · 19.69 ms ±2% |
| All 10 000 posts | 9.16 ms | **4.3×** · 39.75 ms ±1% | **5.3×** · 48.87 ms ±10% | **4.9×** · 44.63 ms ±0% | **2.0×** · 18.20 ms ±18% | **2.0×** · 18.57 ms ±2% | **1.9×** · 17.41 ms ±2% | **4.1×** · 37.31 ms ±3% |
| Insert 100 users | 6.27 ms | **1.6×** · 10.31 ms ±3% | **4.4×** · 27.59 ms ±3% | **1.4×** · 9.05 ms ±4% | **1.4×** · 8.98 ms ±4% | **1.5×** · 9.68 ms ±3% | **2.2×** · 13.53 ms ±2% | **3.4×** · 21.54 ms ±1% |
| Insert 20 users + 100 posts | 8.47 ms | **1.6×** · 13.68 ms ±3% | **2.4×** · 20.02 ms ±2% | **1.4×** · 11.60 ms ±3% | **1.4×** · 11.56 ms ±2% | **1.5×** · 12.38 ms ±4% | **2.2×** · 18.59 ms ±3% | **3.4×** · 29.18 ms ±2% |
| Update 100 users | 7.82 ms | **2.0×** · 15.36 ms ±2% | **4.6×** · 35.66 ms ±2% | **1.3×** · 10.13 ms ±3% | **1.5×** · 11.50 ms ±2% | **1.5×** · 11.92 ms ±3% | **2.2×** · 17.29 ms ±3% | **3.2×** · 24.77 ms ±2% |
| Delete 100 posts | 7.05 ms | **1.7×** · 11.77 ms ±3% | **4.2×** · 29.56 ms ±1% | **1.3×** · 9.32 ms ±4% | **1.3×** · 9.03 ms ±3% | **1.3×** · 9.48 ms ±3% | **1.9×** · 13.14 ms ±4% | **2.8×** · 19.42 ms ±2% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Yii3 AR | Yii2 AR | CakePHP | Eloquent |
|---|---|---|---|---|---|---|---|
| 12.4 MiB | 22.5 MiB | 25.8 MiB | 21.7 MiB | 14.9 MiB | 14.9 MiB | 21.0 MiB | 21.4 MiB |

<!-- results:end -->

## How it works

- **Same data.** 1000 users with 10 posts each, and 1000 articles with 3 of 50 tags each, apart from users and posts so their relations cost the other scenarios nothing. No column holds a date: most ORMs turn one into an object and Yii 2 keeps it a string, so a date would measure that choice instead of the ORM. SQLite lives in memory and every benchmark process fills its own copy; PostgreSQL and MySQL are filled once per run by `bin/seed`.
- **Same work.** Every contender implements the operations of [`OrmBench`](src/OrmBench.php), and `bin/verify` checks before each run that it loads and writes exactly the rows the PDO baseline does.
- **One process per contender.** Each ORM lives in `contenders/<name>` with its own `composer.json`, so their dependencies never meet. [PHPBench](https://github.com/phpbench/phpbench) runs every iteration in a fresh process.
- **Relative to PDO.** Each ORM runs together with the PDO baseline, all of one database on the same runner, and the tables show ORM time divided by the median PDO time of those runs. The ratio can be compared across databases and runners, where absolute times can't; the absolute time and its relative standard deviation are shown next to it.
- **A reference on every runner.** The PostgreSQL and MySQL runners also measure PDO on SQLite in memory, three times spread over the job, and `results.json` carries the median as `reference`: what the queries cost in PHP without a database server, on the same machine as the contenders.
- **A metronome on every runner.** Runners differ in CPU model, and PHP code does not speed up on a faster CPU by as much as PDO and SQLite, which are mostly C. So every runner also times the metronome, three times spread over the job: [a small data mapper](src/Metronome) over PHP arrays that compiles queries, casts rows onto entities, keeps an identity map, loads relations and flushes a unit of work, the same work as PDO in every scenario. `results.json` carries the median as `metronome`, and the Testo site scores the overhead of an ORM against it. ORMs still differ among themselves in how a CPU model suits them, so a score moves by about 5 % between runners with different CPUs.
- **CPU work, counted instead of timed.** `bin/count` runs every scenario once more on SQLite in memory under [Tally](https://github.com/phpstan/tally), which counts CPU instructions and estimates cycles under CodSpeed's CPU simulation, the same on any machine, and `results.json` carries them as `tally`. The counts show how the work of an ORM changes from release to release without the noise of the runner. They are no score: the simulation leaves out branch prediction, so it counts the PHP code of an ORM several times cheaper against the C code of PDO than a real CPU runs it.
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
