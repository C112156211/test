<?php

namespace App\Services;

class AppleMusic
{
    /**
     * 模擬從 Apple Music API 取得 Podcast 資訊。
     */
    public function findPodcast(string $id): array
    {
        return [
            'id' => $id,
            'title' => 'Sample Podcast',
            'author' => 'Apple Music',
            'description' => 'This is a sample podcast fetched from Apple Music.',
            'episodes' => [
                ['title' => 'Episode 1', 'duration' => '30:00'],
                ['title' => 'Episode 2', 'duration' => '25:00'],
            ],
        ];
    }
}