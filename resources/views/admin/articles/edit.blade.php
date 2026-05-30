@extends('admin.layouts.app')
@section('content')<h1 class="h3 mb-3">Edit Berita</h1><div class="card shadow-sm"><div class="card-body"><form action="{{ route('articles.update',$article) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')@include('admin.articles.form',['button'=>'Perbarui Berita'])</form></div></div>@endsection
