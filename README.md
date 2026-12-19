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
| Find by primary key | 1.9 µs | **29.5×** · 57.0 µs ±7% | **36.5×** · 70.5 µs ±2% | **40.3×** · 77.7 µs ±1% | **61.6×** · 119 µs ±3% | **31.8×** · 61.3 µs ±1% | **33.4×** · 64.4 µs ±1% | **78.0×** · 150 µs ±1% |
| List of 10 rows | 6.4 µs | **19.1×** · 123 µs ±3% | **23.3×** · 149 µs ±4% | **26.7×** · 171 µs ±3% | **32.2×** · 207 µs ±3% | **17.2×** · 111 µs ±2% | **18.2×** · 117 µs ±4% | **30.7×** · 197 µs ±2% |
| List of 100 rows | 41.9 µs | **13.7×** · 576 µs ±4% | **16.1×** · 674 µs ±4% | **16.5×** · 692 µs ±3% | **22.3×** · 936 µs ±4% | **10.0×** · 419 µs ±5% | **9.2×** · 384 µs ±5% | **13.6×** · 569 µs ±6% |
| List of 1000 rows | 392 µs | **10.1×** · 3.95 ms ±6% | **12.1×** · 4.75 ms ±3% | **12.2×** · 4.80 ms ±4% | **13.7×** · 5.37 ms ±7% | **5.3×** · 2.09 ms ±11% | **5.0×** · 1.95 ms ±4% | **6.6×** · 2.58 ms ±9% |
| 100 rows fetched again | 41.9 µs | **10.4×** · 435 µs ±3% | **9.9×** · 414 µs ±3% | **11.1×** · 466 µs ±2% | **22.4×** · 938 µs ±1% | **10.1×** · 422 µs ±4% | **9.2×** · 386 µs ±4% | **13.4×** · 559 µs ±2% |
| 100 rows as arrays | 27.9 µs | **9.2×** · 256 µs ±4% | **10.5×** · 293 µs ±3% | **12.2×** · 341 µs ±6% | **11.3×** · 315 µs ±9% | **14.1×** · 393 µs ±7% | **9.4×** · 262 µs ±7% | **18.7×** · 522 µs ±4% |
| Eager belongs-to, 100 posts | 78.9 µs | **19.1×** · 1.51 ms ±8% | **19.6×** · 1.55 ms ±3% | **12.6×** · 993 µs ±5% | **27.8×** · 2.19 ms ±2% | **10.9×** · 864 µs ±6% | **11.6×** · 913 µs ±3% | **20.1×** · 1.59 ms ±2% |
| Eager has-many, 20 users | 159 µs | **11.3×** · 1.81 ms ±5% | **12.1×** · 1.93 ms ±3% | **10.1×** · 1.60 ms ±2% | **16.2×** · 2.57 ms ±1% | **6.8×** · 1.08 ms ±5% | **6.9×** · 1.11 ms ±5% | **12.7×** · 2.02 ms ±4% |
| Eager many-to-many, 100 articles | 136 µs | **24.8×** · 3.39 ms ±4% | **26.6×** · 3.63 ms ±1% | **14.3×** · 1.96 ms ±3% | **52.4×** · 7.16 ms ±2% | **11.9×** · 1.63 ms ±3% | **10.7×** · 1.46 ms ±1% | **24.2×** · 3.30 ms ±2% |
| Lazy belongs-to, 100 posts | 82.3 µs | **15.1×** · 1.24 ms ±3% | **16.7×** · 1.37 ms ±5% | **20.1×** · 1.66 ms ±3% | **101.6×** · 8.37 ms ±3% | **31.8×** · 2.61 ms ±3% | **39.9×** · 3.29 ms ±4% | **226.3×** · 18.63 ms ±1% |
| All 10 000 posts | 7.16 ms | **8.2×** · 58.98 ms ±4% | **9.0×** · 64.50 ms ±3% | **7.9×** · 56.59 ms ±4% | **8.6×** · 61.29 ms ±2% | **3.9×** · 27.64 ms ±3% | **4.0×** · 28.67 ms ±2% | **3.4×** · 24.13 ms ±4% |
| Insert 100 users | 169 µs | **16.4×** · 2.77 ms ±3% | **39.9×** · 6.75 ms ±4% | **12.5×** · 2.12 ms ±5% | **35.0×** · 5.91 ms ±6% | **15.1×** · 2.56 ms ±11% | **12.2×** · 2.07 ms ±2% | **39.6×** · 6.68 ms ±3% |
| Insert 20 users + 100 posts | 240 µs | **15.2×** · 3.63 ms ±11% | **23.5×** · 5.64 ms ±2% | **10.6×** · 2.54 ms ±3% | **39.0×** · 9.34 ms ±5% | **12.7×** · 3.04 ms ±5% | **10.4×** · 2.50 ms ±5% | **37.4×** · 8.97 ms ±2% |
| Update 100 users | 135 µs | **29.6×** · 4.00 ms ±3% | **54.7×** · 7.38 ms ±4% | **16.1×** · 2.18 ms ±4% | **63.1×** · 8.51 ms ±5% | **16.1×** · 2.18 ms ±4% | **17.2×** · 2.31 ms ±4% | **47.3×** · 6.38 ms ±4% |
| Delete 100 posts | 147 µs | **20.9×** · 3.08 ms ±3% | **36.9×** · 5.43 ms ±4% | **15.9×** · 2.33 ms ±5% | **27.7×** · 4.08 ms ±2% | **10.8×** · 1.59 ms ±4% | **11.0×** · 1.62 ms ±4% | **34.2×** · 5.03 ms ±3% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Eloquent | Yii3 AR | Yii2 AR | CakePHP |
|---|---|---|---|---|---|---|---|
| 9.5 MiB | 29.1 MiB | 32.3 MiB | 18.8 MiB | 21.3 MiB | 14.7 MiB | 15.4 MiB | 18.2 MiB |

### PostgreSQL

PHP 8.5.13, PostgreSQL 18.7 (Debian 18.7-1.pgdg13+5), Linux 7.0.0-1020-azure, 2026-12-09. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.19.1 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Eloquent 13.45.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.55 | CakePHP 5.4.5 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 85.8 µs | **2.2×** · 190 µs ±3% | **2.4×** · 206 µs ±3% | **3.0×** · 262 µs ±9% | **5.4×** · 460 µs ±3% | **4.4×** · 375 µs ±1% | **5.1×** · 435 µs ±5% | **5.9×** · 510 µs ±3% |
| List of 10 rows | 126 µs | **2.3×** · 294 µs ±4% | **2.5×** · 315 µs ±4% | **2.8×** · 347 µs ±6% | **4.3×** · 546 µs ±4% | **3.4×** · 423 µs ±3% | **3.5×** · 444 µs ±2% | **4.4×** · 551 µs ±4% |
| List of 100 rows | 196 µs | **3.8×** · 738 µs ±3% | **4.5×** · 884 µs ±2% | **4.4×** · 865 µs ±3% | **6.8×** · 1.34 ms ±2% | **3.9×** · 759 µs ±3% | **3.9×** · 761 µs ±5% | **4.8×** · 942 µs ±3% |
| List of 1000 rows | 940 µs | **4.8×** · 4.50 ms ±6% | **5.3×** · 5.01 ms ±4% | **5.4×** · 5.10 ms ±2% | **6.3×** · 5.89 ms ±3% | **2.6×** · 2.40 ms ±2% | **3.0×** · 2.85 ms ±8% | **3.6×** · 3.38 ms ±8% |
| 100 rows fetched again | 198 µs | **3.0×** · 590 µs ±4% | **3.2×** · 629 µs ±2% | **3.9×** · 769 µs ±8% | **6.8×** · 1.34 ms ±4% | **3.8×** · 753 µs ±4% | **4.2×** · 831 µs ±7% | **4.8×** · 951 µs ±3% |
| 100 rows as arrays | 174 µs | **2.2×** · 384 µs ±3% | **2.9×** · 500 µs ±3% | **2.9×** · 501 µs ±7% | **4.0×** · 703 µs ±5% | **4.6×** · 798 µs ±8% | **3.7×** · 644 µs ±5% | **5.2×** · 908 µs ±3% |
| Eager belongs-to, 100 posts | 460 µs | **3.9×** · 1.81 ms ±5% | **4.1×** · 1.88 ms ±3% | **3.0×** · 1.39 ms ±3% | **6.4×** · 2.95 ms ±7% | **3.5×** · 1.59 ms ±9% | **3.5×** · 1.61 ms ±5% | **4.8×** · 2.21 ms ±3% |
| Eager has-many, 20 users | 558 µs | **3.9×** · 2.15 ms ±4% | **4.1×** · 2.30 ms ±6% | **4.8×** · 2.67 ms ±5% | **6.0×** · 3.36 ms ±6% | **3.3×** · 1.82 ms ±3% | **3.8×** · 2.11 ms ±6% | **5.3×** · 2.96 ms ±3% |
| Eager many-to-many, 100 articles | 548 µs | **6.7×** · 3.70 ms ±3% | **7.5×** · 4.10 ms ±2% | **4.2×** · 2.32 ms ±4% | **14.3×** · 7.86 ms ±2% | **4.9×** · 2.66 ms ±5% | **4.9×** · 2.70 ms ±4% | **7.9×** · 4.34 ms ±3% |
| Lazy belongs-to, 100 posts | 1.12 ms | **2.4×** · 2.68 ms ±5% | **2.6×** · 2.94 ms ±9% | **3.1×** · 3.44 ms ±3% | **44.7×** · 50.02 ms ±5% | **34.7×** · 38.84 ms ±6% | **32.6×** · 36.49 ms ±6% | **67.3×** · 75.44 ms ±9% |
| All 10 000 posts | 15.05 ms | **3.7×** · 55.53 ms ±6% | **5.2×** · 78.17 ms ±2% | **3.9×** · 59.29 ms ±7% | **4.8×** · 72.51 ms ±14% | **2.3×** · 34.01 ms ±13% | **2.3×** · 34.36 ms ±16% | **2.5×** · 37.77 ms ±21% |
| Insert 100 users | 8.91 ms | **1.8×** · 15.63 ms ±5% | **4.2×** · 37.76 ms ±5% | **2.9×** · 25.79 ms ±3% | **5.1×** · 45.83 ms ±1% | **4.2×** · 37.83 ms ±4% | **3.9×** · 34.66 ms ±6% | **4.5×** · 40.52 ms ±2% |
| Insert 20 users + 100 posts | 12.89 ms | **1.6×** · 21.06 ms ±3% | **2.1×** · 26.81 ms ±2% | **2.6×** · 34.04 ms ±7% | **4.7×** · 60.49 ms ±6% | **3.8×** · 48.43 ms ±1% | **3.5×** · 45.16 ms ±6% | **4.0×** · 51.89 ms ±13% |
| Update 100 users | 9.40 ms | **2.0×** · 18.51 ms ±4% | **4.3×** · 40.41 ms ±1% | **1.9×** · 17.95 ms ±6% | **4.8×** · 45.02 ms ±2% | **4.3×** · 40.72 ms ±1% | **3.8×** · 35.55 ms ±5% | **4.5×** · 42.35 ms ±6% |
| Delete 100 posts | 8.13 ms | **1.8×** · 14.73 ms ±4% | **4.5×** · 36.37 ms ±2% | **2.1×** · 17.04 ms ±3% | **4.5×** · 36.40 ms ±2% | **4.4×** · 36.01 ms ±4% | **3.8×** · 30.52 ms ±3% | **4.7×** · 37.91 ms ±7% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Eloquent | Yii3 AR | Yii2 AR | CakePHP |
|---|---|---|---|---|---|---|---|
| 9.5 MiB | 26.3 MiB | 29.6 MiB | 18.8 MiB | 21.3 MiB | 14.1 MiB | 14.8 MiB | 18.2 MiB |

### MySQL

PHP 8.5.13, MySQL 8.4.13, Linux 7.0.0-1020-azure, 2026-12-09. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DM 2.19.1 | Cycle AR 1.2.1 | Doctrine 3.8.0 | Eloquent 13.45.0 | Yii3 AR 1.1.0 | Yii2 AR 2.0.55 | CakePHP 5.4.5 |
|---|---|---|---|---|---|---|---|---|
| Find by primary key | 74.0 µs | **1.9×** · 143 µs ±5% | **2.1×** · 158 µs ±3% | **2.0×** · 148 µs ±3% | **3.4×** · 251 µs ±4% | **1.8×** · 130 µs ±2% | **1.8×** · 135 µs ±6% | **3.1×** · 230 µs ±5% |
| List of 10 rows | 81.7 µs | **2.5×** · 205 µs ±4% | **2.8×** · 226 µs ±7% | **2.8×** · 231 µs ±8% | **4.1×** · 335 µs ±2% | **2.2×** · 179 µs ±7% | **2.3×** · 184 µs ±6% | **3.2×** · 265 µs ±2% |
| List of 100 rows | 130 µs | **4.6×** · 599 µs ±6% | **5.4×** · 705 µs ±3% | **5.5×** · 718 µs ±4% | **7.0×** · 916 µs ±5% | **3.1×** · 400 µs ±3% | **2.8×** · 367 µs ±5% | **4.6×** · 595 µs ±5% |
| List of 1000 rows | 527 µs | **6.9×** · 3.63 ms ±6% | **9.3×** · 4.90 ms ±4% | **8.6×** · 4.53 ms ±3% | **8.0×** · 4.21 ms ±5% | **3.1×** · 1.62 ms ±3% | **3.5×** · 1.86 ms ±6% | **4.5×** · 2.35 ms ±6% |
| 100 rows fetched again | 129 µs | **3.6×** · 468 µs ±6% | **3.6×** · 464 µs ±4% | **3.7×** · 484 µs ±8% | **7.1×** · 915 µs ±12% | **3.1×** · 396 µs ±11% | **3.1×** · 396 µs ±8% | **4.6×** · 588 µs ±10% |
| 100 rows as arrays | 110 µs | **2.9×** · 322 µs ±11% | **3.2×** · 352 µs ±6% | **3.4×** · 377 µs ±5% | **4.0×** · 438 µs ±6% | **3.2×** · 353 µs ±5% | **2.7×** · 293 µs ±4% | **4.9×** · 546 µs ±7% |
| Eager belongs-to, 100 posts | 235 µs | **6.2×** · 1.47 ms ±4% | **6.7×** · 1.58 ms ±4% | **4.3×** · 1.02 ms ±3% | **9.7×** · 2.27 ms ±3% | **3.7×** · 872 µs ±7% | **4.0×** · 948 µs ±20% | **6.6×** · 1.54 ms ±6% |
| Eager has-many, 20 users | 541 µs | **3.9×** · 2.09 ms ±4% | **4.1×** · 2.21 ms ±9% | **3.2×** · 1.72 ms ±2% | **5.2×** · 2.81 ms ±10% | **2.4×** · 1.31 ms ±12% | **2.4×** · 1.31 ms ±5% | **4.3×** · 2.31 ms ±25% |
| Eager many-to-many, 100 articles | 469 µs | **8.0×** · 3.76 ms ±6% | **8.3×** · 3.87 ms ±7% | **4.1×** · 1.92 ms ±4% | **14.0×** · 6.56 ms ±5% | **4.0×** · 1.87 ms ±6% | **3.7×** · 1.72 ms ±5% | **7.7×** · 3.59 ms ±6% |
| Lazy belongs-to, 100 posts | 932 µs | **2.3×** · 2.10 ms ±4% | **2.4×** · 2.20 ms ±10% | **2.5×** · 2.29 ms ±4% | **24.6×** · 22.96 ms ±2% | **10.6×** · 9.84 ms ±7% | **11.3×** · 10.50 ms ±6% | **28.2×** · 26.29 ms ±2% |
| All 10 000 posts | 10.66 ms | **5.1×** · 53.91 ms ±9% | **5.8×** · 61.85 ms ±2% | **5.0×** · 52.89 ms ±1% | **4.4×** · 46.86 ms ±3% | **2.5×** · 26.52 ms ±4% | **2.4×** · 25.37 ms ±3% | **2.5×** · 27.10 ms ±6% |
| Insert 100 users | 7.93 ms | **1.5×** · 11.61 ms ±3% | **3.7×** · 29.06 ms ±1% | **1.3×** · 10.18 ms ±2% | **2.9×** · 23.08 ms ±3% | **1.3×** · 9.93 ms ±3% | **1.4×** · 10.96 ms ±7% | **1.8×** · 14.45 ms ±9% |
| Insert 20 users + 100 posts | 10.08 ms | **1.6×** · 15.74 ms ±4% | **2.0×** · 20.18 ms ±2% | **1.3×** · 12.82 ms ±2% | **3.1×** · 31.07 ms ±3% | **1.3×** · 13.22 ms ±6% | **1.4×** · 14.13 ms ±4% | **2.0×** · 19.69 ms ±3% |
| Update 100 users | 8.94 ms | **1.8×** · 16.06 ms ±2% | **3.9×** · 34.56 ms ±1% | **1.3×** · 11.58 ms ±4% | **3.0×** · 26.64 ms ±3% | **1.3×** · 11.99 ms ±4% | **1.5×** · 13.14 ms ±13% | **1.9×** · 17.27 ms ±3% |
| Delete 100 posts | 8.49 ms | **1.6×** · 13.16 ms ±4% | **3.6×** · 30.96 ms ±4% | **1.3×** · 10.84 ms ±4% | **2.6×** · 22.16 ms ±4% | **1.2×** · 10.38 ms ±2% | **1.3×** · 10.70 ms ±1% | **1.7×** · 14.06 ms ±6% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DM | Cycle AR | Doctrine | Eloquent | Yii3 AR | Yii2 AR | CakePHP |
|---|---|---|---|---|---|---|---|
| 12.4 MiB | 26.4 MiB | 29.6 MiB | 21.7 MiB | 21.4 MiB | 14.9 MiB | 14.9 MiB | 21.0 MiB |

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
