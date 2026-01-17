@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card card-primary">
        <div class="card-header"><h3 class="card-title">Tambah OPD</h3></div>

        <form method="POST" action="{{ route('opds.store') }}">
            @csrf
            <div class="card-body">

                <div class="form-group">
                    <label>Nama OPD</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama OPD" value="{{ old('nama') }}" required>
                </div>

                <div class="form-group">
                    <label>Kode OPD</label>
                    <input type="text" name="kode" class="form-control" placeholder="Kode OPD" value="{{ old('kode') }}" required>
                </div>

             

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('opds.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
