@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">{{ isset($project) ? 'Edit Proyek' : 'Tambah Proyek' }}</h3>
        </div>

        <form method="POST" action="{{ isset($project) ? route('projects.update', $project) : route('projects.store') }}">
            @csrf
            @if(isset($project)) @method('PUT') @endif

            <div class="card-body">

             {{-- OPD --}}
                <div class="form-group">
                 <label>Pilih OPD</label>

                <select name="opd_id" class="form-control">
                    <option value="">-- Pilih OPD --</option>
                    @foreach($opds as $opd)
                        <option value="{{ $opd->id }}"
                            {{ old('opd_id', $project->opd_id ?? '') == $opd->id ? 'selected' : '' }}>
                            {{ $opd->nama }}
                        </option>
                    @endforeach
                </select>
                </div>

                <div class="form-group">
                    <label>Nama Proyek</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama',$project->nama ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label>Kode Proyek</label>
                    <input type="text" name="kode" class="form-control" value="{{ old('kode',$project->kode ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control">{{ old('deskripsi',$project->deskripsi ?? '') }}</textarea>
                </div>
            </div>

            <div class="card-footer">
                <button class="btn btn-primary">{{ isset($project) ? 'Update' : 'Simpan' }}</button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
