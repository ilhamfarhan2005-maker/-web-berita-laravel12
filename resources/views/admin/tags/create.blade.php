@extends('admin.layouts.app')
@section('content')<h1 class="h3">Tambah Tag</h1><div class="card"><div class="card-body"><form method="POST" action="{{ route('tags.store') }}">@csrf<label class="form-label">Nama Tag</label><input class="form-control mb-3" name="name" required><button class="btn btn-primary">Simpan</button></form></div></div>@endsection
