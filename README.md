# form-builder

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bytic/form-builder.svg?style=flat-square)](https://packagist.org/packages/bytic/form-builder)
[![Latest Stable Version](https://poser.pugx.org/bytic/form-builder/v/stable)](https://packagist.org/packages/bytic/form-builder)
[![Latest Unstable Version](https://poser.pugx.org/bytic/form-builder/v/unstable)](https://packagist.org/packages/bytic/form-builder)

[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)
[![Tests](https://github.com/bytic/form-builder/actions/workflows/tests.yml/badge.svg)](https://github.com/bytic/form-builder/actions/workflows/tests.yml)
[![SensioLabsInsight](https://img.shields.io/sensiolabs/i/dcfd7d58-32ae-4514-990a-3873ad88ad59.svg?style=flat-square)](https://insight.sensiolabs.com/projects/dcfd7d58-32ae-4514-990a-3873ad88ad59)
[![Quality Score](https://img.shields.io/scrutinizer/g/bytic/form-builder.svg?style=flat-square)](https://scrutinizer-ci.com/g/bytic/form-builder)
[![StyleCI](https://styleci.io/repos/96218443/shield?branch=master)](https://styleci.io/repos/96218443)
[![Total Downloads](https://img.shields.io/packagist/dt/bytic/form-builder.svg?style=flat-square)](https://packagist.org/packages/bytic/form-builder)

Form builder with custom elements for bytic form-builder


## Installation

```bash
composer require bytic/form-builder
```

PHP 8.1 or newer is needed. Register `ByTIC\FormBuilder\FormBuilderServiceProvider` in the application, and run its
migrations.

## Configuration

Copy `config/form-builder.php` to the configuration folder of the application, and list the models that have forms:

```php
'consumers' => [
    'events' => [
        'repository' => Events::class,
        'roles' => ['participant'],
        'fields' => ['participant' => [Text::class, Select::class, Tel::class]],
        'mandatoryFields' => ['participant' => [Text::class]],
    ],
],
```

The record of a consumer implements `ByTIC\FormBuilder\Consumers\Models\Consumer` and uses `ConsumerBehaviour`. Its
repository uses `ConsumersRepositoryTrait`.

## Captcha field

The field type `Recaptcha` needs `bytic/omni-captcha`, which works with reCAPTCHA, reCAPTCHA Enterprise and Cloudflare
Turnstile:

```bash
composer require bytic/omni-captcha
```

It replaces `bytic/google-recaptcha`. Applications that still have `bytic/google-recaptcha` 1.0.0 or 1.0.1 keep the old
field.

## Phone fields in the browser

`resources/assets/js/frontend.js` works with `intl-tel-input` 24 to 29.

### Inspiration
* https://github.com/nails/module-custom-forms
* https://github.com/atk14/CustomForms
* 