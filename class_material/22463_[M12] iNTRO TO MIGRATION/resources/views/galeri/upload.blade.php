@extends('layout.main')

@section('konten')
    <h1>Galeri Saya</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $pesanerror)
            <div class="alert alert-danger">{{ $pesanerror }}</div>
        @endforeach
    @endif

    <form action="{{ url('galeri/doupload') }}" method="post" enctype="multipart/form-data">
        <div>
            Upload foto anda : (jpg, png, jpeg) [Sifatnya public]
        </div>
        <input type="file" name="photo[]" id="" class="form-control" multiple>

        <div>
            Upload berkas anda : (pdf, docx, xlsx) [Sifatnya private/local]
        </div>
        <input type="file" name="dokumen[]" id="" class="form-control" multiple>

        <div>
            <input type="submit" value="Upload" class="btn btn-success">
        </div>
    </form>

    <h3>My Photo</h3>
    <div class="row">
        @foreach ($myPhotos as $photo)
            <div class="col-3">
                <img src="{{ asset("storage/$photo") }}" alt="" srcset="" style="width: 100%;">
            </div>
        @endforeach
    </div>

    <h3>My Dokumen</h3>
    @foreach ($myDokumen as $dokumen)
        <div>
            <b>{{ $dokumen }}</b>
            <a href="{{ url("galeri/download/$dokumen") }}" class="btn btn-success">Download</a>
        </div>
    @endforeach
@endsection
