# Changelog

## [1.5.0](https://github.com/php-testo/benchmarks-orm/compare/1.4.0...1.5.0) (2026-12-19)


### Features

* time a metronome on every runner and count the CPU work with Tally ([#28](https://github.com/php-testo/benchmarks-orm/issues/28)) ([d14bf58](https://github.com/php-testo/benchmarks-orm/commit/d14bf584c39b1ed64c9cec44549872cbf668a0d3))


### Documentation

* describe the metronome and what the Tally counts are for ([d14bf58](https://github.com/php-testo/benchmarks-orm/commit/d14bf584c39b1ed64c9cec44549872cbf668a0d3))

## [1.4.0](https://github.com/php-testo/benchmarks-orm/compare/1.3.0...1.4.0) (2026-12-19)


### Features

* measure PDO on SQLite in memory on every runner as a reference ([#26](https://github.com/php-testo/benchmarks-orm/issues/26)) ([3d97bdf](https://github.com/php-testo/benchmarks-orm/commit/3d97bdf5c67ec1b07d6c0cc016c3c21a9549c26d))

## [1.3.0](https://github.com/php-testo/benchmarks-orm/compare/1.2.1...1.3.0) (2026-12-19)


### Features

* run Cycle with relations resolved from the heap and disposal on heap clean ([1ef3761](https://github.com/php-testo/benchmarks-orm/commit/1ef3761ffa2b918ceb1f446c1ba5c532f1869d01))


### Dependencies

* pin the DBAL of every contender ([d682285](https://github.com/php-testo/benchmarks-orm/commit/d682285a1d2801603a2a5ccb4ccc9d0d277ebe17))
* update the ORMs to their latest releases ([#25](https://github.com/php-testo/benchmarks-orm/issues/25)) ([1ef3761](https://github.com/php-testo/benchmarks-orm/commit/1ef3761ffa2b918ceb1f446c1ba5c532f1869d01))

## [1.2.1](https://github.com/php-testo/benchmarks-orm/compare/1.2.0...1.2.1) (2026-12-09)


### Bug Fixes

* leave dates out of the dataset ([#21](https://github.com/php-testo/benchmarks-orm/issues/21)) ([ef92dee](https://github.com/php-testo/benchmarks-orm/commit/ef92deea0b8ed187c26900a9dfabba2ee8c5192c))

## [1.2.0](https://github.com/php-testo/benchmarks-orm/compare/1.1.1...1.2.0) (2026-12-09)


### Features

* benchmark eager many-to-many loading with shared tags ([#19](https://github.com/php-testo/benchmarks-orm/issues/19)) ([a2bb71f](https://github.com/php-testo/benchmarks-orm/commit/a2bb71f96be89b0fe68a0b22f825f75d34904e64))

## [1.1.1](https://github.com/php-testo/benchmarks-orm/compare/1.1.0...1.1.1) (2026-12-09)


### Continuous Integration

* hold the release PR until its benchmark results are committed ([#17](https://github.com/php-testo/benchmarks-orm/issues/17)) ([cc16929](https://github.com/php-testo/benchmarks-orm/commit/cc16929708f13c6c1e06ba93d59a2b6272b17be0))

## [1.1.0](https://github.com/php-testo/benchmarks-orm/compare/1.0.0...1.1.0) (2026-12-09)


### Features

* benchmark CakePHP ORM ([#16](https://github.com/php-testo/benchmarks-orm/issues/16)) ([1a37e2c](https://github.com/php-testo/benchmarks-orm/commit/1a37e2cd00f588e723482bc052fb52e68620b01b))
* benchmark Yii 2 ActiveRecord ([#15](https://github.com/php-testo/benchmarks-orm/issues/15)) ([ff61002](https://github.com/php-testo/benchmarks-orm/commit/ff610029ed9f953a81a5f27e93f3268ae42cbb47))
* give the contenders short names for the tables ([#13](https://github.com/php-testo/benchmarks-orm/issues/13)) ([93e9e32](https://github.com/php-testo/benchmarks-orm/commit/93e9e322017624095e2a98caabd1ea64a9c06b6e))
* publish the results to the Testo site ([#12](https://github.com/php-testo/benchmarks-orm/issues/12)) ([88d5a02](https://github.com/php-testo/benchmarks-orm/commit/88d5a022e209c243203713a8a17dd98eb07259f5))


### Documentation

* add AGENTS.md with the context for agents ([d2ce552](https://github.com/php-testo/benchmarks-orm/commit/d2ce552537ee27a02a443fef28e9d260b140fdd0))
* add the Renovate step to adding a contender ([ff61002](https://github.com/php-testo/benchmarks-orm/commit/ff610029ed9f953a81a5f27e93f3268ae42cbb47))
* give the README the look of the Testo repositories ([#10](https://github.com/php-testo/benchmarks-orm/issues/10)) ([656936f](https://github.com/php-testo/benchmarks-orm/commit/656936fe768dd649cdb3c65021220f90ab10f0f2))


### Dependencies

* pin the versions of the libraries under test ([#11](https://github.com/php-testo/benchmarks-orm/issues/11)) ([34c153f](https://github.com/php-testo/benchmarks-orm/commit/34c153ff3cb61efa25e6fe1d7c47ea0c9a22111d))

## 1.0.0 (2026-12-01)


### Features

* benchmark Cycle as a PromiseMapper data mapper and as ActiveRecord ([0a42a79](https://github.com/db-interop/benchmarks/commit/0a42a7932a97bf5cdc4f3fac054e6a9c722d4448))
* benchmark Cycle, Doctrine, Eloquent and Yii ActiveRecord against PDO ([d5e7d94](https://github.com/db-interop/benchmarks/commit/d5e7d94a72175d271053e00bb62dba48a5522c66))


### Bug Fixes

* compare with PDO at its best and with the median of its runs ([fcc9e8f](https://github.com/db-interop/benchmarks/commit/fcc9e8fbcc7c4df63a94216800d51542a33b7b6f))


### Documentation

* call Cycle's data mapper mode DataMapper in the tables ([8cf8be1](https://github.com/db-interop/benchmarks/commit/8cf8be1a2474a9f45342cd7ff9f445bac549dd47))
* update the benchmark results ([dd0c409](https://github.com/db-interop/benchmarks/commit/dd0c40939034672eb5a8bbb12252c9fe3a6ac6f2))
* update the benchmark results ([bfa855f](https://github.com/db-interop/benchmarks/commit/bfa855f563b4eb60bf90cce3ebf0dfcb5608b1aa))
