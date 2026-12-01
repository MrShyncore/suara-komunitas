@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-3">Tambah Kategori</h1>
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        @include('categories._form')
    </form>
</div>
@endsection