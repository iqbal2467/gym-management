@extends('layouts.admin')
@section('title', 'Tambah Role — GYM FIT')
@section('page-title', 'Tambah Role Baru')
@section('breadcrumb')
  <li class="breadcrumb-item">Pengaturan</li>
  <li class="breadcrumb-item"><a href="{{ route('admin.master.roles.index') }}">Master Role</a></li>
@endsection

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.master.roles.store') }}">
          @csrf
          @include('admin.master.roles._form', ['role' => null])
          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-danger"><i class="bi bi-save me-1"></i> Simpan</button>
            <a href="{{ route('admin.master.roles.index') }}" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
