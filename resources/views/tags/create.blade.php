@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-3">Tambah Tag</h1>
    <form action="{{ route('tags.store') }}" method="POST">
        @csrf
        @include('tags._form')
    </form>
</div>
@endsection