@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-3">Tulis Artikel</h1>
    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('articles._form')
    </form>
</div>
@endsection