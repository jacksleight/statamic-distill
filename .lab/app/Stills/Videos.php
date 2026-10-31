<?php

namespace App\Stills;

use JackSleight\StatamicDistill\Stills\Still;

class Videos extends Still
{
    public function apply($query, $values)
    {
        $query->path('builder.*')->type('set:video');

        if ($provider = $values['provider'] ?? null) {
            $query->where('url', 'like', "%{$provider}%");
        }
    }
}
