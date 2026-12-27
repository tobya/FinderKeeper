# A package to retrieve a single copy of a model in a loop. Finder Keepers

[![Latest Version on Packagist](https://img.shields.io/packagist/v/tobya/finderkeeper.svg?style=flat-square)](https://packagist.org/packages/tobya/finderkeeper)
[![Total Downloads](https://img.shields.io/packagist/dt/tobya/finderkeeper.svg?style=flat-square)](https://packagist.org/packages/tobya/finderkeeper)

Often in code you need to assign a model to a list in a loop.  The list may have multiple instance
of the same id/model so you need to avoid making 200 calls to the db when you only need to make 30.  Usually you would 
do this by getting the list first and assigning the models.  This package allows you to call in the loop and ensures
the results are cached so only 30 db calls are made.

## Installation

You can install the package via composer:

```bash
composer require tobya/finderkeeper
```

## Usage

FindKeep is useful for when you are in a scenario where eager loading is not possible.
Perhaps you have retrieved a list from an Api and you wish to attach a realated model 
to it prior to dispaying in a view. 

FindKeep allows you to search for each model but the model will only be fetched from the database once.

There are two ways of achiving this, eager loading and Lazy Loading.


### Eager Loading
```php

$ApiList = api()->GetListOfAddresses();
$ApiIDList = collect($ApiList->addresses)->pluck('PostCodeID');

 // load our house models
 FindKeep::HouseList($ApiIDList);
 
 foreach($ApiList->addresses as $address)
 {
      // this will retrieve the House model that has already been loaded by the list above.
      $address->house = FindKeep::House($address->PostCodeID);
 }
 
 // alternatively 
 
 $ApiList = api()->GetListOfAddresses();
 
 foreach($ApiList->addresses as $address)
 {
      // this will retrieve the House model and any duplicates will be loaded from cache..
      $address->house = FindKeep::House($address->PostCodeID);
 }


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
