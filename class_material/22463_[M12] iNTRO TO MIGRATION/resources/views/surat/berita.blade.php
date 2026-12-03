<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h1>Selamat datang di toko buku kami.</h1>
    <p>Tertanggal : {{ $tanggal }}</p>

    <table width="100%" cellpadding="0" cellspacing="0" border="0"
        style="
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            color: #334155;
            background-color: #ffffff;
        ">
        <thead>
            <tr style="background-color: #2563eb;">
                <th align="left"
                    style="
                        padding: 14px 16px;
                        color: #ffffff;
                        font-size: 13px;
                        font-weight: bold;
                        border: 1px solid #2563eb;
                    ">
                    Nama Buku
                </th>
                <th align="center"
                    style="
                        padding: 14px 16px;
                        color: #ffffff;
                        font-size: 13px;
                        font-weight: bold;
                        border: 1px solid #2563eb;
                    ">
                    Tahun Terbit
                </th>
                <th align="right"
                    style="
                        padding: 14px 16px;
                        color: #ffffff;
                        font-size: 13px;
                        font-weight: bold;
                        border: 1px solid #2563eb;
                    ">
                    Harga
                </th>
            </tr>
        </thead>

        <tbody>
            @foreach ($daftarBuku as $index => $buku)
                <tr style="background-color: {{ $index % 2 == 0 ? '#f8fafc' : '#ffffff' }};">
                    <td
                        style="
                        padding: 14px 16px;
                        border: 1px solid #e2e8f0;
                        color: #334155;
                        font-weight: 600;
                    ">
                        {{ $buku->title }}
                    </td>

                    <td align="center"
                        style="
                        padding: 14px 16px;
                        border: 1px solid #e2e8f0;
                        color: #64748b;
                    ">
                        {{ $buku->tahun }}
                    </td>

                    <td align="right"
                        style="
                        padding: 14px 16px;
                        border: 1px solid #e2e8f0;
                        color: #16a34a;
                        font-weight: bold;
                    ">
                        Rp {{ number_format($buku->price, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
