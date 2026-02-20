<?php

namespace App\Data;

use Illuminate\Support\Str;

class DummyPosts
{
    public static function all()
    {
        return collect([
            [
                'id' => 1,
                'slug' => 'jasa-fotografi-sport-depok',
                'title' => 'Jasa Fotografi Sport Depok',
                'thumbnail' => 'images/polo-thumb.webp',
                'content' => 'Kami menyediakan jasa fotografer untuk wilayah Depok. Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta saepe nisi aperiam dolor debitis facere mollitia eum quam neque ex labore magni, ab exercitationem iure?'
            ],

            [
                'id' => 2,
                'slug' => 'jasa-fotografi-sport-jakarta',
                'title' => 'Jasa Fotografi Sport Jakarta',
                'thumbnail' => 'images/combat-thumb.webp',
                'content' => 'Kami menyediakan jasa fotografer untuk wilayah Jakarta. Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta saepe nisi aperiam dolor debitis facere mollitia eum quam neque ex labore magni, ab exercitationem iure?'

            ],
            [
                'id' => 3,
                'slug' => 'jasa-fotografi-sport-bekasi',
                'title' => 'Jasa Fotografi Sport Bekasi',
                'thumbnail' => 'images/combat-thumb.webp',
                'content' => 'Kami menyediakan jasa fotografer untuk wilayah Bekasi. Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta saepe nisi aperiam dolor debitis facere mollitia eum quam neque ex labore magni, ab exercitationem iure?'

            ]
        ]);
    }
}
