@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-3">Ubah Tag</h1>
    <form action="{{ route('tags.update', $tag) }}" method="POST">
        @csrf
        @method('PUT')
        @include('tags._form')
    </form>
</div>
@endsection