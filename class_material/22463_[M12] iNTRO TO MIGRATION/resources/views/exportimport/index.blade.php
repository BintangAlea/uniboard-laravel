@extends('layout.main')

@section('konten')
    <div>
        <h3>Export excel</h3>
        <a href="{{ route('exportimport.excel') }}" class="btn btn-primary">Export Excel</a>
        <a href="{{ route('exportimport.pdf') }}" class="btn btn-primary">Cetak PDF</a>
    </div>

    <hr>

    <div>
        <h3>Import Excel</h3>

        <a href="{{ route('exportimport.template') }}" class="btn btn-danger">Download Template</a>

        <form action="{{ route('exportimport.import.store') }}" method="post" enctype="multipart/form-data">
            <input type="file" name="excel">
            <input type="submit" value="Masukkan data" class="btn btn-success">
        </form>
    </div>
@endsection
