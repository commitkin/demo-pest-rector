# Pest Rector type checks for PHP-Parser maintainers

[Commitkin](https://www.commitkin.com) runs downstream tests and builds against proposed library changes. This independent historical replay pairs [PHP-Parser #1159](https://github.com/nikic/PHP-Parser/pull/1159) with [Pest Rector at 6d54e10](https://github.com/pestphp/pest-plugin-rector/tree/6d54e10cef24c82604a9ed22253bf2ddd9b268a6), an intermediate revision of [#10](https://github.com/pestphp/pest-plugin-rector/pull/10). Neither upstream project sponsors this demo.

The [library demo](https://github.com/commitkin/demo-php-parser) contains git archive snapshots of 1aa08bf and 23c8e36. Its bin and lib trees match upstream. The consumer preserves src, config, tests, composer.json and phpstan.neon. The type check covers all 89 files under src and config. No runtime tests run.

Run `vendor/bin/phpunit demo/TypeCheckTest.php` after installing the locked dependencies with plugins and scripts disabled. One PHPUnit adapter runs the original `test:types` script (`phpstan analyse --ansi`) with plugins disabled. A shutdown observer reports PHPStan’s internal parser separately from the MethodCall and FuncCall symbols PHPStan reflects in the project. The adapter checks those paths and hashes against the Composer installation. The observer leaves the analysis configuration unchanged.

The snapshot had no lockfile. We reconstructed it with Composer 2.11.3 on PHP 8.5.13 instead of CI’s PHP 8.4, pinning PHPStan 2.3.0, Rector 2.7.0 and nikic/php-parser 5.8.0. The runner gives unversioned source archives that locked version. Identify each build by ZIP digest and source hashes. The workflow fixes archive timestamps for repeatable ZIPs.

For the separate control, apply `git apply demo/fix.patch` from [ea538bc](https://github.com/pestphp/pest-plugin-rector/commit/ea538bcaa819d86646f84eb8425ee1e7ce207881) and rerun against the identical candidate ZIP. [Pest Rector #11](https://github.com/pestphp/pest-plugin-rector/pull/11) addresses the opposite problem when those wider annotations reference a missing class on 5.8.0.
