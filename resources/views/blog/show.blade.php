@extends('layouts.app')

@section('content')
<article class="prose max-w-none">
    <h1>{{ $post['title'] }}</h1>
    <p>This article links readers to a relevant tool experience.</p>
    <a href="/{{ $post['tool_slug'] }}" class="text-blue-600">Go to related tool</a>
</article>
@endsection
