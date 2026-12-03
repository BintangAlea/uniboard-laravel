@extends('layout.main')

@section('pesanpesan')
    @if (session('pesan'))
        {{ session('pesan') }}
    @endif
@endsection

@section('konten')
    <img src="{{ asset('img/logo.jpg') }}" alt="" style="width: 100px;height: 100px;">
    <form action="{{ url('dologin') }}" method="post">
        <div class="mb-3">
            <label class="form-label mb-2">Username</label>
            <input type="text" class="form-control" name="username">
        </div>
        <div class="mb-3">
            <label class="form-label mb-2">Password</label>
            <input type="text" class="form-control" name="password">
        </div>
        <div class="mb-3">
            <label class="form-label mb-2">ROLE</label>
            <select name="role" id="" class="form-control">
                <option value="0">Admin/Pengguna</option>
                <option value="1">Supplier</option>
            </select>
        </div>
        <div class="mb-3">
            <input type="submit" value="Login" class="btn btn-success">
        </div>
    </form>
@endsection
