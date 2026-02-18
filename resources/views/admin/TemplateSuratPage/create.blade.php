@extends('layout.template')

@section('content')
<div class="container">
    <h2>Tambah Template Surat</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('template-surat.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="nama_template" class="form-label">Nama Template <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nama_template" name="nama_template" value="{{ old('nama_template') }}" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="file" class="form-label">File Template (doc, docx, pdf) <span class="text-danger">*</span></label>
            <input type="file" class="form-control" id="file" name="file" accept=".doc,.docx,.pdf" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('template-surat.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
