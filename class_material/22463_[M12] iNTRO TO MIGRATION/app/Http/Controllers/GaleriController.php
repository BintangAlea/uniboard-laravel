<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    public function upload(Request $request)
    {
        $username = getAuthUser()->username;
        $myPhotos = Storage::disk('public')->files("gudang/$username");

        $myDokumen = Storage::disk('local')->files("dokumen/$username");
        // ambil HANYA NAMA FILENYA SAJA
        for ($i = 0; $i < count($myDokumen); $i++) {
            $myDokumen[$i] = pathinfo($myDokumen[$i])["basename"];
        }

        return view('galeri.upload', compact('myPhotos', 'myDokumen'));
    }

    public function doUpload(Request $request)
    {
        /**
         * Contoh upload 1 file aja
         */
        // dd($request->file("photo"));
        // $request->validate([
        //     "photo" => "required|mimes:png,jpg,jpeg,webp|max:2048" // max 2mb
        //     // pengecekan mode multiple lihat dibawah ini
        // ]);
        // $namafile = "contoh.jpg";
        // $namafolder = "gudang/" . getAuthUser()->username; // gudang/evan
        // $photo = $request->file("photo");
        // $photo->storeAs($namafolder, $namafile, 'public');
        // return redirect()->back();


        /**
         * Cara multi file
         */
        $request->validate([
            "photo" => "required",
            "photo.*" => "mimes:png,jpg,jpeg,webp|max:2048"
        ]);


        foreach ($request->file("photo") as $photo) {
            $namafile = Str::random(8) . "." . $photo->getClientOriginalExtension();
            $namafolder = "gudang/" . getAuthUser()->username; // gudang/evan
            $photo->storeAs($namafolder, $namafile, 'public');
        }

        foreach ($request->file("dokumen") as $dokumen) {
            $namafile = Str::random(8) . "." . $dokumen->getClientOriginalExtension();
            $namafolder = "dokumen/" . getAuthUser()->username; // gudang/evan
            $dokumen->storeAs($namafolder, $namafile, 'local');
        }

        return redirect()->back();
    }

    public function download(Request $request)
    {
        $username = getAuthUser()->username;
        return Storage::disk('local')->download("dokumen/$username/$request->namafile");
    }
}
