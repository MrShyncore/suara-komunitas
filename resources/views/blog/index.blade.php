@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-3">Suara Komunitas</h1>

    <form method="GET" action="{{ route('blog.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}"
                   class="form-control" placeholder="Cari judul artikel...">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="tag" class="form-select">
                <option value="">Semua tag</option>
                @foreach ($tags as $tag)
                    <option value="{{ $tag->slug }}" @selected(request('tag') === $tag->slug)>
                        {{ $tag->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </form>

    <div class="row g-3">
        @forelse ($articles as $article)
            <div class="col-md-4">
                <div class="card h-100">
                    @if ($article->cover_image)
                        <img src="{{ asset('storage/' . $article->cover_image) }}"
                             class="card-img-top" alt="" style="height: 180px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">{{ $article->category->name }}</span>
                        <h2 class="h5 card-title">
                            <a href="{{ route('blog.show', $article) }}" class="text-decoration-none">
                                {{ $article->title }}
                            </a>
                        </h2>
                        <p class="card-text text-muted">
                            {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}
                        </p>
                    </div>
                    <div class="card-footer small text-muted">
                        {{ $article->user->name }} &middot; {{ $article->published_at?->format('d M Y') }}
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada artikel yang cocok.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $articles->links() }}</div>
</div>
@endsection