# Laravel Prism

[![Latest Version on Packagist](https://img.shields.io/packagist/v/fr3on/laravel-prism.svg?style=flat-square)](https://packagist.org/packages/fr3on/laravel-prism)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/fr3on/laravel-prism/tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/fr3on/laravel-prism/actions/workflows/tests.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/fr3on/laravel-prism.svg?style=flat-square)](https://packagist.org/packages/fr3on/laravel-prism)
[![PHP Version Support](https://img.shields.io/badge/php-^8.2-8892bf.svg?style=flat-square)](https://www.php.net/)
[![Laravel Version Support](https://img.shields.io/badge/laravel-^10|^11-ff2d20.svg?style=flat-square)](https://laravel.com/)
[![License](https://img.shields.io/github/license/fr3on/laravel-prism.svg?style=flat-square)](LICENSE)

Static Eloquent model auditor — catches `$fillable`, `$casts`, `$hidden`, and factory drift before tests fail silently.

Eloquent models accumulate drift. You add a column to a migration, forget to add it to `$fillable`. A new `$cast` is declared for a column that no longer exists. A password column sits in `$fillable` but not in `$hidden`. A factory produces `string` for a field that the model casts as `array`. None of these problems throw an error — they fail silently, corrupt data, or create security holes that only show up under specific conditions.

Prism surfaces these silent issues through static model auditing. 

## Features

Prism detects 5 major drift patterns:
1. **Sensitive field in `$fillable` but not `$hidden`** (Potential Data Leak)
2. **`$casts` declares a column not in the DB** (Dead Cast)
3. **DB column exists but is absent from `$fillable`** (Missing Fillable)
4. **Factory type mismatches model `$casts`** (Factory Mismatch)
5. **`$guarded = []` with no `$fillable` defined** (Unguarded Model)

## Installation

You can install the package via composer:

```bash
composer require fr3on/laravel-prism --dev
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="prism-config"
```

## Usage

Simply run the auditor against your application's models:

```bash
php artisan model:audit
```

To integrate with your CI testing pipeline and gate deployments on model drift:

```bash
php artisan model:audit --ci
```

You can also specify particular models to scan:

```bash
php artisan model:audit --model=User
```

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
