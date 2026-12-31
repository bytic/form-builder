# Changelog
All notable changes to this project will be documented in this file, in reverse chronological order by release.


## 2.1.0 - Unreleased

### Added

- Support for `giggsey/libphonenumber-for-php` 9, next to 8.13.
- The captcha field works with `bytic/omni-captcha`. With `bytic/google-recaptcha` 1.0.0 or 1.0.1 nothing changes.
- `resources/assets/js/frontend.js` works with `intl-tel-input` 24 to 29.
- English labels for the visibility of a field.
- Tests on GitHub Actions, for PHP 8.3 to 8.5 and Symfony 6.4 to 8.

### Changed

- composer.json names PHP 8.1, which `bytic/actions` already needed, and the bytic packages that the code uses directly.

### Fixed

- The captcha field crashed with `bytic/google-recaptcha` 1.0.2 and newer.
- `getFormFields()` of a model with default field types crashed when the model had no fields yet.
- The form designer crashed for a consumer without `roles` in its configuration.
- The listing flags of a field were saved only when the form also had filter flags.
- `DuplicateForm::withTenant()` did not change the tenant type of the copy.
- The country field had the phone icon.
- The English labels of the fields were in Romanian.
- A deprecation notice on PHP 8.4.
