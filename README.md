<img src="https://i.imgur.com/OyY198O.png" width="200px" align="right">

# TikTok Downloader

Project created form [this](https://github.com/gingteam/tiktok-downloader)

## Installation

```bash
composer require vinciraia99/tiktok:dev-main
```


> `SnaptikDriver` no longer works: snaptik.app moved its API behind a JS challenge. Use `TikwmDriver`.

## Usage

```php
<?php

use TikTok\Driver\TikwmDriver;
use TikTok\VideoDownloader;

require __DIR__.'/vendor/autoload.php';

$tiktok = new VideoDownloader(new TikwmDriver());

// video URL (or first photo for photo posts)
echo $tiktok->get('https://www.tiktok.com/@philandmore/video/6805867805452324102');

// every media of the post: [['url' => ..., 'type' => 'video'|'image'], ...]
print_r($tiktok->getAll('https://www.tiktok.com/@user/photo/1234567890123456789'));
```
