<?php

namespace App\inc\Helper;

class SanitizeHelper
{
    /**
     * @param int[] $ids
     * @return int[]
     */
    public function sanitizeIds(array $ids): array
    {
        return array_values(array_unique(array_filter(array_map('intval', $ids))));
    }
}