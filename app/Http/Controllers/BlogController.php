<?php

namespace App\Http\Controllers;

class BlogController
{
    public function index()
    {
        return view('blog.index', ['posts' => $this->posts()]);
    }

    public function show(string $slug)
    {
        $post = collect($this->posts())->firstWhere('slug', $slug);
        abort_unless($post, 404);

        return view('blog.show', compact('post'));
    }

    private function posts(): array
    {
        return [
            ['slug' => 'best-ways-to-compress-pdf', 'title' => 'Best Ways to Compress PDF', 'tool_slug' => 'compress-pdf'],
            ['slug' => 'how-to-merge-pdf-online', 'title' => 'How to Merge PDF Online', 'tool_slug' => 'merge-pdf'],
        ];
    }
}
