@extends('layout.template')

@section('content')
<div class="container">
    <h3>Daftar Konten Welcome</h3>

    <a href="{{ route('content-welcome.create') }}" class="btn btn-success mb-3">+ Tambah Konten</a>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Hari</th>
                <th>Jam</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contents as $content)
            <tr>
                <td>{{ $content->Judul }}</td>
                <td>{{ $content->jadwal_hari }}</td>
                <td>{{ $content->jadwal_jam }}</td>
                <td>
                    <a href="{{ route('content-welcome.edit', $content->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('content-welcome.destroy', $content->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection