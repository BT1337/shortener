<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Http\Resources\LinkResource;
use App\Http\Resources\LinkStatsResource;
use App\Models\Link;
use App\Services\LinkService;


class LinkController extends Controller
{
    public function store(StoreLinkRequest $request, LinkService $service)
    {
        $link = $service->findOrCreateLink($request->url);

        return LinkResource::make($link)->resolve();
    }

    public function stats(string $code)
    {
        $link = Link::where('code', $code)->firstOrFail();

        return LinkStatsResource::make($link)->resolve();
    }
}
