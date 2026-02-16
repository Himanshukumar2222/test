<?php

namespace App\Http\Controllers;

use App\Services\ToolPageFactory;
use Illuminate\Support\Facades\Cache;

class ToolController
{
    public function show(string $slug, ToolPageFactory $factory)
    {
        $tool = collect(config('tools.definitions'))->firstWhere('slug', $slug);
        abort_unless($tool, 404);

        $page = Cache::remember("tool-page:$slug", now()->addMinutes(30), fn () => $factory->build($tool));

        return view('tools.show', compact('tool', 'page'));
    }
}
