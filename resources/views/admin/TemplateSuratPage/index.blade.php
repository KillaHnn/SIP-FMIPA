@extends('layout.template')

@section('content')
<div class="container">
    <a href="{{ route('template-surat.create') }}" class="btn btn-primary mb-3">Tambah Template</a>
    <table class="table table-bordered">
        <tr>
            <th>Nama Template</th>
            <th>Deskripsi</th>
            <th>File</th>
            <th>Aksi</th>
        </tr>
        @foreach ($templates as $template)
        <tr>
            <td>{{ $template->nama_template }}</td>
            <td>{{ $template->deskripsi }}</td>
            <td><a href="{{ asset('storage/'.$template->file) }}" target="_blank">Lihat File</a></td>
            <td>
                <a href="{{ route('template-surat.edit', $template->id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('template-surat.destroy', $template->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection