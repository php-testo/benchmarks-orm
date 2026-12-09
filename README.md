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

PHP 8.5.13, SQLite 3.45.1, Linux 7.0.0-1020-azure, 2026-12-09. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.19.1 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Eloquent 13.45.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.55 | CakePHP 5.4.5 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 2.3 µs | **23.3×** · 52.5 µs ±4% | **27.9×** · 63.0 µs ±10% | **34.9×** · 78.7 µs ±6% | **41.8×** · 94.3 µs ±6% | **24.1×** · 54.4 µs ±2% | **25.3×** · 57.1 µs ±8% | **50.7×** · 114 µs ±1% |
| List of 10 rows | 12.1 µs | **9.6×** · 116 µs ±1% | **11.3×** · 137 µs ±7% | **12.8×** · 155 µs ±5% | **14.3×** · 172 µs ±3% | **8.7×** · 105 µs ±5% | **8.6×** · 104 µs ±8% | **14.7×** · 177 µs ±3% |
| List of 100 rows | 95.2 µs | **6.1×** · 582 µs ±3% | **7.0×** · 664 µs ±8% | **7.5×** · 710 µs ±4% | **8.0×** · 762 µs ±2% | **4.8×** · 457 µs ±4% | **3.4×** · 322 µs ±6% | **6.3×** · 601 µs ±7% |
| List of 1000 rows | 910 µs | **4.6×** · 4.20 ms ±8% | **5.4×** · 4.92 ms ±4% | **5.7×** · 5.16 ms ±5% | **4.3×** · 3.91 ms ±2% | **2.7×** · 2.46 ms ±3% | **1.7×** · 1.59 ms ±5% | **3.4×** · 3.10 ms ±4% |
| 100 rows fetched again | 95.5 µs | **3.8×** · 361 µs ±3% | **3.6×** · 339 µs ±7% | **4.9×** · 469 µs ±5% | **7.8×** · 747 µs ±3% | **4.7×** · 451 µs ±2% | **3.6×** · 348 µs ±16% | **7.0×** · 666 µs ±6% |
| 100 rows as arrays | 32.8 µs | **9.2×** · 303 µs ±11% | **9.5×** · 311 µs ±3% | **10.6×** · 349 µs ±4% | **9.3×** · 305 µs ±12% | **11.3×** · 369 µs ±3% | **7.7×** · 252 µs ±8% | **19.6×** · 643 µs ±3% |
| Eager belongs-to, 100 posts | 143 µs | **10.2×** · 1.46 ms ±2% | **11.2×** · 1.61 ms ±6% | **7.3×** · 1.04 ms ±7% | **14.5×** · 2.08 ms ±6% | **6.3×** · 898 µs ±7% | **5.6×** · 797 µs ±8% | **11.6×** · 1.67 ms ±6% |
| Eager has-many, 20 users | 286 µs | **6.4×** · 1.83 ms ±6% | **6.7×** · 1.93 ms ±4% | **6.1×** · 1.74 ms ±2% | **8.2×** · 2.36 ms ±3% | **4.0×** · 1.16 ms ±4% | **3.5×** · 990 µs ±5% | **7.5×** · 2.14 ms ±2% |
| Eager many-to-many, 100 articles | 136 µs | **21.5×** · 2.92 ms ±6% | **23.1×** · 3.14 ms ±2% | **12.4×** · 1.68 ms ±5% | **40.3×** · 5.47 ms ±3% | **11.2×** · 1.53 ms ±7% | **9.5×** · 1.29 ms ±4% | **21.3×** · 2.90 ms ±3% |
| Lazy belongs-to, 100 posts | 138 µs | **8.2×** · 1.13 ms ±8% | **9.3×** · 1.28 ms ±3% | **11.1×** · 1.53 ms ±5% | **33.2×** · 4.59 ms ±5% | **14.9×** · 2.06 ms ±6% | **15.2×** · 2.11 ms ±8% | **97.6×** · 13.48 ms ±5% |
| All 10 000 posts | 10.48 ms | **4.7×** · 49.11 ms ±1% | **5.6×** · 58.45 ms ±4% | **5.5×** · 57.70 ms ±1% | **3.6×** · 38.23 ms ±9% | **2.7×** · 28.46 ms ±5% | **1.5×** · 15.75 ms ±1% | **2.5×** · 25.83 ms ±4% |
| Insert 100 users | 220 µs | **11.2×** · 2.45 ms ±7% | **17.9×** · 3.93 ms ±9% | **9.5×** · 2.10 ms ±5% | **23.3×** · 5.10 ms ±5% | **9.9×** · 2.17 ms ±5% | **8.5×** · 1.86 ms ±3% | **18.8×** · 4.12 ms ±5% |
| Insert 20 users + 100 posts | 315 µs | **9.7×** · 3.07 ms ±7% | **13.9×** · 4.37 ms ±4% | **7.7×** · 2.44 ms ±2% | **24.2×** · 7.61 ms ±7% | **8.2×** · 2.58 ms ±8% | **7.1×** · 2.25 ms ±10% | **16.4×** · 5.17 ms ±8% |
| Update 100 users | 176 µs | **19.8×** · 3.48 ms ±4% | **27.4×** · 4.81 ms ±7% | **11.8×** · 2.08 ms ±2% | **33.4×** · 5.86 ms ±3% | **11.1×** · 1.95 ms ±4% | **10.4×** · 1.83 ms ±4% | **24.6×** · 4.32 ms ±3% |
| Delete 100 posts | 183 µs | **14.4×** · 2.63 ms ±5% | **23.0×** · 4.20 ms ±7% | **12.3×** · 2.25 ms ±9% | **16.6×** · 3.04 ms ±8% | **7.5×** · 1.36 ms ±6% | **7.4×** · 1.35 ms ±8% | **19.4×** · 3.54 ms ±11% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Eloquent | Yii3 AR | Yii2 AR | CakePHP |
|---|---|---|---|---|---|---|---|
| 13.6 MiB | 36.8 MiB | 40.3 MiB | 22.2 MiB | 21.9 MiB | 18.7 MiB | 16.0 MiB | 21.4 MiB |

### PostgreSQL

PHP 8.5.13, PostgreSQL 18.7 (Debian 18.7-1.pgdg13+5), Linux 7.0.0-1020-azure, 2026-12-09. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.19.1 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Eloquent 13.45.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.55 | CakePHP 5.4.5 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 150 µs | **1.9×** · 278 µs ±4% | **2.0×** · 293 µs ±3% | **2.3×** · 350 µs ±2% | **4.3×** · 648 µs ±2% | **3.8×** · 566 µs ±1% | **3.7×** · 560 µs ±2% | **4.8×** · 720 µs ±2% |
| List of 10 rows | 205 µs | **2.0×** · 415 µs ±4% | **2.2×** · 454 µs ±3% | **2.4×** · 498 µs ±2% | **3.6×** · 745 µs ±1% | **3.1×** · 628 µs ±2% | **3.1×** · 631 µs ±2% | **3.8×** · 781 µs ±3% |
| List of 100 rows | 377 µs | **3.0×** · 1.13 ms ±5% | **3.5×** · 1.32 ms ±2% | **3.6×** · 1.37 ms ±2% | **4.5×** · 1.69 ms ±5% | **3.0×** · 1.14 ms ±4% | **2.8×** · 1.05 ms ±6% | **3.9×** · 1.47 ms ±3% |
| List of 1000 rows | 2.50 ms | **3.1×** · 7.67 ms ±2% | **3.4×** · 8.53 ms ±2% | **3.7×** · 9.33 ms ±3% | **3.0×** · 7.58 ms ±2% | **2.0×** · 5.04 ms ±5% | **1.6×** · 3.91 ms ±7% | **2.6×** · 6.45 ms ±5% |
| 100 rows fetched again | 377 µs | **2.1×** · 774 µs ±6% | **2.1×** · 776 µs ±5% | **2.6×** · 995 µs ±2% | **4.5×** · 1.71 ms ±6% | **3.0×** · 1.14 ms ±3% | **2.8×** · 1.05 ms ±2% | **3.9×** · 1.45 ms ±2% |
| 100 rows as arrays | 252 µs | **2.6×** · 662 µs ±2% | **2.9×** · 720 µs ±3% | **3.2×** · 805 µs ±5% | **3.6×** · 894 µs ±3% | **4.2×** · 1.06 ms ±5% | **3.3×** · 840 µs ±3% | **5.4×** · 1.35 ms ±2% |
| Eager belongs-to, 100 posts | 789 µs | **3.4×** · 2.71 ms ±3% | **3.7×** · 2.94 ms ±3% | **2.7×** · 2.14 ms ±3% | **4.9×** · 3.84 ms ±5% | **2.9×** · 2.26 ms ±4% | **2.9×** · 2.25 ms ±4% | **4.3×** · 3.42 ms ±3% |
| Eager has-many, 20 users | 1.11 ms | **3.0×** · 3.30 ms ±5% | **3.0×** · 3.34 ms ±2% | **3.0×** · 3.28 ms ±4% | **4.0×** · 4.44 ms ±2% | **2.6×** · 2.83 ms ±3% | **2.4×** · 2.67 ms ±3% | **3.9×** · 4.33 ms ±4% |
| Eager many-to-many, 100 articles | 789 µs | **6.4×** · 5.06 ms ±3% | **6.7×** · 5.30 ms ±3% | **4.2×** · 3.35 ms ±2% | **13.0×** · 10.24 ms ±2% | **4.5×** · 3.51 ms ±3% | **4.3×** · 3.42 ms ±3% | **7.3×** · 5.74 ms ±1% |
| Lazy belongs-to, 100 posts | 1.98 ms | **2.0×** · 4.04 ms ±3% | **2.1×** · 4.25 ms ±3% | **2.5×** · 5.01 ms ±3% | **31.4×** · 62.24 ms ±1% | **26.6×** · 52.66 ms ±1% | **27.0×** · 53.45 ms ±1% | **43.8×** · 86.67 ms ±1% |
| All 10 000 posts | 30.45 ms | **3.1×** · 94.18 ms ±5% | **3.3×** · 101.60 ms ±6% | **3.3×** · 100.20 ms ±5% | **2.8×** · 84.57 ms ±2% | **1.8×** · 54.88 ms ±7% | **1.5×** · 46.55 ms ±4% | **2.0×** · 59.96 ms ±3% |
| Insert 100 users | 16.18 ms | **1.5×** · 24.22 ms ±1% | **3.5×** · 56.86 ms ±2% | **2.4×** · 38.97 ms ±1% | **3.8×** · 61.79 ms ±1% | **3.1×** · 50.60 ms ±2% | **3.2×** · 51.40 ms ±1% | **3.6×** · 58.27 ms ±1% |
| Insert 20 users + 100 posts | 21.26 ms | **1.5×** · 31.83 ms ±2% | **1.8×** · 38.17 ms ±2% | **2.4×** · 50.83 ms ±2% | **3.7×** · 78.58 ms ±1% | **3.0×** · 63.77 ms ±1% | **3.0×** · 64.24 ms ±1% | **3.4×** · 72.05 ms ±1% |
| Update 100 users | 15.59 ms | **1.7×** · 26.81 ms ±2% | **3.8×** · 58.55 ms ±1% | **1.7×** · 26.59 ms ±2% | **4.0×** · 62.16 ms ±1% | **3.3×** · 51.70 ms ±1% | **3.4×** · 52.96 ms ±1% | **3.8×** · 58.58 ms ±1% |
| Delete 100 posts | 13.92 ms | **1.6×** · 22.61 ms ±2% | **3.8×** · 53.30 ms ±1% | **1.8×** · 24.61 ms ±2% | **3.8×** · 53.13 ms ±1% | **3.4×** · 47.33 ms ±2% | **3.4×** · 47.57 ms ±1% | **3.8×** · 53.36 ms ±1% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Eloquent | Yii3 AR | Yii2 AR | CakePHP |
|---|---|---|---|---|---|---|---|
| 13.6 MiB | 33.8 MiB | 37.3 MiB | 22.2 MiB | 21.9 MiB | 18.1 MiB | 15.4 MiB | 21.4 MiB |

### MySQL

PHP 8.5.13, MySQL 8.4.13, Linux 7.0.0-1018-aws, 2026-12-09. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.19.1 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Eloquent 13.45.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.55 | CakePHP 5.4.5 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 58.0 µs | **2.3×** · 134 µs ±8% | **3.2×** · 183 µs ±10% | **2.9×** · 169 µs ±7% | **4.3×** · 248 µs ±5% | **2.4×** · 142 µs ±6% | **2.5×** · 147 µs ±8% | **4.5×** · 258 µs ±6% |
| List of 10 rows | 69.8 µs | **3.2×** · 225 µs ±7% | **4.0×** · 281 µs ±8% | **4.1×** · 290 µs ±7% | **4.9×** · 343 µs ±4% | **3.1×** · 214 µs ±4% | **2.8×** · 199 µs ±7% | **4.5×** · 317 µs ±6% |
| List of 100 rows | 226 µs | **3.3×** · 735 µs ±4% | **3.9×** · 890 µs ±4% | **3.8×** · 856 µs ±6% | **4.4×** · 999 µs ±4% | **2.3×** · 526 µs ±7% | **2.0×** · 443 µs ±5% | **3.5×** · 781 µs ±6% |
| List of 1000 rows | 1.52 ms | **3.1×** · 4.70 ms ±3% | **3.7×** · 5.59 ms ±3% | **3.7×** · 5.58 ms ±1% | **2.9×** · 4.43 ms ±2% | **1.8×** · 2.66 ms ±2% | **1.3×** · 2.04 ms ±5% | **2.3×** · 3.43 ms ±4% |
| 100 rows fetched again | 211 µs | **2.3×** · 491 µs ±10% | **2.4×** · 500 µs ±8% | **2.8×** · 589 µs ±6% | **4.7×** · 999 µs ±3% | **2.5×** · 520 µs ±6% | **2.1×** · 440 µs ±6% | **3.6×** · 753 µs ±4% |
| 100 rows as arrays | 137 µs | **3.1×** · 427 µs ±7% | **3.3×** · 448 µs ±10% | **3.5×** · 484 µs ±7% | **3.9×** · 530 µs ±7% | **3.6×** · 493 µs ±8% | **2.3×** · 314 µs ±7% | **5.3×** · 733 µs ±7% |
| Eager belongs-to, 100 posts | 360 µs | **4.9×** · 1.75 ms ±5% | **5.2×** · 1.88 ms ±3% | **3.4×** · 1.22 ms ±3% | **6.5×** · 2.34 ms ±5% | **3.0×** · 1.09 ms ±5% | **2.7×** · 963 µs ±8% | **5.3×** · 1.90 ms ±2% |
| Eager has-many, 20 users | 720 µs | **3.3×** · 2.38 ms ±3% | **3.5×** · 2.51 ms ±3% | **2.9×** · 2.08 ms ±4% | **4.0×** · 2.87 ms ±4% | **2.2×** · 1.59 ms ±5% | **1.9×** · 1.37 ms ±6% | **3.8×** · 2.71 ms ±5% |
| Eager many-to-many, 100 articles | 484 µs | **8.0×** · 3.85 ms ±3% | **8.6×** · 4.18 ms ±3% | **4.4×** · 2.14 ms ±3% | **13.8×** · 6.66 ms ±1% | **4.3×** · 2.09 ms ±5% | **4.2×** · 2.04 ms ±5% | **7.5×** · 3.64 ms ±3% |
| Lazy belongs-to, 100 posts | 910 µs | **2.4×** · 2.19 ms ±8% | **2.6×** · 2.34 ms ±8% | **2.6×** · 2.41 ms ±6% | **22.1×** · 20.10 ms ±4% | **9.9×** · 9.02 ms ±2% | **10.9×** · 9.88 ms ±4% | **33.7×** · 30.67 ms ±5% |
| All 10 000 posts | 14.44 ms | **3.5×** · 50.69 ms ±4% | **4.1×** · 58.96 ms ±1% | **3.9×** · 56.17 ms ±1% | **2.9×** · 41.44 ms ±2% | **2.0×** · 29.15 ms ±2% | **1.4×** · 20.60 ms ±3% | **1.9×** · 27.48 ms ±2% |
| Insert 100 users | 6.88 ms | **1.6×** · 10.71 ms ±2% | **4.3×** · 29.90 ms ±2% | **1.4×** · 9.38 ms ±4% | **3.8×** · 25.94 ms ±2% | **1.4×** · 9.59 ms ±3% | **1.5×** · 10.04 ms ±3% | **2.1×** · 14.62 ms ±3% |
| Insert 20 users + 100 posts | 8.91 ms | **1.7×** · 14.81 ms ±2% | **2.4×** · 21.40 ms ±2% | **1.4×** · 12.82 ms ±2% | **3.8×** · 33.82 ms ±1% | **1.5×** · 12.95 ms ±2% | **1.5×** · 13.09 ms ±3% | **2.3×** · 20.15 ms ±3% |
| Update 100 users | 7.73 ms | **2.0×** · 15.35 ms ±2% | **4.6×** · 35.31 ms ±2% | **1.4×** · 10.64 ms ±3% | **3.4×** · 26.40 ms ±2% | **1.5×** · 11.61 ms ±3% | **1.5×** · 11.83 ms ±2% | **2.3×** · 17.42 ms ±2% |
| Delete 100 posts | 7.27 ms | **1.6×** · 11.84 ms ±2% | **4.1×** · 29.70 ms ±3% | **1.4×** · 9.98 ms ±4% | **2.8×** · 20.22 ms ±2% | **1.3×** · 9.18 ms ±3% | **1.3×** · 9.54 ms ±2% | **1.8×** · 13.39 ms ±3% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Eloquent | Yii3 AR | Yii2 AR | CakePHP |
|---|---|---|---|---|---|---|---|
| 16.7 MiB | 33.8 MiB | 37.3 MiB | 25.3 MiB | 21.9 MiB | 18.9 MiB | 15.4 MiB | 24.5 MiB |

<!-- results:end -->

## How it works

- **Same data.** 1000 users with 10 posts each, and 1000 articles with 3 of 50 tags each, apart from users and posts so their relations cost the other scenarios nothing. No column holds a date: most ORMs turn one into an object and Yii 2 keeps it a string, so a date would measure that choice instead of the ORM. SQLite lives in memory and every benchmark process fills its own copy; PostgreSQL and MySQL are filled once per run by `bin/seed`.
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
