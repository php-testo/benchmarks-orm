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
| Find by primary key | 1.6 µs | **35.1×** · 55.6 µs ±1% | **41.6×** · 65.9 µs ±2% | **43.1×** · 68.4 µs ±2% | **34.0×** · 53.9 µs ±1% | **37.6×** · 59.5 µs ±1% | **70.6×** · 112 µs ±3% | **53.7×** · 85.1 µs ±2% |
| List of 10 rows | 6.2 µs | **18.2×** · 112 µs ±2% | **22.0×** · 135 µs ±4% | **23.4×** · 144 µs ±3% | **15.8×** · 97.2 µs ±5% | **17.5×** · 108 µs ±2% | **27.1×** · 167 µs ±3% | **25.9×** · 160 µs ±2% |
| List of 100 rows | 39.4 µs | **12.8×** · 504 µs ±3% | **15.5×** · 611 µs ±3% | **15.2×** · 601 µs ±3% | **8.9×** · 351 µs ±4% | **8.4×** · 329 µs ±6% | **13.0×** · 512 µs ±4% | **17.4×** · 686 µs ±3% |
| List of 1000 rows | 361 µs | **9.7×** · 3.51 ms ±3% | **11.7×** · 4.22 ms ±6% | **11.2×** · 4.05 ms ±3% | **4.3×** · 1.56 ms ±4% | **4.2×** · 1.51 ms ±5% | **6.1×** · 2.19 ms ±5% | **9.8×** · 3.54 ms ±2% |
| 100 rows fetched again | 39.8 µs | **8.6×** · 343 µs ±4% | **8.2×** · 327 µs ±4% | **9.8×** · 391 µs ±4% | **8.8×** · 351 µs ±6% | **8.2×** · 325 µs ±10% | **13.1×** · 523 µs ±6% | **17.6×** · 699 µs ±3% |
| 100 rows as arrays | 27.3 µs | **8.5×** · 233 µs ±4% | **9.5×** · 259 µs ±3% | **9.9×** · 271 µs ±7% | **11.4×** · 311 µs ±9% | **9.8×** · 266 µs ±5% | **17.8×** · 486 µs ±6% | **9.2×** · 251 µs ±9% |
| Eager belongs-to, 100 posts | 73.6 µs | **17.8×** · 1.31 ms ±3% | **19.3×** · 1.42 ms ±3% | **11.4×** · 840 µs ±3% | **11.0×** · 810 µs ±7% | **10.9×** · 803 µs ±5% | **20.2×** · 1.49 ms ±6% | **22.7×** · 1.67 ms ±3% |
| Eager has-many, 20 users | 130 µs | **12.0×** · 1.56 ms ±5% | **13.9×** · 1.80 ms ±3% | **10.9×** · 1.42 ms ±2% | **7.2×** · 939 µs ±9% | **7.6×** · 991 µs ±6% | **14.8×** · 1.93 ms ±3% | **14.9×** · 1.94 ms ±2% |
| Eager many-to-many, 100 articles | 133 µs | **21.9×** · 2.92 ms ±8% | **24.1×** · 3.22 ms ±3% | **12.6×** · 1.68 ms ±3% | **10.8×** · 1.44 ms ±3% | **10.2×** · 1.36 ms ±2% | **22.6×** · 3.02 ms ±3% | **39.5×** · 5.28 ms ±2% |
| Lazy belongs-to, 100 posts | 74.0 µs | **15.2×** · 1.12 ms ±6% | **17.3×** · 1.28 ms ±5% | **19.1×** · 1.41 ms ±3% | **24.7×** · 1.82 ms ±3% | **27.9×** · 2.06 ms ±3% | **145.5×** · 10.76 ms ±2% | **56.9×** · 4.20 ms ±1% |
| All 10 000 posts | 4.50 ms | **7.6×** · 34.07 ms ±1% | **9.5×** · 42.65 ms ±1% | **9.3×** · 41.72 ms ±1% | **3.4×** · 15.11 ms ±2% | **3.3×** · 14.98 ms ±0% | **3.2×** · 14.28 ms ±15% | **7.2×** · 32.56 ms ±7% |
| Insert 100 users | 139 µs | **17.4×** · 2.41 ms ±4% | **27.6×** · 3.82 ms ±5% | **13.6×** · 1.88 ms ±3% | **13.6×** · 1.89 ms ±1% | **13.4×** · 1.86 ms ±3% | **27.3×** · 3.78 ms ±5% | **26.1×** · 3.62 ms ±3% |
| Insert 20 users + 100 posts | 198 µs | **14.5×** · 2.88 ms ±2% | **21.2×** · 4.20 ms ±3% | **10.9×** · 2.16 ms ±5% | **11.0×** · 2.18 ms ±3% | **10.5×** · 2.07 ms ±3% | **23.8×** · 4.72 ms ±2% | **28.5×** · 5.65 ms ±5% |
| Update 100 users | 118 µs | **29.1×** · 3.43 ms ±4% | **41.5×** · 4.90 ms ±4% | **15.9×** · 1.87 ms ±4% | **14.5×** · 1.71 ms ±4% | **16.1×** · 1.90 ms ±2% | **34.8×** · 4.10 ms ±2% | **43.6×** · 5.13 ms ±2% |
| Delete 100 posts | 127 µs | **20.8×** · 2.65 ms ±5% | **31.1×** · 3.96 ms ±5% | **17.0×** · 2.16 ms ±7% | **10.6×** · 1.35 ms ±8% | **10.5×** · 1.34 ms ±6% | **27.4×** · 3.49 ms ±3% | **22.4×** · 2.85 ms ±3% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Yii3 AR | Yii2 AR | CakePHP | Eloquent |
|---|---|---|---|---|---|---|---|
| 9.5 MiB | 25.3 MiB | 28.5 MiB | 18.8 MiB | 14.7 MiB | 15.4 MiB | 18.2 MiB | 21.3 MiB |

### PostgreSQL

PHP 8.5.14, PostgreSQL 18.7 (Debian 18.7-1.pgdg13+5), Linux 7.0.0-1020-azure, 2026-12-19. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.20.0 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.56 | CakePHP 5.4.5 | Eloquent 13.48.0 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 64.1 µs | **2.0×** · 130 µs ±4% | **2.2×** · 139 µs ±3% | **2.6×** · 166 µs ±4% | **4.3×** · 273 µs ±4% | **4.4×** · 281 µs ±3% | **6.2×** · 394 µs ±1% | **5.2×** · 333 µs ±3% |
| List of 10 rows | 79.1 µs | **2.6×** · 206 µs ±4% | **3.0×** · 237 µs ±5% | **3.3×** · 258 µs ±3% | **4.0×** · 315 µs ±2% | **4.2×** · 329 µs ±7% | **5.3×** · 418 µs ±2% | **5.0×** · 397 µs ±4% |
| List of 100 rows | 132 µs | **4.4×** · 580 µs ±9% | **5.4×** · 707 µs ±5% | **5.4×** · 712 µs ±5% | **4.0×** · 526 µs ±5% | **4.2×** · 548 µs ±15% | **5.7×** · 754 µs ±5% | **7.3×** · 958 µs ±5% |
| List of 1000 rows | 720 µs | **5.2×** · 3.71 ms ±8% | **5.5×** · 3.98 ms ±8% | **6.3×** · 4.51 ms ±6% | **2.8×** · 2.01 ms ±2% | **2.7×** · 1.97 ms ±3% | **4.0×** · 2.91 ms ±6% | **5.4×** · 3.86 ms ±4% |
| 100 rows fetched again | 132 µs | **3.1×** · 415 µs ±5% | **3.5×** · 457 µs ±4% | **3.7×** · 486 µs ±4% | **3.9×** · 519 µs ±5% | **4.1×** · 535 µs ±13% | **5.7×** · 746 µs ±7% | **7.6×** · 996 µs ±5% |
| 100 rows as arrays | 122 µs | **2.5×** · 302 µs ±3% | **3.0×** · 360 µs ±3% | **3.1×** · 374 µs ±7% | **4.2×** · 507 µs ±10% | **3.5×** · 431 µs ±6% | **5.8×** · 708 µs ±7% | **4.2×** · 505 µs ±6% |
| Eager belongs-to, 100 posts | 347 µs | **4.5×** · 1.55 ms ±3% | **4.4×** · 1.52 ms ±5% | **3.2×** · 1.12 ms ±7% | **3.5×** · 1.22 ms ±4% | **3.6×** · 1.26 ms ±6% | **5.5×** · 1.92 ms ±4% | **6.4×** · 2.23 ms ±4% |
| Eager has-many, 20 users | 392 µs | **4.5×** · 1.75 ms ±2% | **4.8×** · 1.87 ms ±2% | **4.2×** · 1.66 ms ±3% | **3.4×** · 1.34 ms ±4% | **3.6×** · 1.43 ms ±4% | **6.3×** · 2.49 ms ±5% | **6.5×** · 2.54 ms ±4% |
| Eager many-to-many, 100 articles | 369 µs | **8.2×** · 3.02 ms ±3% | **8.5×** · 3.13 ms ±2% | **5.3×** · 1.95 ms ±4% | **5.8×** · 2.13 ms ±4% | **5.6×** · 2.06 ms ±3% | **10.1×** · 3.71 ms ±4% | **15.4×** · 5.67 ms ±6% |
| Lazy belongs-to, 100 posts | 816 µs | **2.4×** · 1.99 ms ±5% | **2.6×** · 2.15 ms ±2% | **3.0×** · 2.42 ms ±3% | **30.0×** · 24.50 ms ±2% | **31.4×** · 25.66 ms ±1% | **69.5×** · 56.75 ms ±2% | **36.6×** · 29.91 ms ±2% |
| All 10 000 posts | 15.03 ms | **3.2×** · 47.60 ms ±6% | **4.3×** · 64.30 ms ±6% | **3.9×** · 59.14 ms ±3% | **1.9×** · 28.63 ms ±11% | **1.9×** · 27.83 ms ±4% | **2.0×** · 30.56 ms ±7% | **3.5×** · 53.18 ms ±3% |
| Insert 100 users | 6.36 ms | **1.5×** · 9.39 ms ±3% | **4.0×** · 25.66 ms ±5% | **2.6×** · 16.36 ms ±3% | **3.7×** · 23.39 ms ±2% | **3.9×** · 24.56 ms ±1% | **4.6×** · 29.33 ms ±2% | **4.5×** · 28.87 ms ±2% |
| Insert 20 users + 100 posts | 8.59 ms | **1.5×** · 12.75 ms ±3% | **2.1×** · 17.64 ms ±3% | **2.5×** · 21.73 ms ±4% | **3.4×** · 29.18 ms ±4% | **3.8×** · 32.32 ms ±3% | **4.5×** · 38.60 ms ±3% | **4.6×** · 39.45 ms ±3% |
| Update 100 users | 6.66 ms | **1.7×** · 11.42 ms ±5% | **4.1×** · 27.26 ms ±3% | **1.7×** · 11.53 ms ±3% | **3.7×** · 24.89 ms ±3% | **3.9×** · 25.99 ms ±4% | **4.7×** · 31.15 ms ±3% | **4.6×** · 30.90 ms ±3% |
| Delete 100 posts | 6.33 ms | **1.5×** · 9.70 ms ±8% | **3.8×** · 24.09 ms ±3% | **1.6×** · 10.11 ms ±4% | **3.4×** · 21.41 ms ±2% | **3.6×** · 22.66 ms ±2% | **4.2×** · 26.45 ms ±3% | **4.0×** · 25.05 ms ±3% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Yii3 AR | Yii2 AR | CakePHP | Eloquent |
|---|---|---|---|---|---|---|---|
| 9.5 MiB | 22.6 MiB | 25.8 MiB | 18.8 MiB | 14.1 MiB | 14.8 MiB | 18.2 MiB | 21.3 MiB |

### MySQL

PHP 8.5.14, MySQL 8.4.13, Linux 7.0.0-1020-azure, 2026-12-19. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.20.0 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.56 | CakePHP 5.4.5 | Eloquent 13.48.0 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 142 µs | **2.0×** · 290 µs ±3% | **2.3×** · 319 µs ±5% | **2.1×** · 297 µs ±3% | **1.9×** · 263 µs ±5% | **2.0×** · 279 µs ±4% | **2.9×** · 406 µs ±3% | **3.3×** · 462 µs ±3% |
| List of 10 rows | 155 µs | **2.4×** · 371 µs ±5% | **2.7×** · 425 µs ±4% | **2.7×** · 423 µs ±5% | **2.1×** · 320 µs ±6% | **2.2×** · 340 µs ±4% | **3.0×** · 471 µs ±3% | **3.7×** · 568 µs ±3% |
| List of 100 rows | 257 µs | **3.9×** · 1.01 ms ±4% | **4.5×** · 1.15 ms ±3% | **4.3×** · 1.11 ms ±3% | **2.7×** · 686 µs ±4% | **2.6×** · 678 µs ±6% | **3.6×** · 939 µs ±5% | **5.8×** · 1.48 ms ±3% |
| List of 1000 rows | 1.02 ms | **5.7×** · 5.82 ms ±4% | **6.7×** · 6.83 ms ±3% | **6.4×** · 6.55 ms ±7% | **2.8×** · 2.87 ms ±6% | **2.8×** · 2.84 ms ±5% | **3.4×** · 3.51 ms ±4% | **6.4×** · 6.60 ms ±6% |
| 100 rows fetched again | 255 µs | **3.0×** · 757 µs ±4% | **3.0×** · 753 µs ±3% | **3.1×** · 782 µs ±3% | **2.7×** · 684 µs ±3% | **2.6×** · 661 µs ±3% | **3.7×** · 944 µs ±3% | **5.7×** · 1.46 ms ±4% |
| 100 rows as arrays | 220 µs | **2.4×** · 529 µs ±7% | **2.7×** · 584 µs ±3% | **2.8×** · 615 µs ±4% | **2.9×** · 633 µs ±6% | **2.2×** · 493 µs ±9% | **3.9×** · 853 µs ±4% | **3.0×** · 669 µs ±6% |
| Eager belongs-to, 100 posts | 435 µs | **5.1×** · 2.22 ms ±5% | **5.3×** · 2.32 ms ±3% | **3.4×** · 1.48 ms ±5% | **3.4×** · 1.47 ms ±4% | **3.5×** · 1.52 ms ±6% | **5.3×** · 2.29 ms ±5% | **7.6×** · 3.29 ms ±3% |
| Eager has-many, 20 users | 892 µs | **3.4×** · 3.05 ms ±4% | **3.8×** · 3.35 ms ±2% | **2.8×** · 2.48 ms ±1% | **2.4×** · 2.13 ms ±37% | **2.3×** · 2.05 ms ±4% | **3.7×** · 3.34 ms ±2% | **4.5×** · 4.02 ms ±3% |
| Eager many-to-many, 100 articles | 815 µs | **6.4×** · 5.22 ms ±2% | **6.9×** · 5.63 ms ±2% | **3.5×** · 2.89 ms ±2% | **3.7×** · 2.99 ms ±2% | **3.4×** · 2.75 ms ±2% | **6.1×** · 5.00 ms ±2% | **11.5×** · 9.39 ms ±1% |
| Lazy belongs-to, 100 posts | 1.72 ms | **2.3×** · 3.92 ms ±4% | **2.4×** · 4.21 ms ±3% | **2.3×** · 4.02 ms ±3% | **12.6×** · 21.66 ms ±2% | **13.5×** · 23.24 ms ±2% | **25.6×** · 44.07 ms ±1% | **25.3×** · 43.60 ms ±1% |
| All 10 000 posts | 14.54 ms | **5.2×** · 76.08 ms ±1% | **5.6×** · 81.54 ms ±4% | **4.9×** · 70.98 ms ±6% | **2.5×** · 35.64 ms ±2% | **2.4×** · 34.43 ms ±12% | **2.0×** · 29.56 ms ±7% | **4.7×** · 68.33 ms ±2% |
| Insert 100 users | 14.23 ms | **1.6×** · 23.39 ms ±2% | **3.9×** · 55.25 ms ±1% | **1.4×** · 19.85 ms ±2% | **1.5×** · 20.66 ms ±3% | **1.6×** · 22.40 ms ±2% | **2.1×** · 29.28 ms ±2% | **3.0×** · 42.70 ms ±1% |
| Insert 20 users + 100 posts | 18.37 ms | **1.6×** · 30.09 ms ±2% | **2.1×** · 37.91 ms ±1% | **1.4×** · 25.39 ms ±2% | **1.4×** · 26.16 ms ±3% | **1.6×** · 29.38 ms ±2% | **2.0×** · 37.45 ms ±1% | **3.0×** · 55.00 ms ±1% |
| Update 100 users | 17.83 ms | **1.8×** · 31.32 ms ±2% | **3.5×** · 62.23 ms ±1% | **1.3×** · 23.27 ms ±2% | **1.4×** · 25.37 ms ±3% | **1.5×** · 26.99 ms ±3% | **1.9×** · 34.35 ms ±2% | **2.7×** · 48.89 ms ±1% |
| Delete 100 posts | 16.16 ms | **1.6×** · 25.52 ms ±2% | **3.5×** · 56.56 ms ±1% | **1.3×** · 21.76 ms ±3% | **1.3×** · 20.83 ms ±3% | **1.4×** · 22.09 ms ±2% | **1.8×** · 28.97 ms ±2% | **2.5×** · 40.17 ms ±1% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Yii3 AR | Yii2 AR | CakePHP | Eloquent |
|---|---|---|---|---|---|---|---|
| 12.4 MiB | 22.5 MiB | 25.8 MiB | 21.7 MiB | 14.9 MiB | 14.9 MiB | 21.0 MiB | 21.4 MiB |

### CPU work

Tally 1.0.2, PHP 8.5.14, SQLite in memory, one call of each scenario under CodSpeed's CPU simulation. Each cell: cycles relative to hand-written PDO (lower is better), then the cycles. Unlike the times, the counts do not depend on the machine.

| Scenario | PDO | Cycle DM 2.20.0 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.56 | CakePHP 5.4.5 | Eloquent 13.48.0 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 33K | **7.2×** · 239K | **8.6×** · 283K | **7.8×** · 256K | **6.4×** · 210K | **6.5×** · 213K | **14.7×** · 486K | **13.4×** · 443K |
| List of 10 rows | 85K | **9.0×** · 761K | **10.7×** · 910K | **11.2×** · 952K | **5.7×** · 482K | **5.6×** · 472K | **7.6×** · 644K | **11.5×** · 981K |
| List of 100 rows | 682K | **9.2×** · 6.25M | **10.9×** · 7.44M | **11.3×** · 7.71M | **5.0×** · 3.41M | **4.7×** · 3.22M | **4.1×** · 2.77M | **9.5×** · 6.52M |
| List of 1000 rows | 6.67M | **9.2×** · 61.11M | **10.9×** · 72.84M | **11.4×** · 76.12M | **4.9×** · 32.78M | **4.6×** · 30.81M | **3.6×** · 23.95M | **9.3×** · 61.86M |
| 100 rows fetched again | 682K | **5.3×** · 3.59M | **4.1×** · 2.80M | **7.0×** · 4.80M | **5.0×** · 3.40M | **4.7×** · 3.22M | **4.1×** · 2.77M | **9.6×** · 6.52M |
| 100 rows as arrays | 439K | **3.4×** · 1.51M | **3.5×** · 1.55M | **6.7×** · 2.96M | **5.9×** · 2.59M | **1.5×** · 652K | **4.7×** · 2.08M | **1.7×** · 766K |
| Eager belongs-to, 100 posts | 1.11M | **10.7×** · 11.80M | **11.8×** · 13.04M | **9.5×** · 10.50M | **4.3×** · 4.70M | **5.2×** · 5.71M | **7.3×** · 8.12M | **13.3×** · 14.75M |
| Eager has-many, 20 users | 1.93M | **8.2×** · 15.75M | **10.2×** · 19.73M | **9.8×** · 18.92M | **4.4×** · 8.43M | **4.6×** · 8.82M | **4.4×** · 8.51M | **10.5×** · 20.20M |
| Eager many-to-many, 100 articles | 2.16M | **17.8×** · 38.55M | **19.7×** · 42.54M | **11.5×** · 24.77M | **6.4×** · 13.78M | **5.5×** · 11.79M | **11.5×** · 24.93M | **35.3×** · 76.36M |
| Lazy belongs-to, 100 posts | 996K | **9.2×** · 9.17M | **10.8×** · 10.79M | **10.2×** · 10.17M | **26.1×** · 25.99M | **28.2×** · 28.07M | **104.8×** · 104.32M | **59.8×** · 59.56M |
| All 10 000 posts | 90.27M | **8.4×** · 756.55M | **9.9×** · 895.42M | **9.1×** · 821.06M | **4.2×** · 374.80M | **4.0×** · 358.75M | **3.5×** · 320.20M | **8.0×** · 719.17M |
| Insert 100 users | 2.31M | **12.1×** · 27.82M | **18.8×** · 43.27M | **10.2×** · 23.55M | **12.0×** · 27.68M | **9.9×** · 22.79M | **19.2×** · 44.29M | **18.5×** · 42.54M |
| Insert 20 users + 100 posts | 3.33M | **11.5×** · 38.41M | **12.5×** · 41.63M | **8.2×** · 27.45M | **10.5×** · 34.93M | **8.6×** · 28.51M | **17.0×** · 56.76M | **17.5×** · 58.22M |
| Update 100 users | 2.02M | **18.3×** · 37.03M | **25.7×** · 51.86M | **11.7×** · 23.73M | **10.7×** · 21.62M | **10.6×** · 21.37M | **20.3×** · 41.10M | **28.2×** · 57.02M |
| Delete 100 posts | 2.22M | **11.9×** · 26.47M | **19.7×** · 43.77M | **9.3×** · 20.58M | **6.6×** · 14.69M | **6.8×** · 15.07M | **14.8×** · 32.89M | **12.4×** · 27.42M |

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
