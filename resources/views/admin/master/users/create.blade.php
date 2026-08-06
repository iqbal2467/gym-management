@extends('layouts.admin')
@section('title', 'Tambah User — GYM FIT')
@section('page-title', 'Tambah Pengguna Baru')
@section('breadcrumb')
  <li class="breadcrumb-item">Pengaturan</li>
  <li class="breadcrumb-item"><a href="{{ route('admin.master.users.index') }}">Master User</a></li>
@endsection
@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.master.users.store') }}">
          @csrf
          @include('admin.master.users._form', ['user' => null, 'userRoleIds' => []])
          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-danger"><i class="bi bi-save me-1"></i> Simpan</button>
            <a href="{{ route('admin.master.users.index') }}" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
