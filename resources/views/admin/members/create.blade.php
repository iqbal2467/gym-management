@extends('layouts.admin')
@section('title', 'Daftar Member Baru — GYM FIT')
@section('page-title', 'Daftar Member Baru')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}">Member</a></li>
@endsection

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.members.store') }}">
          @csrf
          @include('admin.members._form', ['member' => null, 'branches' => $branches])
          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-danger"><i class="bi bi-save me-1"></i> Simpan Pendaftaran</button>
            <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
