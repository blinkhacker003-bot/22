<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    protected $social_links = [
        [
            "key" => "facebook",
            "value" => ""
        ],
        [
            "key" => "viber",
            "value" => ""
        ],
        [
            "key" => "messenger",
            "value" => ""
        ],
        [
            "key" => "instagram",
            "value" => ""
        ],
        [
            "key" => "play_store",
            "value" => ""
        ],
        [
            "key" => "qr",
            "value" => ""
        ],
    ];
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach ($this->social_links as $social_link) {
            SocialLink::create($social_link);
        }
    }
}
