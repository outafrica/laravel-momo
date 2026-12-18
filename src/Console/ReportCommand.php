<?php

namespace Outafrica\Momo\Console;

use Illuminate\Console\Command;
use Outafrica\Momo\Momo;

/**
 * Lists the data entries not checked against their source for over a year. For developers: it
 * never fails, so CI can print it on every run.
 */
class ReportCommand extends Command
{
    protected $signature = 'momo:report {--today= : The day to measure from, YYYY-MM-DD; today if left out}';

    protected $description = "List Laravel Momo's data entries not checked against their source for over a year";

    public function handle(Momo $momo): int
    {
        $today = $this->option('today');
        $stale = $momo->stale(is_string($today) ? $today : null);
        if ($stale === []) {
            $this->info('Every entry was checked against its source within the last year.');

            return self::SUCCESS;
        }
        $this->warn(count($stale).' entries were last checked over a year ago. Check them against their source in docs/data-sources.md:');
        $this->table(['Service', 'Journey', 'Last checked'], $stale);

        return self::SUCCESS;
    }
}
