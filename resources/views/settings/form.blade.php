@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">

            {{-- Judul --}}
            <h4>{{ isset($setting) ? 'Edit Setting' : 'Tambah Setting' }}</h4>
            <p>Halaman pengaturan siap dikembangkan</p>

            {{-- Pesan sukses --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            {{-- Pesan error --}}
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
                          action="{{ isset($setting) ? route('settings.update',$setting) : route('settings.store') }}"
                          id="setting-form">
                        @csrf
                        @if(isset($setting)) @method('PUT') @endif

                        {{-- KEY --}}
                        <div class="form-group">
                            <label>Key</label>
                            <input type="text"
                                   name="key"
                                   class="form-control @error('key') is-invalid @enderror"
                                   value="{{ old('key', $setting->key ?? '') }}"
                                   placeholder="Key setting">
                            @error('key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- TYPE --}}
                        <div class="form-group">
                            <label>Type</label>
                            <select name="type"
                                    class="form-control @error('type') is-invalid @enderror">
                                <option value="text" {{ old('type', $setting->type ?? '') == 'text' ? 'selected' : '' }}>Text</option>
                                <option value="number" {{ old('type', $setting->type ?? '') == 'number' ? 'selected' : '' }}>Number</option>
                                <option value="boolean" {{ old('type', $setting->type ?? '') == 'boolean' ? 'selected' : '' }}>Boolean</option>
                                <option value="textarea" {{ old('type', $setting->type ?? '') == 'textarea' ? 'selected' : '' }}>Textarea</option>
                                <option value="json" {{ old('type', $setting->type ?? '') == 'json' ? 'selected' : '' }}>JSON</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- VALUE --}}
                        <div class="form-group">
                            <label>Value</label>
                            <input type="text"
                                   name="value"
                                   class="form-control @error('value') is-invalid @enderror"
                                   value="{{ old('value', $setting->value ?? '') }}"
                                   placeholder="Value">
                            @error('value')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- BUTTON --}}
                        <div class="form-group text-right">
                            <a href="{{ route('settings.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="button" class="btn btn-primary" id="btn-submit">Simpan</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
 
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('setting-form');
    const btnSubmit = document.getElementById('btn-submit');

    btnSubmit.addEventListener('click', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Simpan Setting?',
            text: "Apakah Anda yakin ingin menyimpan perubahan ini?",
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
