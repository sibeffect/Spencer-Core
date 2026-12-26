<?php

namespace Sibeffect\SpencerCore\Facades;

use Illuminate\Support\Facades\Facade;
use Sibeffect\SpencerCore\SpencerCore;

/**
 * @see SpencerCore
 */
class Spencer extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SpencerCore::class;
    }
}
