# Core package for the Spencer ecosystem

[![Latest Version on Packagist](https://img.shields.io/packagist/v/sibeffect/spencer-core.svg?style=flat-square)](https://packagist.org/packages/sibeffect/spencer-core)
[![GitHub Tests Action Status](https://github.com/sibeffect/Spencer-Core/actions/workflows/run-tests.yml/badge.svg)](https://github.com/sibeffect/Spencer-Core/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://github.com/sibeffect/Spencer-Core/actions/workflows/fix-php-code-style-issues.yml/badge.svg)](https://github.com/sibeffect/Spencer-Core/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/sibeffect/spencer-core.svg?style=flat-square)](https://packagist.org/packages/sibeffect/spencer-core)

This is where your description should go. Limit it to a paragraph or two. Consider adding a small example.

## Support us

[<img src="https://spatie.be/github-ad-image/spencer-core.jpg" width="419px" />](https://spatie.be/github-ad-click/spencer-core)

We invest a lot of resources into creating [best in class open source packages](https://spatie.be/open-source). You can support us by [buying one of our paid products](https://spatie.be/open-source/support-us).

We highly appreciate you sending us a postcard from your hometown, mentioning which of our package(s) you are using. You'll find our address on [our contact page](https://spatie.be/about-us). We publish all received postcards on [our virtual postcard wall](https://spatie.be/open-source/postcards).

## Installation

You can install the package via composer:

```bash
composer require sibeffect/spencer-core
```

You can publish and run the migrations with:

```bash
php artisan vendor:publish --tag="spencer-core-migrations"
php artisan migrate
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="spencer-core-config"
```

This is the contents of the published config file:

```php
return [
];
```

Optionally, you can publish the views using

```bash
php artisan vendor:publish --tag="spencer-core-views"
```

## Usage

```php
$spencerCore = new Sibeffect\SpencerCore\SpencerCore();
echo $spencerCore->echoPhrase('Hello, Sibeffect!');
```

### Contact form

Configure the mailer in the `.env` of your project. Messages are sent from and to `MAIL_FROM_ADDRESS`, with the visitor's address as reply-to.

Display the form in any Blade view:

```blade
<x-spencer-core::contact-form />
```

To customize the form (including the subject choices) and the email, publish the views to `resources/views/vendor/spencer-core`:

```bash
php artisan vendor:publish --tag="spencer-core-views"
```

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Sibeffect](https://github.com/sibeffect)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
