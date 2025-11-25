<?php

namespace App\inc\Repository;

class OptionRepository
{
    public function save(array $data): void
    {
        foreach ($data as $key => $value) {
            if (isset($value['status']))
            {
                if ($value['status'])  $value =  $value['template'];
                else $value =  '';
            }
            update_option($key, $value);
        }
    }

    public function get(string $key, $default = ''): string
    {
        return get_option($key, $default);
    }
}