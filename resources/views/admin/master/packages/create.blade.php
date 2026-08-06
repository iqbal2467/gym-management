@extends('layouts.admin')
@section('title', 'Tambah Paket Membership — GYM FIT')
@section('page-title', 'Tambah Paket Membership Baru')
@section('breadcrumb')
  <li class="breadcrumb-item">Pengaturan</li>
  <li class="breadcrumb-item"><a href="{{ route('admin.master.packages.index') }}">Master Paket</a></li>
@endsection

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.master.packages.store') }}">
          @csrf
          @include('admin.master.packages._form', ['package' => null])
          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-danger"><i class="bi bi-save me-1"></i> Simpan Paket</button>
            <a href="{{ route('admin.master.packages.index') }}" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
