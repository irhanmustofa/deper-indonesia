@extends('guest.layouts.main')
@section('title', 'Form Validation')
@section('content')

<section class=section id=contacts>
    <div class="section-content container">

        <div class="row justify-content-center">
            <div class="col-lg-8 mb-14 mb-lg-0">
                <div class="card border-primary mb-3">
                    <div class="card-header text-center text-uppercase text-primary">Product Original</div>
                    <div class="card-body text-center">
                        <h1 class="text-primary"><span class="material-icons">
                                check_circle
                            </span></h1>
                        <h5 class="card-title text-capitalize">Nomor Serial Controller :
                            {{ $dataProduct->no_serial_controller }}</h5>
                        <h5 class="card-title text-capitalize">Nomor Serial Motor :
                            {{ $dataProduct->no_serial_motor }}</h5>
                        <h3 class="card-title text-uppercase">Produk Anda Sudah Divalidasi</h3>
                        {{-- button cetak sertificate --}}
                        {{-- <a href="/certificate/{{ $productCustomer->id }}" class="btn btn-primary">Get
                            Certificate</a> --}}
                        @if ($productCustomer->status_garansi == 0)
                        <div class="d-flex justify-content-between">
                            <div class="ms-2">
                                <form id="claimForm" action="{{ route('certificate4', ['id' => $id]) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status_garansi" value="1">
                                    <button type="submit" onclick="handleSubmit()" class="btn btn-primary m-2">
                                        Klaim Garansi 4 Bulan
                                    </button>
                                </form>
                            </div>
                            <div class="ms-2">
                                <form id="claimForm" action="{{ route('certificate2', ['id' => $id]) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status_garansi" value="2">
                                    <button type="submit" onclick="handleSubmit()" class="btn btn-primary m-2">
                                        Klaim Garansi 2 Tahun
                                    </button>
                                </form>
                            </div>
                        </div>

                        @elseif ($productCustomer->status_garansi == 1)
                        <div class="ms-2">
                            <form id="claimForm" action="{{ route('certificate4', ['id' => $id]) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status_garansi" value="1">
                                <button type="submit" onclick="handleSubmit()" class="btn btn-primary m-2">
                                    Klaim Garansi 4 Bulan
                                </button>
                            </form>
                        </div>
                        @elseif ($productCustomer->status_garansi == 2)
                        <div class="ms-2">
                            <form id="claimForm" action="{{ route('certificate2', ['id' => $id]) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status_garansi" value="2">
                                <button type="submit" onclick="handleSubmit()" class="btn btn-primary m-2">
                                    Klaim Garansi 2 Tahun
                                </button>
                            </form>
                        </div>

                        @endif

                        {{-- <p>
                            {{ $productCustomer->nama_pembeli }}
                        </p> --}}
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

{{-- <script>
    function submitForm() {
            const form = document.getElementById('claimForm');
            const newWindow = window.open('', '_blank');
            form.target = newWindow.name;
            form.submit();
        }
</script> --}}

@endsection