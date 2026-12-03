@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 800px;">
    <a href="{{ route('blog.index') }}" class="text-decoration-none">&larr; Kembali</a>

    <h1 class="h2 mt-3">{{ $article->title }}</h1>
    <p class="text-muted">
        {{ $article->user->name }} &middot; {{ $article->published_at?->format('d M Y') }}
        &middot; <span class="badge bg-primary">{{ $article->category->name }}</span>
        @foreach ($article->tags as $tag)
            <span class="badge bg-secondary">{{ $tag->name }}</span>
        @endforeach
    </p>

    @if ($article->cover_image)
        <img src="{{ asset('storage/' . $article->cover_image) }}"
             class="img-fluid rounded mb-3" alt="">
    @endif

    <div class="mb-5">{!! nl2br(e($article->content)) !!}</div>

    {{-- Bagian komentar dikerjakan di fitur-komentar --}}
</div>
@endsection