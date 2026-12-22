<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Document;
use App\Models\Flayer;
use App\Models\Page;
use App\Models\PpidPelaksana;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

#[Signature('sitemap:generate')]
#[Description('Command description')]
class GenerateSitemap extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $sitemap = Sitemap::create();

        $this->addStaticPages($sitemap);
        $this->addPages($sitemap);
        $this->addArticles($sitemap);
        $this->addDocuments($sitemap);
        $this->addFlayers($sitemap);
        $this->addPpidPelaksana($sitemap);

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap generated successfully at public/sitemap.xml');
    }

    /**
     * Halaman statis yang selalu ada
     */
    private function addStaticPages(Sitemap $sitemap): void
    {
        $staticRoutes = ['/', '/flayer', '/dokumen','/ppid-pelaksana','/lacak-permintaan'];

        foreach ($staticRoutes as $route) {
            $sitemap->add(
                Url::create($route)
                    ->setPriority(1.0)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            );
        }
    }

    /**
     * Pages: content_type editor | pdf | editor_pdf
     * Gunakan cursor() untuk hemat memori
     */
    private function addPages(Sitemap $sitemap): void
    {
        Page::cursor()->each(function (Page $page) use ($sitemap) {
            $sitemap->add(
                Url::create("/{$page->slug}")
                    ->setLastModificationDate($page->updated_at)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                    ->setPriority(0.7)
            );
        });
    }

    /**
     * Articles: hanya yang sudah published
     */
    private function addArticles(Sitemap $sitemap): void
    {
        Article::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->cursor()
            ->each(function (Article $article) use ($sitemap) {
                $sitemap->add(
                    Url::create("/artikel/{$article->slug}")
                        ->setLastModificationDate($article->updated_at)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                        ->setPriority(0.8)
                );
            });
    }
    
}
