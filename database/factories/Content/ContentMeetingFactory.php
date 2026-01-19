<?php

namespace Database\Factories\Content;

use App\Models\Content\ContentMeeting;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ContentMeetingFactory extends Factory
{
    protected $model = ContentMeeting::class;

    public function definition()
    {
        return [
            'sort' => 0,
            'start_at' => Carbon::now()->addDays(5)->format('Y-m-d H:i:s'),
            'finish_at' => Carbon::now()->addDays(5)->addMinutes(40)->format('Y-m-d H:i:s'),
        ];
    }
}
