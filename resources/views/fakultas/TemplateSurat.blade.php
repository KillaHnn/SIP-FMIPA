@extends('layout.template')

@section('content')
<div class="container">
    <h4>Download Template Surat</h4>
    <ul class="list-group">
        @foreach($templates as $template)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $template->nama_template }}</strong><br>
                <small>{{ $template->deskripsi }}</small>
            </div>
            <a href="{{ asset('storage/'.$template->file) }}" class="btn btn-primary btn-sm" target="_blank">Download</a>
        </li>
        @endforeach
    </ul>
</div>
@endsection