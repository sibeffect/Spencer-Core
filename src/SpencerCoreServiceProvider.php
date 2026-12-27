<?php

namespace Sibeffect\SpencerCore;

use Sibeffect\SpencerCore\Commands\SpencerCoreCommand;
use Sibeffect\SpencerCore\Settings\Services\CompanySettings;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class SpencerCoreServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('spencer-core')
            ->hasConfigFile(['spencer-core', 'company'])
            ->hasViews()
            ->hasRoute('web')
            ->hasMigrations([
                'create_spencer_core_table',
                'create_company_settings_table',
                'add_legal_name_and_address_complement_to_company_settings_table',
            ])
            ->hasCommand(SpencerCoreCommand::class);
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(CompanySettings::class);
    }
}
