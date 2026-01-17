@extends('layouts.app')

@section('content')
 
    <div class="d-flex justify-content-between mb-3">
        <h4>Daftar Proyek</h4>
         @can('project.create')
        <a href="{{ route('projects.create') }}" class="btn btn-primary">+ Proyek</a>
        @endcan
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="grid">
        <thead>
            <tr>
                <th width="40px;">#</th>
                <th>Nama Proyek</th>
                <th width="120px;">Kode</th>
                <th width="220px;">OPD</th>
                <th width="180px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $project->nama ?? ''}}</td>
                <td>{{ $project->kode ?? '' }}</td>
                <td>{{ $project->opd->nama ?? ''}}</td>
               <td>
                 @can('user.edit')
                    <a href="{{ route('projects.edit',$project) }}" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i> Edit</a>
                @endcan
                 @can('project.delete')
                    <form action="{{ route('projects.destroy',$project) }}" method="POST" class="d-inline delete-project">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-sm btn-danger btn-delete"><i class="fa fa-trash"></i> Hapus</button>
                    </form>
                @endcan
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $projects->links() }}
 
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-delete');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
            const form = this.closest('form');

            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Data proyek akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>

@endpush