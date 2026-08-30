<?php

namespace App\inc;

class OptionsManager
{
    public static function get_link($option_key)
    {
        $id = get_option($option_key);
        return $id ? get_permalink($id) : false;
    }
}