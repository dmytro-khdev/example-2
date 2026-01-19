<?php

namespace Database\Factories\Content;

use App\Models\Content\ContentText;
use App\Models\Content\ContentVideo;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContentVideoFactory extends Factory
{
    protected $model = ContentVideo::class;

    public function definition()
    {
        return [
            'type' => 'youtube',
            'url' => 'https://www.youtube.com/embed/3SinWd80yFY?si=rof1jxlH4j5DUdrI',
            'sort' => 0,
        ];
    }
}
