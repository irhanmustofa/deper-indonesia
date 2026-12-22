<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman A4 Landscape dengan Background</title>
    <link rel="stylesheet" href="{{ asset('bg/bg2.css') }}">
</head>

@php
// $startAktif 14 hari dari tanggal pemasangan
$tanggalPemasangan = $productCustomer->tanggal_pemasangan;
$startAktif = date('d/m/Y', strtotime($tanggalPemasangan . ' + 14 days'));
// endAktif 4 bulan dari tanggal pemasangan
$endAktif = date('d/m/Y', strtotime($tanggalPemasangan . ' + 4 months'));

@endphp

<body>
    <div class="container">
        <!-- Konten halaman Anda di sini -->
        <div class="dv1">
            <label class="namapembeli">{{ $productCustomer->nama_pembeli }}</label>
        </div>
        <div class="dv2">
            <label class="tglpasang">{{ $productCustomer->tanggal_pemasangan }}</label>
        </div>
        <div class="dv3">
            {{-- <label class="tglpasang">{{ $productCustomer->tanggal_pembelian }}</label> --}}
            <label class="masaaktif">({{ $startAktif }}) s.d ({{ $endAktif }})</label>
        </div>
        <div class="dv4">
            <label class="nmproduct">{{ $dataProduct->name_product }}</label>
        </div>
        <div class="dv5">
            <label class="noseri">{{ $dataProduct->unique_code }}</label>
        </div>

    </div>
</body>

<script>
    window.onload = function() {
        window.print();
    }

</script>


</html>
