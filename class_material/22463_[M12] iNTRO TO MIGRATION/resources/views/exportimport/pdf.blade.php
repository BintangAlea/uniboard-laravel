<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Daftar Buku</title>
    <style>
        @page {
            margin: 110px 36px 48px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #243247;
        }

        header {
            position: fixed;
            top: -85px;
            left: 0;
            right: 0;
            height: 65px;
            border-bottom: 2px solid #1e3a5f;
        }

        .brand {
            width: 100%;
            border-collapse: collapse;
        }

        .brand td {
            padding: 0;
            vertical-align: middle;
        }

        .logo {
            width: 70px;
        }

        .logo img {
            width: 52px;
            height: 52px;
            object-fit: contain;
        }

        h1 {
            margin: 0 0 4px;
            font-size: 21px;
            color: #1e3a5f;
        }

        .meta {
            text-align: right;
            font-size: 9px;
        }

        .books {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .books th {
            background: #1e3a5f;
            color: white;
            text-align: left;
            padding: 9px 7px;
            font-size: 9px;
        }

        .books td {
            border-bottom: 1px solid #dbe3ec;
            padding: 7px;
            vertical-align: top;
            overflow-wrap: break-word;
        }

        .books tbody tr:nth-child(even) {
            background: #eff6ff;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        .number {
            text-align: right;
        }

        .empty {
            text-align: center;
            padding: 24px;
        }
    </style>
</head>

<body>
    <header>
        <table class="brand">
            <tr>
                @if ($logo)
                    <td class="logo"><img src="{{ $logo }}" alt="Logo"></td>
                @endif
                <td>
                    <h1>DAFTAR BUKU</h1>
                    <div>Laporan Koleksi Perpustakaan</div>
                </td>
                <td class="meta">Dicetak: {{ $printedAt->format('d/m/Y H:i') }}<br>Total: {{ $books->count() }} buku
                </td>
            </tr>
        </table>
    </header>

    <table class="books">
        <thead>
            <tr>
                <th style="width: 4%">No.</th>
                <th style="width: 5%">ID</th>
                <th style="width: 32%">Judul</th>
                <th style="width: 21%">Penulis</th>
                <th style="width: 18%">Kategori</th>
                <th style="width: 7%">Tahun</th>
                <th style="width: 13%">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr {{-- style="page-break-after: always!important;" --}}>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $book->id }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->genre_id }} - {{ $book->Genre?->genre_nama ?? 'Tanpa kategori' }}</td>
                    <td>{{ $book->tahun }}</td>
                    <td class="number">{{ number_format($book->price, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="7">Belum ada data buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
