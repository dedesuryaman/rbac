@extends('layouts.app')

@section('content')


<section class="content-header">

        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Role Management</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
              <li class="breadcrumb-item active">Tambah Role</li>
            </ol>
          </div>

      </div><!-- /.container-fluid -->
    </section>
<div class="row justify-content-center">
        <div class="col-md-6">

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Tambah Role</h3>
    </div>

    <form method="POST" action="{{ route('roles.store') }}">
        @csrf

        <div class="card-body">

            {{-- ROLE NAME --}}
            <div class="form-group">
                <label>Nama Role</label>
                <input type="text" name="name"
                       class="form-control"
                       placeholder="contoh: admin-opd"
                       required>
            </div>

            <hr>

            {{-- PERMISSIONS --}}
            @foreach($permissions as $module => $perms)
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <strong class="text-capitalize">
                            {{ str_replace('-', ' ', $module) }}
                        </strong>
                    </div>

                    <div class="card-body row">

                        @foreach($perms as $permission)
                        <div class="col-md-4">
                            <div class="custom-control custom-switch">
                                <input type="checkbox"
                                       class="custom-control-input"
                                       id="perm_{{ $permission->id }}"
                                       name="permissions[]"
                                       value="{{ $permission->name }}">

                                <label class="custom-control-label"
                                       for="perm_{{ $permission->id }}">
                                    {{ $permission->name }}
                                </label>
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>
            @endforeach

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
</div>
</div>

@endsection
