@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-3">Ubah Artikel</h1>
    <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('articles._form')
    </form>
</div>
@endsection