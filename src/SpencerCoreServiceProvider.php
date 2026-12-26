<?php

namespace Sibeffect\SpencerCore;

use Sibeffect\SpencerCore\Commands\SpencerCoreCommand;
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
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_spencer_core_table')
            ->hasCommand(SpencerCoreCommand::class);
    }
}
