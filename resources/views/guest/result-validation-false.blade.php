@extends('guest.layouts.main')
@section('title', 'Form Validation')
@section('content')

    <section class=section id=contacts>
        <div class="section-content container">
            <form action="" method="post" id="forms">
                <div class="row justify-content-center">
                    <div class="col-lg-8 mb-14 mb-lg-0">
                        <div class="card border-warning mb-3">
                            <div class="card-header text-center text-uppercase text-warning">Product Anda Sudah ada Yang
                                Mendaftarkan</div>
                            <div class="card-body text-center">
                                <h1 class="text-warning"><span class="material-icons">
                                        report_problem
                                    </span></h1>
                                <h5 class="card-title text-capitalize">Nomor Serial Controller :
                                    {{ $dataProduct->no_serial_controller }}</h5>
                                <h5 class="card-title text-capitalize">Nomor Serial Motor :
                                    {{ $dataProduct->no_serial_motor }}</h5>
                                <h3 class="card-title text-uppercase">Terdapat Kesamaan Product</h3>
                                {{-- button cetak sertificate --}}
                                <a href="https://api.whatsapp.com/send?phone=6282223411083/" target="_blank"
                                    class="btn btn-warning">Silahkan Konfirmasi Product
                                    Anda</a>

                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

@endsection
