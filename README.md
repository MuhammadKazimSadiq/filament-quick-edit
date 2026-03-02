# Filament Quick Edit

[![Latest Version on Packagist](https://img.shields.io/packagist/v/muhammadkazimsadiq/filament-quick-edit.svg?style=flat-square)](https://packagist.org/packages/muhammadkazimsadiq/filament-quick-edit)
[![Total Downloads](https://img.shields.io/packagist/dt/muhammadkazimsadiq/filament-quick-edit.svg?style=flat-square)](https://packagist.org/packages/muhammadkazimsadiq/filament-quick-edit)

Filament plugin to help users quickly add or edit records using modals by dynamically filtering the actual resource form fields. Sometimes forms are very long; this plugin lets you take a subset of the fields for quick actions.

## Installation

You can install the package via composer:

```bash
composer require muhammadkazimsadiq/filament-quick-edit
```

You can publish the translation files using:

```bash
php artisan vendor:publish --tag="filament-quick-edit-translations"
```

## Usage

You can use the `QuickAddAction` in your page headers or table header actions, and the `QuickEditAction` in your table row actions.

The plugin provides three dedicated modifier methods:
- `->selectFields(array $fields)`: Only keep the specified fields in the quick form.
- `->excludeFields(array $fields)`: Exclude the specified fields from the quick form.
- `->onlyRequiredFields(bool $condition = true)`: Automatically extract only the fields marked as required in the resource.

### Quick Edit Action

Use `QuickEditAction::make()` inside a Filament Table to quickly edit a record with limited fields:

```php
use MuhammadKazimSadiq\FilamentQuickEdit\Actions\QuickEditAction;

public function table(Table $table): Table
{
    return $table
        ->columns([
            // ...
        ])
        ->actions([
            QuickEditAction::make()
                ->selectFields(['name', 'description']),
                
            // Or only required fields:
            // QuickEditAction::make()->onlyRequiredFields(),
        ]);
}
```

### Quick Add Action

Use `QuickAddAction::make()` in a Filament Page header action or a Table header action to quickly add a new record using the modal:

```php
use MuhammadKazimSadiq\FilamentQuickEdit\Actions\QuickAddAction;

protected function getHeaderActions(): array
{
    return [
        QuickAddAction::make()
            ->onlyRequiredFields()
            ->excludeFields(['status']),
    ];
}
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](.github/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](.github/SECURITY.md) on how to report security vulnerabilities.

## Credits

- [Muhammad Kazim](https://github.com/MuhammadKazimSadiq)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
