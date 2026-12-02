<?php

namespace TikTok\Driver;

use Symfony\Component\HttpClient\HttpClient;

/**
 * Uses the public tikwm.com API (snaptik.app now hides its endpoint behind a JS challenge).
 *
 * handle()    -> direct URL of the video (no watermark) or, for photo posts, of the first image
 * handleAll() -> every media of the post (all the photos of a slideshow)
 *
 * @implements DriverInterface<string|false>
 */
class TikwmDriver implements DriverInterface
{
    public const API_URL = 'https://www.tikwm.com/api/';

    public function handle(string $url)
    {
        $items = $this->handleAll($url);

        return empty($items) ? false : $items[0]['url'];
    }

    /**
     * @return array<int, array{url: string, type: string}>
     */
    public function handleAll(string $url): array
    {
        $data = $this->fetch($url);
        if ($data === null) {
            return [];
        }

        // Photo post (slideshow): "play" is only the audio track
        if (!empty($data['images']) && is_array($data['images'])) {
            return array_map(fn ($image) => ['url' => $image, 'type' => 'image'], array_values($data['images']));
        }

        foreach (['play', 'hdplay', 'wmplay'] as $key) {
            if (!empty($data[$key])) {
                return [['url' => $data[$key], 'type' => 'video']];
            }
        }

        return [];
    }

    private function fetch(string $url): ?array
    {
        try {
            $response = HttpClient::create(['timeout' => 20])->request('POST', self::API_URL, [
                'headers' => [
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
                ],
                'body' => ['url' => $url, 'hd' => 1],
            ]);
            $data = $response->toArray(false);
        } catch (\Throwable $e) {
            return null;
        }

        if (($data['code'] ?? -1) !== 0 || empty($data['data']) || !is_array($data['data'])) {
            return null;
        }

        return $data['data'];
    }
}
