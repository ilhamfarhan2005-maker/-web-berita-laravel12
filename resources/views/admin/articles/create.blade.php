@extends('admin.layouts.app')

@section('content')
<h1 class="mb-4">Tulis Berita</h1>

<form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.articles.form', ['button' => 'Simpan dan Publikasikan'])
</form>
@endsection
