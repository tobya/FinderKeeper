<?php

namespace Tobya\FinderKeeper\Commands;

use Illuminate\Console\Command;

class FinderKeeperCommand extends Command
{
    public $signature = 'finderkeeper';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
