@extends('layouts.app')

@section('content')
<div class="container mt-5">
  <h3>Tambah Pendeta Baru</h3>
  <form action="{{ route('admin.store_pendeta') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Nama Pendeta</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
  </form>
</div>
@endsection
