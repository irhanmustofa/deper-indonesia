@extends('admin.layouts.main')
@section('title', 'Product')
@section('content')


<!-- Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit
                    Product
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/updateProductCustomer/{{ $dataProductCustomer->id }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">No Serial Controller</label>
                        <input type="text" name="no_serial_controller" class="form-control"
                            value="{{ $dataProductCustomer->no_serial_controller }}">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">No Serial Motor</label>
                        <input type="text" name="no_serial_motor" class="form-control"
                            value="{{ $dataProductCustomer->no_serial_motor }}">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Nama Pembeli</label>
                        <input type="text" name="nama_pembeli" class="form-control"
                            value="{{ $dataProductCustomer->nama_pembeli }}">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control"
                            value="{{ $dataProductCustomer->alamat }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save
                        changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="page-content">

    <nav class="page-breadcrumb">
        <h5>Produk Pelanggan Detail</h5>
    </nav>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                @if (Auth::user()->role == 0)

                <button class="btn btn-lg btn-success w-100" data-bs-toggle="modal" data-bs-target="#editModal">
                    Edit Data
                </button>

                @endif
                <div class="card-body">
                    <div class="container-fluid d-flex justify-content-between">
                        <div class="col-lg-3 ps-0">
                            <h5 class="mt-5 mb-2">Nama Pembeli :</h5>
                            <p>{{ $dataProductCustomer->nama_pembeli }},<br> {{ $dataProductCustomer->alamat }}
                            </p>
                        </div>
                        <div class="col-lg-3 ps-0">
                            <h5 class="mt-5 mb-2">Kontak :</h5>
                            <p>
                                Email : {{ $dataProductCustomer->email }},<br>
                                Handphone : {{ $dataProductCustomer->no_hp }}
                            </p>
                        </div>

                    </div>
                    <div class="text-center" mt-5>
                        <h5>
                            Garansi Produk : <br>
                            @if ($dataProductCustomer->status_garansi == 1)
                            <span class="badge bg-success">Garansi 4 Bulan</span>
                            @elseif ($dataProductCustomer->status_garansi == 2)
                            <span class="badge bg-success">Garansi 2 Tahun</span>
                            @endif
                        </h5><br>

                        <h5 class="my-3">
                            Masa Aktif Garansi : <br>
                            <span class="badge bg-danger">
                                @php
                                // $startAktif 14 hari dari tanggal pemasangan
                                $tanggalPemasangan = date('Y-m-d', strtotime($dataProductCustomer->tanggal_pemasangan));
                                $startAktif = date('Y-m-d', strtotime($tanggalPemasangan . ' + 14 days'));

                                if($dataProductCustomer->status_garansi == 1){
                                // endAktif 4 bulan dari tanggal pemasangan
                                $endAktif = date('d/m/Y', strtotime($startAktif . ' + 4 months'));
                                }else{
                                // endAktif 2 tahun dari tanggal pemasangan
                                $endAktif = date('d/m/Y', strtotime($startAktif . ' + 2 years'));
                                }
                                @endphp
                                ({{ date('d/m/Y',strtotime($startAktif)) }}) s.d ({{ $endAktif }})
                            </span>
                        </h5>

                        @if ($dataProductCustomer->status_garansi == 1)
                        <div class="d-flex justify-content-center">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No Rekening : </th>
                                        <td>
                                            {{ $dataProductCustomer->no_rek }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Atas Nama : </th>
                                        <td>
                                            {{ $dataProductCustomer->rek_atas_nama }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Bank : </th>
                                        <td>
                                            {{ $dataProductCustomer->nama_bank }}
                                        </td>
                                    </tr>

                                </thead>
                            </table>

                        </div>
                        @endif
                    </div>
                    @if (session('success'))
                    <div class="alert alert-success text-center">
                        {{ session('success') }}
                    </div>
                    @endif

                    <div class="container-fluid mt-5 d-flex justify-content-center w-100">
                        <div class="table-responsive w-75">
                            <table class="table table-bordered fw-bold">
                                <tbody>
                                    <tr class="">
                                        <td>Nomor Serila Controller</td>
                                        <td>{{ $dataProductCustomer->no_serial_controller }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">
                                            <img src="{{ asset('foto-controller/'.$dataProductCustomer->foto_controller) }}"
                                                alt=""
                                                style="width: 100%; height: auto; display: block; margin: 0 auto;border-radius:0;">

                                        </td>
                                    </tr>
                                    <tr class="">
                                        <td>Nomor Serila Motor</td>
                                        <td>{{ $dataProductCustomer->no_serial_motor }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">
                                            <img src="{{ asset('foto-motor/'.$dataProductCustomer->foto_motor) }}"
                                                alt=""
                                                style="width: 100%; height: auto; display: block; margin: 0 auto;border-radius:0;">
                                        </td>
                                    </tr>
                                    <tr class="fw-bold">
                                        <td>Tanggal Pembelian</td>
                                        <td>{{ $dataProductCustomer->tanggal_pembelian }}</td>
                                    </tr>
                                    <tr class="fw-bold">
                                        <td>Tanggal Pemasangan</td>
                                        <td>{{ $dataProductCustomer->tanggal_pemasangan }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">
                                            <img src="{{ asset('foto-pemasangan/'.$dataProductCustomer->foto_pemasangan) }}"
                                                alt=""
                                                style="width: 100%; height: auto; display: block; margin: 0 auto;border-radius:0;">

                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="text-center">Video Pemasangan</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">
                                            <video width="100%" height="auto" controls>
                                                <source
                                                    src="{{ asset('video-pemasangan/'.$dataProductCustomer->video_pemasangan) }}"
                                                    type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        </td>
                                    </tr>
                                </tbody>



                                @if($dataProductCustomer->status_sertif == 0)
                                <tfoot>
                                    <tr>
                                        <td colspan="2">
                                            {{-- button back history -1 --}}
                                            <a href="/customerProduct" class="btn btn-secondary float-start mt-4"><i
                                                    data-feather="arrow-left" class="me-3 icon-md"></i>Kembali</a>

                                            <a href="/send-email-with-attachment/{{ $id }}"
                                                class="btn btn-primary float-end mt-4 ms-2"><i data-feather="send"
                                                    class="me-3 icon-md"></i>Kirim Sertifikat</a>
                                            <a href="/send-email-false/{{ $id }}"
                                                class="btn btn-danger float-end mt-4"><i data-feather="alert-circle"
                                                    class="me-2 me-3 icon-md"></i>Data Belum
                                                Sesuai</a>
                                        </td>
                                    </tr>
                                </tfoot>
                                @else
                                <tfoot>
                                    <tr>
                                        <td colspan="2">
                                            <a href="/customerProduct" class="btn btn-secondary float-start mt-4"><i
                                                    data-feather="arrow-left" class="me-3 icon-md"></i>Kembali</a>

                                        </td>
                                    </tr>
                                </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection