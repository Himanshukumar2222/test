@extends('layouts.app')

@section('content')
<h1 class="mb-4 text-3xl font-bold">Blog</h1>
<div class="space-y-3">
    @foreach($posts as $post)
        <a class="block rounded border bg-white p-4 hover:border-blue-500" href="{{ route('blog.show', $post['slug']) }}">{{ $post['title'] }}</a>
    @endforeach
</div>
@endsection
