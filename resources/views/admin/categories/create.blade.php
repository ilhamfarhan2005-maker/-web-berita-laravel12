@extends('admin.layouts.app')
@section('content')<h1 class="h3">Tambah Kategori</h1><div class="card"><div class="card-body"><form method="POST" action="{{ route('categories.store') }}">@csrf<label class="form-label">Nama Kategori</label><input class="form-control mb-3" name="name" required><button class="btn btn-primary">Simpan</button></form></div></div>@endsection
