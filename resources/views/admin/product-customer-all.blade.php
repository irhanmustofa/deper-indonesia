@extends('admin.layouts.main')
@section('title', 'Product')
@section('content')

<div class="page-content">

    <nav class="page-breadcrumb">
        <h5>Product Customer</h5>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Data Product Customer</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pembeli</th>
                                    <th>Alamat</th>
                                    <th>No Serial Controller / Motor</th>
                                    <th>Email</th>
                                    <th>Nomor HP</th>
                                    <th>Tanggal Pembelian</th>
                                    <th>Tanggal Pemasangan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataProductCustomer as $item)
                                @php
                                $status = '';

                                if ($item->status == 1){
                                if ($dataProductCustomer->where('unique_code', $item->unique_code)->count() > 1){
                                $status = 'table-warning';
                                }else{
                                $status = 'table-success';
                                }
                                }else{
                                $status = 'table-danger';
                                }
                                @endphp
                                <tr class="{{ $status }}">
                                    <td @if ($item->status_sertif == 1)
                                        style="background-color: #05a34a;"
                                        @elseif ($item->status_sertif == 2)
                                        style="background-color: #f72424;"
                                        @endif>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nama_pembeli }}</td>
                                    <td>{{ $item->alamat }}</td>
                                    <td>{{ $item->no_serial_controller }} / {{ $item->no_serial_motor }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->no_hp }}</td>
                                    <td>{{ $item->tanggal_pembelian }}</td>
                                    <td>{{ $item->tanggal_pemasangan }}</td>
                                    <td>
                                        <div class="d-flex">

                                            <div>
                                                <a href="/customerProductDetail/{{ $item->id }}" class="btn btn-warning">Detail</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
