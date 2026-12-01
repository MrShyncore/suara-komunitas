@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-3">Ubah Kategori</h1>
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        @include('categories._form')
    </form>
</div>
@endsection