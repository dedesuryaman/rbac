@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card card-warning">
        <div class="card-header"><h3 class="card-title">Edit OPD</h3></div>

        <form method="POST" action="{{ route('opds.update', $opd) }}">
            @csrf
            @method('PUT')
            <div class="card-body">

                <div class="form-group">
                    <label>Nama OPD</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama',$opd->nama) }}" required>
                </div>

                <div class="form-group">
                    <label>Kode OPD</label>
                    <input type="text" name="kode" class="form-control" value="{{ old('kode',$opd->kode) }}" required>
                </div>

               

            </div>

            <div class="card-footer">
                <button class="btn btn-warning">Update</button>
                <a href="{{ route('opds.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
