@extends('layouts.app')

@section('content')

<section class="content-header">

        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Role Management</h1>
          </div>
          <div class="col-sm-6">
            <div class="d-flex justify-content-end mb-3">
 
            @can('role.create')
                <a href="{{ route('roles.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Tambah Role</a>
                @endcan

                   
</div>
          </div>
        </div>

    </section>



<section class="content">

<table class="grid">
    <thead>
        <tr>
            <th>#</th>
            <th width="160px;">Nama Role</th>
            <th>Permissions</th>
            <th width="200">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($roles as $role)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $role->name }}</td>
            <td>
                @foreach($role->permissions as $p)
                    <span class="badge bg-secondary">{{ $p->name }}</span>
                @endforeach
            </td>
            <td>
                @can('role.edit')
                <a href="{{ route('roles.edit',$role) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit mr-1"></i> Edit</a>
                @endcan

                 @can('role.delete')
                 <button type="button"
                        class="btn btn-sm btn-danger btn-delete"
                        data-url="{{ route('roles.destroy', $role) }}">
                    <i class="fas fa-trash-alt mr-1"></i> Hapus
                </button>
                @endcan

            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

@endsection
@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete');

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const url = this.dataset.url;

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data role akan hilang!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Buat form POST DELETE secara dinamis
                    const form = document.createElement('form');
                    form.action = url;
                    form.method = 'POST';
                    form.innerHTML = `
                        @csrf
                        @method('DELETE')
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            })
        });
    });
});
</script>


@endpush
