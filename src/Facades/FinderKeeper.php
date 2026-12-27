<?php

namespace Tobya\FinderKeeper\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Tobya\FinderKeeper\FinderKeeper
 */
class FinderKeeper extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Tobya\FinderKeeper\FinderKeeper::class;
    }
}
