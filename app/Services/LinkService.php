<?php

namespace App\Services;

use App\Models\Link;
use Illuminate\Support\Str;

class LinkService
{
    public function generateLink(string $url): string
    {
        do {
            $code = Str::random(6);
        } while (Link::where('code', $code)->exists());

        return $code;
    }

    public function findOrCreateLink(string $url): Link
    {

        return Link::firstOrCreate(
            ['url' => $url],
            ['code' => $this->generateLink($url)]
        );
    }
}
