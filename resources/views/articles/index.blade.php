@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Artikel</h1>
        <a href="{{ route('articles.create') }}" class="btn btn-primary">Tulis Artikel</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Status</th>
                <th>Komentar</th>
                <th style="width: 180px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($articles as $article)
                <tr>
                    <td>{{ $articles->firstItem() + $loop->index }}</td>
                    <td>
                        @if ($article->cover_image)
                            <img src="{{ asset('storage/' . $article->cover_image) }}"
                                alt="" style="height: 40px;" class="me-2 rounded">
                        @endif
                        {{ $article->title }}
                    </td>
                    <td>{{ $article->category->name }}</td>
                    <td>{{ $article->user->name }}</td>
                    <td>
                        @if ($article->status === 'published')
                            <span class="badge bg-success">Published</span>
                        @else
                            <span class="badge bg-secondary">Draft</span>
                        @endif
                    </td>
                    <td>{{ $article->comments_count }}</td>
                    <td>
                        @can('update', $article)
                            <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-warning">Ubah</a>
                        @endcan
                        @can('delete', $article)
                            <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada artikel.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $articles->links() }}
</div>
@endsection