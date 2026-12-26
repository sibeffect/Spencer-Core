<?php

namespace Sibeffect\SpencerCore\Facades;

use Illuminate\Support\Facades\Facade;
use Sibeffect\SpencerCore\Settings\Services\CompanySettings as CompanySettingsService;

/**
 * @method static mixed get(string $key, mixed $default = null)
 * @method static void set(string $key, mixed $value)
 * @method static array<string, mixed> all()
 * @method static void update(array<string, mixed> $data)
 * @method static string|null getName()
 * @method static string|null getEmail()
 * @method static string|null getLogo()
 *
 * @see CompanySettingsService
 */
class CompanySettings extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CompanySettingsService::class;
    }
}
