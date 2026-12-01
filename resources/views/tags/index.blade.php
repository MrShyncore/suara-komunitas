@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Tag</h1>
        <a href="{{ route('tags.create') }}" class="btn btn-primary">Tambah Tag</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Jumlah Artikel</th>
                <th style="width: 180px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tags as $tag)
                <tr>
                    <td>{{ $tags->firstItem() + $loop->index }}</td>
                    <td>{{ $tag->name }}</td>
                    <td>{{ $tag->articles_count }}</td>
                    <td>
                        <a href="{{ route('tags.edit', $tag) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form action="{{ route('tags.destroy', $tag) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus tag ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada tag.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $tags->links() }}
</div>
@endsection