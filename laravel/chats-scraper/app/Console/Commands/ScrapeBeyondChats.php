<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;
use App\Models\Article;

class ScrapeBeyondChats extends Command
{
    protected $signature = 'scrape:beyondchats';

    protected $description = 'Scrape 5 oldest articles from BeyondChats blogs';

    public function handle()
    {
        $response = Http::get('https://beyondchats.com/blogs/');

        if ($response->failed()) {
            $this->error('Failed to fetch blogs page');
            return Command::FAILURE;
        }

        $crawler = new Crawler($response->body());

        $articles = $crawler->filter('article')->slice(-5);

        if ($articles->count() === 0) {
            $this->error('No articles found. HTML structure may have changed.');
            return Command::FAILURE;
        }

        $articles->each(function ($node) {
            $title = $node->filter('h2, h3')->count()
                ? trim($node->filter('h2, h3')->text())
                : 'No title';

            $url = $node->filter('a')->count()
                ? $node->filter('a')->attr('href')
                : null;

            $excerpt = $node->filter('p')->count()
                ? trim($node->filter('p')->text())
                : null;

            if (!$url) {
                return;
            }

            Article::updateOrCreate(
                ['url' => $url],
                [
                    'title' => $title,
                    'excerpt' => $excerpt
                ]
            );
        });

        $this->info('5 oldest BeyondChats articles scraped successfully!');
        return Command::SUCCESS;
    }

}
