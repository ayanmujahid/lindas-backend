<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;

class ScrapeYupooPageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $page;
    protected $baseUrl = "https://wlls10.x.yupoo.com";

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($page)
    {
        //
        $this->page = $page;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $url = $this->baseUrl . "/albums?tab=gallery&page={$this->page}";

        $response = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0'
        ])->get($url);

        if (!$response->successful()) return;

        $crawler = new Crawler($response->body());

        $crawler->filter('.album__main')->each(function ($node) {

            $albumLink = $node->filter('a')->attr('href');
            $albumName = trim($node->filter('.album__title')->text());

            ScrapeYupooAlbumJob::dispatch(
                "https://wlls10.x.yupoo.com" . $albumLink,
                $albumName
            )->delay(now()->addSeconds(rand(5, 15)));
        });
    }
}
