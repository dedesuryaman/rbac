@extends('layouts.app')

@section('content')

<section class="content-header">
     
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Manajemen User</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('users.index') }}">User</a></li>
              <li class="breadcrumb-item active">Tambah User</li>
            </ol>
          </div>
        </div>

    </section>

    <div class="row justify-content-center">
        <div class="col-md-6">

            
            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            {{-- Error Message --}}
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
                <div class="card-body">
                    <form method="POST"
                          action="{{  route('users.store' )  }}"
                          id="user-form">
                        @csrf
                        

                        {{-- Name --}}
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', '') }}"
                                   placeholder="Nama Lengkap" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email','') }}"
                                   placeholder="Email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Password --}}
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
                            <select name="opd_id"
                                    class="form-control @error('opd_id') is-invalid @enderror">
                                <option value="">-- Pilih OPD --</option>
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

                        {{-- Role --}}
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" class="form-control @error('role') is-invalid @enderror">
                                @foreach($roles as $role)
                                    @continue(auth()->user()->hasRole($role) && (!isset($user) || $user->id != auth()->id()))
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

                        {{-- Button --}}
                        <div class="form-group text-right">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="button" class="btn btn-primary" id="btn-submit">Simpan</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('user-form');
    const btnSubmit = document.getElementById('btn-submit');

    btnSubmit.addEventListener('click', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Simpan User?',
            text: "Perubahan akan disimpan ke database.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endpush
