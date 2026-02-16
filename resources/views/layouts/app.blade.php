<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $meta['title'] ?? 'PDF Tools Platform' }}</title>
    <meta name="description" content="{{ $meta['description'] ?? 'All-in-one PDF SaaS platform' }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
<header class="sticky top-0 z-50 border-b border-slate-200 bg-white/90 backdrop-blur">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3" x-data="{open:false}">
        <a href="/" class="text-xl font-bold">PDFMaster</a>
        <div class="flex items-center gap-6">
            <a href="/" class="hover:text-blue-600">Home</a>
            <div class="relative">
                <button class="hover:text-blue-600" @click="open=!open">Tools ▼</button>
                <div x-show="open" @click.outside="open=false" class="absolute right-0 mt-2 w-64 rounded-lg border bg-white p-2 shadow">
                    @foreach(config('tools.definitions') as $tool)
                        <a class="block rounded px-3 py-2 hover:bg-slate-100" href="/{{ $tool['slug'] }}">{{ $tool['tool_name'] }}</a>
                    @endforeach
                </div>
            </div>
            <a href="/blog" class="hover:text-blue-600">Blog</a>
        </div>
    </nav>
</header>

<main class="mx-auto max-w-7xl px-4 py-8">
    @yield('content')
</main>
</body>
</html>
