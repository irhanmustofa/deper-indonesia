<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat 2 Tahun</title>


    <link rel="stylesheet" href="{{ public_path('bg/bg4.css') }}">
</head>

@php
// $startAktif 14 hari dari tanggal pemasangan
$tanggalPemasangan = date('Y-m-d', strtotime($dataCustomer->tanggal_pemasangan));
$startAktif = date('Y-m-d', strtotime($tanggalPemasangan . ' + 14 days'));
// endAktif 4 bulan dari tanggal pemasangan
$endAktif = date('Y-m-d', strtotime($startAktif . ' + 2 years'));

@endphp

<body>
    <div class="container">
        <!-- Konten halaman Anda di sini -->
        <div class="dv1">
            <label class="namapembeli">{{ $dataCustomer->nama_pembeli }}</label>
        </div>
        <div class="dv2">
            <label class="tglpasang">{{ date('d/m/Y', strtotime($dataCustomer->tanggal_pemasangan)) }}</label>
        </div>
        <div class="dv3">
            {{-- <label class="tglpasang">{{ $dataCustomer->tanggal_pembelian }}</label> --}}
            <label class="masaaktif">({{ date('d/m/Y',strtotime($startAktif)) }}) s.d ({{
                date('d/m/Y',strtotime($endAktif)) }})</label>
        </div>
        <div class="dv4">
            <label class="nmproduct">{{ $dataCustomer->name_product }}</label>
        </div>
        <div class="dv5">
            <label class="noseri">{{ $dataCustomer->no_serial_controller }}-{{ $dataCustomer->no_serial_motor }}</label>
        </div>

    </div>
</body>


</html>