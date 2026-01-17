@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Judul --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Pengaturan Sistem</h4>
        @can('setting.manage')
            <a href="{{ route('settings.create') }}" class="btn btn-primary">Tambah</a>
        @endcan
    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- Tabel Settings --}}
    <div class="card">
        <div class="card-body p-0">
            <table class="grid mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th width="180">Key</th>
                        <th>Value</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($settings as $setting)
                        <tr>
                            <td>{{ $setting->key }}</td>
                            <td>{{ $setting->value }}</td>
                            <td>
                                @can('setting.manage')
                                    <a href="{{ route('settings.edit',$setting) }}" class="btn btn-sm btn-warning">Edit</a>

                                    <form method="POST" action="{{ route('settings.destroy',$setting) }}" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger btn-delete">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $settings->links() }}
    </div>

</div>
@endsection

@push('scripts')
 
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete');

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');

            Swal.fire({
                title: 'Hapus Setting?',
                text: "Data tidak bisa dikembalikan!",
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
            })
        });
    });
});
</script>
@endpush
