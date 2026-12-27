# A package to retrieve a single copy of a model in a loop. Finder Keepers

[![Latest Version on Packagist](https://img.shields.io/packagist/v/tobya/finderkeeper.svg?style=flat-square)](https://packagist.org/packages/tobya/finderkeeper)
[![Total Downloads](https://img.shields.io/packagist/dt/tobya/finderkeeper.svg?style=flat-square)](https://packagist.org/packages/tobya/finderkeeper)

Often in code you need to assign a model to a list in a loop.  The list may have multiple instance
of the same id/model so you need to avoid making 200 calls to the db when you only need to make 30.  Usually you would 
do this by getting the list first and assigning the models.  This package allows you to call in the loop and ensures
the results are cached so only 30 db calls are made.

## Support us

[<img src="https://github-ads.s3.eu-central-1.amazonaws.com/FinderKeeper.jpg?t=1" width="419px" />](https://spatie.be/github-ad-click/FinderKeeper)

We invest a lot of resources into creating [best in class open source packages](https://spatie.be/open-source). You can support us by [buying one of our paid products](https://spatie.be/open-source/support-us).

We highly appreciate you sending us a postcard from your hometown, mentioning which of our package(s) you are using. You'll find our address on [our contact page](https://spatie.be/about-us). We publish all received postcards on [our virtual postcard wall](https://spatie.be/open-source/postcards).

## Installation

You can install the package via composer:

```bash
composer require tobya/finderkeeper
```

You can publish and run the migrations with:

```bash
php artisan vendor:publish --tag="finderkeeper-migrations"
php artisan migrate
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="finderkeeper-config"
```

This is the contents of the published config file:

```php
return [
];
```

Optionally, you can publish the views using

```bash
php artisan vendor:publish --tag="finderkeeper-views"
```

## Usage

```php
$finderKeeper = new Tobya\FinderKeeper();
echo $finderKeeper->echoPhrase('Hello, Tobya!');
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

- [Toby Allen](https://github.com/tobya)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
