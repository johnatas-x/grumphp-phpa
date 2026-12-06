# GrumPHP PHP Assumptions (phpa) task

[![CI](https://github.com/johnatas-x/grumphp-phpa/actions/workflows/ci.yml/badge.svg)](https://github.com/johnatas-x/grumphp-phpa/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/johnatas-x/grumphp-phpa)](https://packagist.org/packages/johnatas-x/grumphp-phpa)
[![License](https://img.shields.io/packagist/l/johnatas-x/grumphp-phpa)](LICENSE)

A [GrumPHP](https://github.com/phpro/grumphp) task running [PHP Assumptions](https://github.com/johnatas-x/php-assumptions) (`phpa`): it fails when your code relies on **weak assumptions** such as `if ($user !== null)` instead of assertions such as `if ($user instanceof User)`.

## Compatibility

This extension follows [GrumPHP](https://github.com/phpro/grumphp)'s versions: release `x.y.z` targets GrumPHP `x.y` (since 2.27.2, any `x.y.*` patch release of GrumPHP).

| Extension | GrumPHP  | PHP                       |
|-----------|----------|---------------------------|
| `2.27.*`  | `2.27.*` | 8.2 – 8.6                 |
| `2.17.*` → `2.26.*` | same minor | 8.2+ |
| `2.8.*` → `2.16.*` | same minor | 8.1+ |
| `1.*`     | `1.*`    | 7.4+                      |

## Installation

```sh
composer require --dev johnatas-x/grumphp-phpa
```

Use the extension release matching your GrumPHP version, e.g. `composer require --dev johnatas-x/grumphp-phpa:~2.27.0` for GrumPHP 2.27.

## Usage

Register the extension and configure the task in your `grumphp.yml`:

```yaml
grumphp:
  extensions:
    - GrumphpPhpa\ExtensionLoader
  tasks:
    phpa:
      path: web/modules/custom
      exclude:
        - web/modules/custom/legacy
      extensions: [ php, module, inc, install, theme ]
```

| Option       | Type   | Default | Description                                                                                  |
|--------------|--------|---------|----------------------------------------------------------------------------------------------|
| `path`       | string | `''`    | Path to analyse. The task is skipped when empty.                                             |
| `exclude`    | array  | `[]`    | Files or directories to exclude. Missing ones are ignored.                                   |
| `extensions` | array  | `[]`    | File extensions to analyse (phpa defaults to `php`). Since 2.27.2, requires php-assumptions 1.0+. |


The task always analyses the whole `path`, in `grumphp run` as well as in the pre-commit hook.

## Maintenance

- Dependencies are updated by [Renovate](renovate.json) and automerged when CI passes.
- CI installs the extension in a temporary project on each supported PHP version and checks that the task passes on
  clean code and fails on bad code (`tests/smoke.sh`).
- When Renovate bumps GrumPHP to a new minor version `x.y`, tag `x.y.0` once merged.

## License

MIT, see [LICENSE](LICENSE).
