@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <h1 class="text-4xl font-bold">Enterprise PDF Platform</h1>
    <form method="GET" action="{{ route('search.tools') }}" class="flex gap-2">
        <input name="q" placeholder="Search tool intent (e.g. reduce pdf size)" class="w-full rounded border px-3 py-2">
        <button class="rounded bg-blue-600 px-4 py-2 text-white">Find Tool</button>
    </form>
</div>
@endsection
