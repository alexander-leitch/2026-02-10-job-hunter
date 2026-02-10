<?php

namespace App\Console\Commands;

use App\Services\JobScraperService;
use Illuminate\Console\Command;

class ScrapeJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:scrape-jobs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scrape job boards for new opportunities matching your skills';

    /**
     * Execute the console command.
     */
    public function handle(JobScraperService $scraper)
    {
        $this->info('Starting job scan...');
        $scraper->scrape();
        $this->info('Job scan completed successfully!');
    }
}
