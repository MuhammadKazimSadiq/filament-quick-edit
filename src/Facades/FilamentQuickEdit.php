<?php

namespace MuhammadKazimSadiq\FilamentQuickEdit\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \MuhammadKazimSadiq\FilamentQuickEdit\FilamentQuickEdit
 */
class FilamentQuickEdit extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \MuhammadKazimSadiq\FilamentQuickEdit\FilamentQuickEdit::class;
    }
}
