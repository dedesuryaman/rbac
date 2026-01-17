@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
        <h4>Master User</h4>
        
        @can('user.create')
        <a class="btn btn-primary" href="{{ route('users.create') }}"><i class="fas fa-plus"></i> User</a>
        @endcan
    </div>



<table class="grid mt-2 ">
<tr>
    <th width="180px;">Nama</th>
    <th width="240px;">Email</th>
    <th >OPD</th>
    <th width="180px;">Role</th>
    <th width="180px;">Aksi</th>
</tr>

@foreach($users as $user)
<tr>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>
    <td>
        {{ $user->opd->nama ?? '-' }}
    </td>
    <td>{{ $user->roles->pluck('name')->join(', ') }}</td>
    <td>
     <div class="btn-group">
    <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-toggle="dropdown">
        Aksi
    </button>
    <ul class="dropdown-menu">
        @can('user.edit')
        <li>
            <a class="dropdown-item" href="{{ route('users.edit', $user) }}">
                <i class="fas fa-edit mr-1"></i> Edit
            </a>
        </li>
        @endcan

        @can('user.delete')
        <li>
            <button type="button"
                    class="dropdown-item text-danger btn-delete"
                    data-url="{{ route('users.destroy', $user) }}">
                <i class="fas fa-trash-alt mr-1"></i> Hapus
            </button>
        </li>
        @endcan
    </ul>
</div>


    </td>
</tr>
@endforeach
</table>

{{ $users->links() }}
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
                text: "Data user akan hilang!",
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
