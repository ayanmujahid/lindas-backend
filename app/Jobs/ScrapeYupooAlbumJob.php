<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ScrapeYupooAlbumJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $url;
    protected $albumName;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($url, $albumName)
    {
        $this->url = $url;
        $this->albumName = $albumName;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
{
    $command = "node scraper.js " . escapeshellarg($this->url);

    $output = shell_exec($command);

    $images = json_decode($output, true);

    if (!$images) {
        \Log::error("No images from Puppeteer: " . $this->url);
        return;
    }

    $folder = $this->sanitize($this->albumName);

    \Storage::makeDirectory("yupoo/{$folder}");

    foreach ($images as $index => $imgUrl) {

        if (!str_starts_with($imgUrl, 'http')) {
            $imgUrl = 'https:' . $imgUrl;
        }

        $this->download($imgUrl, $folder, $index);
    }
}

    protected function download($url, $folder, $index)
    {
        try {
            $res = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0'
            ])->get($url);

            if ($res->successful()) {

                $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);

                if (!$ext) $ext = 'jpg';

                Storage::put(
                    "yupoo/{$folder}/img_{$index}.{$ext}",
                    $res->body()
                );
            }
        } catch (\Exception $e) {
            \Log::error("Download failed: " . $url);
        }
    }

    protected function sanitize($name)
    {
        return preg_replace('/[^A-Za-z0-9\-]/', '_', $name);
    }
}
