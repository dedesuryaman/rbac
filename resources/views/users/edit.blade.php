@extends('layouts.app')

@section('content')
<div class="container-fluid">


<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Manajemen User</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('users.index') }}">User</a></li>
              <li class="breadcrumb-item active">Edit User</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <div class="row justify-content-center">
        <div class="col-md-6">

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        {{ isset($user) ? 'Edit User' : 'Tambah User' }}
                    </h5>
                </div>

                <form method="POST"
                        action="{{   route('users.update', $user)  }}"
                        enctype="multipart/form-data">
                    @csrf
                    @if(isset($user)) @method('PUT') @endif

                    <div class="card-body">

                        {{-- NAMA --}}
                        <div class="form-group">
                            <label>Nama</label>
                            <input name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name ?? '') }}"
                                   placeholder="Nama Lengkap">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div class="form-group">
                            <label>Email</label>
                            <input name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email ?? '') }}"
                                   placeholder="Email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="form-group">
                            <label>Password
                                @if(isset($user))
                                    <small class="text-muted">(kosongkan jika tidak diubah)</small>
                                @endif
                            </label>
                            <input type="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- OPD --}}
                     
                            <div class="form-group">
                                <label>OPD</label>
                                <select name="opd_id" class="form-control @error('opd_id') is-invalid @enderror">
                                    <option value="">-- Tanpa OPD --</option>
                                    @foreach($opds as $opd)
                                        <option value="{{ $opd->id }}"
                                            {{ (string) old('opd_id', optional($user)->opd_id) === (string) $opd->id ? 'selected' : '' }}>
                                            {{ $opd->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                  @error('opd_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                 @enderror
                            </div>
                        

                        {{-- ROLE --}}
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role"
                                    class="form-control @error('role') is-invalid @enderror">
                                @foreach($roles as $role)
                                    <option value="{{ $role }}"
                                        {{ isset($user) && $user->hasRole($role) ? 'selected' : '' }}>
                                        {{ ucfirst($role) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                         {{-- AVATAR --}}
                        <div class="form-group">
                            <label>Avatar</label>
                            @if(isset($user) && $user->avatar)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/avatars/' . $user->avatar) }}" 
                                        alt="Avatar" 
                                        class="img-thumbnail" 
                                        width="100">
                                </div>
                            @endif
                            <input type="file" 
                                name="avatar" 
                                class="form-control @error('avatar') is-invalid @enderror">
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                   

                    <div class="card-footer text-right">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>
                        <button class="btn btn-primary">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
