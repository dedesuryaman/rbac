@extends('layouts.app')

@section('content')

    <div class="d-flex justify-content-between mb-3">
        <h4>Master OPD</h4>
         @can('opd.create')
        <a href="{{ route('opds.create') }}" class="btn btn-primary">+ OPD</a>
        @endcan
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="grid">
        <thead>
            <tr>
                <th  width="40px;">#</th>
                 <th  width="80px;">Kode</th>
                <th>Nama OPD</th>
               
               
                <th width="120px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($opds as $opd)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $opd->kode }}</td>
                <td>{{ $opd->nama }}</td>
                
                 
                <td>
                    <a href="{{ route('opds.edit',$opd) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('opds.destroy',$opd) }}"
                          method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus OPD?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $opds->links() }}

@endsection
