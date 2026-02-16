@extends('layouts.app', ['meta' => $page['seo']])

@section('content')
<x-tool-hero :title="$page['hero']['title']" :description="$page['hero']['description']" />

<form action="{{ route('tools.upload', ['slug' => $tool['slug']]) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-3">
    @csrf
    <x-upload-box />
    <x-progress-bar :progress="0" />
    <button class="rounded bg-blue-600 px-4 py-2 text-white">Process File</button>
</form>

<x-download-card message="Secure download link is generated after processing." />
<x-faq-section :faq="$tool['faq']" />

<script type="application/ld+json">{!! json_encode($page['faq_schema']) !!}</script>
@endsection
