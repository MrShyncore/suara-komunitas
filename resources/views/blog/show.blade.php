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
    <hr>
    <h2 class="h5 mb-3">Komentar ({{ $article->comments->count() }})</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @auth
        <form action="{{ route('comments.store', $article) }}" method="POST" class="mb-4">
            @csrf
            <textarea name="body" rows="3"
                    class="form-control @error('body') is-invalid @enderror"
                    placeholder="Tulis komentar...">{{ old('body') }}</textarea>
            @error('body')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <button type="submit" class="btn btn-primary mt-2">Kirim</button>
        </form>
    @else
        <p class="text-muted">
            <a href="{{ route('login') }}">Login</a> untuk menulis komentar.
        </p>
    @endauth

    @forelse ($article->comments->sortByDesc('created_at') as $comment)
        <div class="border rounded p-3 mb-2">
            <div class="d-flex justify-content-between">
                <strong>{{ $comment->user->name }}</strong>
                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
            </div>
            <div>{!! nl2br(e($comment->body)) !!}</div>
            @can('delete', $comment)
                <form action="{{ route('comments.destroy', $comment) }}" method="POST"
                    onsubmit="return confirm('Hapus komentar ini?')" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            @endcan
        </div>
    @empty
        <p class="text-muted">Belum ada komentar.</p>
    @endforelse
</div>
@endsection