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
use Symfony\Component\Process\Process;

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
        $process = new Process([
            'node',
            base_path('scraper.js'),
            $this->url
        ]);

        $process->setTimeout(null);
        $process->run();

        // 🔥 DEBUG
        if (!$process->isSuccessful()) {
            \Log::error("Node failed: " . $process->getErrorOutput());
            return;
        }

        $output = $process->getOutput();

        \Log::info("NODE OUTPUT: " . $output); // 👈 CHECK THIS

        $images = json_decode(trim($output), true);

        if (!$images || !is_array($images)) {
            \Log::error("Invalid JSON from Node: " . $output);
            return;
        }

        $folder = $this->sanitize($this->albumName);

        Storage::makeDirectory("yupoo/{$folder}");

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
            $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
            if (!$ext) $ext = 'jpg';

            $path = "yupoo/{$folder}/img_{$index}.{$ext}";

            // ✅ SKIP IF EXISTS
            if (\Storage::exists($path)) {
                \Log::info("Skipping existing: " . $path);
                return;
            }

            \Log::info("Downloading: " . $url);

            $response = \Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0',
                'Referer' => 'https://wlls10.x.yupoo.com/'
            ])->timeout(60)->get($url);

            if (!$response->successful()) {
                \Log::error("Failed: " . $url);
                return;
            }

            \Storage::put($path, $response->body());

            \Log::info("Saved: " . $path);
        } catch (\Exception $e) {
            \Log::error("Error: " . $url);
        }
    }
    
    protected function sanitize($name)
    {
        return preg_replace('/[^A-Za-z0-9\-]/', '_', $name);
    }

    public function failed(\Throwable $exception)
    {
        \Log::error("Album job failed: " . $this->url);
    }
}
