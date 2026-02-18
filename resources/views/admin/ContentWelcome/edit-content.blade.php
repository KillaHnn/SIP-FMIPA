@extends('layout.template')

@section('content')
<div class="container">
    <h3>Edit Konten</h3>

    <form method="POST" action="{{ route('content-welcome.update', $content->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="Judul" class="form-control" value="{{ old('Judul', $content->Judul) }}">
        </div>

        <div class="mb-3">
            <label>Isi Informasi</label>
            <textarea name="deskripsi" class="form-control" rows="5">{{ old('deskripsi', $content->deskripsi) }}</textarea>
        </div>

        <label> Jadwal Buka : </label>
        <div class="mb-3">
            <label>Hari Buka</label>
            <input type="text" name="jadwal_hari" class="form-control" value="{{ old('jadwal_hari', $content->jadwal_hari) }}">
        </div>

        <div class="mb-3">
            <label>Jam Buka</label>
            <input type="text" name="jadwal_jam" class="form-control" value="{{ old('jadwal_jam', $content->jadwal_jam) }}">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
