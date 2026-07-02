<?php

namespace App\controller;

class videosController
{
    public function index()
    {
        $videos  = get_posts([
            'post_type'      => 'mo_video',
            'posts_per_page' => -1,
        ]);

        return $videos;
    }
}