<?php

use App\Models\Post;

return [
    'feeds' => [
        'main' => [
            'items' => [Post::class, 'getFeedItems'],
            'url' => '/rss.xml',
            'title' => 'Willy Arif Avines — Blog',
            'description' => 'Technical notes on Laravel, web engineering, and UMKM digitalization.',
            'language' => 'id-ID',
            'image' => '',
            'format' => 'rss',
            'view' => 'feed::rss',
            'type' => '',
            'contentType' => '',
        ],
    ],
];
