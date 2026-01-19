<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\SitemapGenerator;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate a sitemap for the website';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Generate sitemap for the entire site
        SitemapGenerator::create('https://getattoo.com')->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap has been generated!');
    }
}
