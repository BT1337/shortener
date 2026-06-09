<?php

namespace App\Http\Controllers;

use App\Models\Link;


class RedirectController extends Controller
{
    public function redirect(string $code)
    {
        $link = Link::where('code', $code)->firstOrFail();
        $link->increment('clicks');

        return redirect($link->url, 302);
    }
}
