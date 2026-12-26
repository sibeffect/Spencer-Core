<?php

namespace Sibeffect\SpencerCore\Commands;

use Illuminate\Console\Command;

class SpencerCoreCommand extends Command
{
    public $signature = 'spencer-core';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
