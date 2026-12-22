@extends('guest.layouts.main')
@section('title', 'Form Validation')
@section('content')

<section class="" style="margin-top: 50px;">
    <div class="section-content container">
        @if (session('status') || request()->query('error') == 'post_too_large')
        <div class="alert alert-danger text-center">
            {{ request()->query('error') == 'post_too_large' ? 'Ukuran file yang diunggah terlalu besar. Silakan unggah file dengan ukuran lebih kecil.' : session('status') }}
        </div>
        @elseif (session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
        @elseif (session('warning'))
        <div class="alert alert-warning text-center">
            {{ session('warning') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="/validation" method="POST" enctype="multipart/form-data" onsubmit="showLoading()">
            @csrf
            <div class="row justify-content-center">
                <div class="col-lg-8 mb-4 mb-lg-0"
                    style="border-right: 1px solid #f0f0f0;border-top: none;border-bottom: none;border-left: none;">
                    <div class="card" style="border: none;">
                        <div class="card-header" style="border-left: 10px solid #181e7c;">
                            <h5 class="mb-0">Masukkan Informasi Kepemilikan</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <hr width="100%" class="mx-0">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-12 col-sm-12">
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label text-black">Nomor
                                                    Serial
                                                    Controller / CPU</label>
                                                <input type="text" name="no_serial_controller" class="form-control"
                                                    value="{{ old('no_serial_controller') }}" required>

                                                @error('no_serial_controller')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror

                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-12 col-sm-12">
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label text-black">Nomor
                                                    Serial Motor</label>
                                                <input type="text" name="no_serial_motor" class="form-control"
                                                    value="{{ old('no_serial_motor') }}" required>
                                                @error('no_serial_motor')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <hr width="100%" class="mx-0">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-12 col-sm-12">
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label text-black">Nama
                                                    Pemilik</label>
                                                <input type="text" name="nama_pembeli" class="form-control"
                                                    value="{{ old('nama_pembeli') }}" required>
                                                @error('nama_pembeli')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror

                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-12 col-sm-12">
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label text-black">Email
                                                    address</label>
                                                <input type="email" name="email" value="{{ old('email') }}"
                                                    class="form-control" required>
                                                @error('email')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <hr width="100%" class="mx-0">
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label text-black">Nomor
                                            Handphone</label>
                                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}"
                                            required>
                                        @error('no_hp')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <hr width="100%" class="mx-0">
                                    <div class="mb-3">
                                        <label class="form-label text-black">Video
                                            Pemasangan</label>
                                        <input type="file" name="video_pemasangan" class="form-control">
                                        @error('video_pemasangan')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <hr width="100%" class="mx-0">
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label text-black">Foto
                                            Pemasangan
                                            <small class="text-danger"><b><i>*Harus terlihat pemasangan secara
                                                        keseluruhan</i></b></small>
                                        </label>
                                        <div class="my-2">
                                            <img src="{{ asset('guest-assets/example/'.$dataFotoPemasangan->image) }}"
                                                alt="Sample Image" width="200"><br>

                                            <small class="text-danger"><b><i>*Contoh Foto yang Benar</i></b></small>
                                        </div>
                                        <input type="file" name="foto_pemasangan" class="form-control">
                                        @error('foto_pemasangan')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <hr width="100%" class="mx-0">
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label text-black">Foto
                                            Controller</label>
                                        <div class="my-2">
                                            <img src="{{ asset('guest-assets/example/'.$dataFotoController->image) }}"
                                                alt="Sample Image" width="200"><br>
                                            <small class="text-danger"><b><i>*Contoh Foto yang Benar</i></b></small>
                                        </div>
                                        <input type="file" name="foto_controller" class="form-control">
                                        @error('foto_controller')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <hr width="100%" class="mx-0">
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label text-black">Foto
                                            Motor</label>
                                        <div class="my-2">
                                            <img src="{{ asset('guest-assets/example/'.$dataFotoMotor->image) }}"
                                                alt="Sample Image" width="200"><br>
                                            <small class="text-danger"><b><i>*Contoh Foto yang Benar</i></b></small>
                                        </div>
                                        <input type="file" name="foto_motor" class="form-control">
                                        @error('foto_motor')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <hr width="100%" class="mx-0">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-12 col-sm-12">
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label text-black">Tanggal
                                                    Pembelian</label>
                                                <input type="date" name="tanggal_pembelian" class="form-control"
                                                    value="{{ old('tanggal_pembelian') }}" required>
                                                @error('tanggal_pembelian')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-12 col-sm-12">
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label text-black">Tanggal
                                                    Pemasangan</label>
                                                <input type="date" name="tanggal_pemasangan" class="form-control"
                                                    value="{{ old('tanggal_pemasangan') }}" required>
                                                @error('tanggal_pemasangan')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <hr width="100%" class="mx-0">
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label text-black">Alamat</label>
                                        <textarea name="alamat" class="form-control" rows="3"
                                            required>{{ old('alamat') }}</textarea>
                                        @error('alamat')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div>
                                        <div class="">
                                            <label for="exampleInputEmail1" class="form-label
                                                text-black">Garansi</label>
                                        </div>
                                        <select class="form-control" aria-label="Default select example"
                                            name="status_garansi" required id="garansiSelect">

                                            <option value="">--Pilih Tipe Garansi--</option>
                                            <option value="1">Klaim Garansi 4 bulan (Cashback 1,5 Juta Rupiah)</option>
                                            <option value="2">Klaim Garansi 2 Tahun</option>
                                        </select>
                                    </div>
                                    <hr width="100%" class="mx-0">

                                    <div class="row gar-4" style="display: none;">

                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label text-black">Nama
                                                    BANK</label>
                                                <input type="text" name="nama_bank" id="nama_bank" class="form-control"
                                                    value="{{ old('nama_bank') }}">
                                                @error('nama_bank')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label text-black">Nomer
                                                    Rekening</label>
                                                <input type="text" name="no_rek" id="no_rek" class="form-control"
                                                    value="{{ old('no_rek') }}">
                                                @error('no_rek')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label text-black">Atas Nama
                                                    Rekening</label>
                                                <input type="text" id="rek_atas_nama" name="rek_atas_nama"
                                                    class="form-control" value="{{ old('rek_atas_nama') }}">
                                                @error('rek_atas_nama')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <hr width="100%" class="mx-0">

                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="flexCheckDefault" required>
                                        <label class="form-check-label" for="flexCheckDefault">
                                            Saya telah membaca, memahami, dan menyetujui
                                            <a type="button" data-toggle="modal" data-target="#syaratKetentuanModal"
                                                style="color: #181e7c;text-decoration: underline;">
                                                syarat & ketentuan
                                            </a> yang berlaku.
                                        </label>
                                    </div>
                                    <button type="submit" class="btn w-100"
                                        style="background-color: #181e7c; color: white;"
                                        onmouseover="this.style.backgroundColor='#0a0e59';"
                                        onmouseout="this.style.backgroundColor='#181e7c';">
                                        Submit
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="loadingOverlay"
                style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 9999;">
                <div
                    style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: white;">
                    <i class="fa fa-spinner fa-spin" style="font-size: 50px;"></i>
                    <h5 class="text-white" style="margin-top: 20px;">Sistem Sedang Validasi Product...</h5>
                </div>
            </div>

        </form>
    </div>
    <div class="modal fade" id="syaratKetentuanModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true" style="z-index: 9999;">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="syaratKetentuanLabel">Syarat dan Ketentuan Garansi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="overflow-y: auto;">
                    <h6 class="text-center font-weight-bold">PT. SOLUSI HARDWARE INDONESIA</h6>
                    <p class="text-center">Jalan Pinangsia Timur No.4S, Taman Sari, 11110</p>
                    <h5 class="text-center font-weight-bold">SURAT EDARAN</h5>
                    <p class="text-center">Nomor : 01/SE/I/2025</p>
                    <h6 class="text-center font-weight-bold">GARANSI PRODUK DAN PEMASANGAN DEPER</h6>

                    <p>Kami dari PT. Solusi Hardware Indonesia menyatakan bahwa kami merupakan Pemilik Resmi dari DEPER®
                        yang berada di Indonesia. DEPER® adalah Brand Pintu Automatic Internasional dan telah berdiri
                        sejak
                        Tahun 2011.</p>

                    <p>Guna meningkatkan pelayanan kami, kami akan memberikan informasi mengenai <b>“Proses Klaim
                            Sertifikat
                            Produk DEPER”</b>, <b>“Syarat dan Ketentuan Garansi”</b>, dan <b>“Garansi Tidak Berlaku,
                            Jika”</b>
                        untuk para mitra kami sekalian.</p>

                    <h6 class="">Berikut ini merupakan <b>langkah-langkah</b> dalam <b>Proses Sertifikat
                            Produk DEPER</b> :</h6>
                    <ol>
                        <li>Mengunjungi laman resmi kami di <a href="https://validasi.deperindonesia.com/"
                                target="_blank">validasi.deperindonesia.com</a>.</li>
                        <li>Melakukan pengisian terhadap kolom-kolom yang tersedia.</li>
                        <li>Mengunggah Foto Pemasangan dengan watermark (Setting > Watermark > Aktifkan Date and Time).
                        </li>
                        <li>Mengunggah Foto Controller dan Motor (Pastikan Nomor Seri yang tertera pada Controller dan
                            Motor
                            terlihat dengan jelas).</li>
                        <li>Melanjutkan pengisian dengan mengisi Tanggal Pembelian beserta dengan Tangga Pemasangan dari
                            Produk.</li>
                        <li>Melakukan pengisian Alamat Lokasi dari Produk terpasang.</li>
                        <li>Memilih Tipe Garansi yang di inginkan.</li>
                        <li>Jika Memilih Tipe Garansi “Klaim Garansi 4 Bulan”, lakukan pengisian Nama Bank, Nomor
                            Rekening,
                            dan Atas Nama Rekening.
                        </li>
                        <li>Proses Klaim Sertifikat Produk DEPER telah berhasil dilakukan, hubungi Sales yang
                            bersangkutan / call
                            center kami untuk konfirmasi lanjutan.</li>
                        <li>Jika telah melakukan langkah-langkah di atas dan dinyatakan bahwa produk anda tidak
                            terdaftar,
                            silahkan hubungi Sales yang bersangkutan / Call Center kami untuk konfirmasi lanjutan.</li>
                    </ol>

                    <h6 class="font-weight-bold">Syarat dan Ketentuan Garansi :</h6>
                    <ol>
                        <li>Garansi Produk dan Pemasangan berlaku selama 1 Tahun terhitung sejak Produk terpasang oleh
                            Pihak
                            DEPER langsung maupun mitra kami.</li>
                        <li>Garansi Produk dan Pemasangan berlaku tepat 14 (empat belas) hari setelah melakukan
                            pengisiian
                            pada laman resmi kami di <a href="https://www.validasi.deperindonesia.com"
                                target="_blank">www.validasi.deperindonesia.com</a>.</li>
                        <li>Cakupan Garansi Produk berlaku untuk Motor dan Control Unit.</li>
                    </ol>

                    <h6 class="font-weight-bold">Garansi Tidak Berlaku, Jika :</h6>
                    <ol>
                        <li>Pemasangan produk dilakukan melalui pihak luar/external.</li>
                        <li>Kerusakan yang di akibatkan oleh paparan air (air hujan,air bocoran ac,dsb), tegangan
                            listrik yang tidak
                            stabil, pemasangan oleh Pihak luar/external yang salah, adanya impact dari luar, dan bencana
                            alam
                            (kebakaran,banjir,sambaran petir, gempa bumi,dsb).</li>
                        <li>Sudah melewati durasi 1 Tahun dari Tanggal Aktif Garansi Produk dan Pemasangan.</li>
                    </ol>

                    <p class="text-left" style="margin-bottom: 50px">Jakarta, 6 Januari 2025</p>
                    <p class="text-left">Hendro Harjono</p>
                    <p class="text-left m-0">Direktur Utama</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = document.getElementById('syaratKetentuanModal');
        if (modal) {
            document.body.appendChild(modal);
        }
    });
</script>
<script>
    document.getElementById('garansiSelect').addEventListener('change', function() {
        var gar4Div = document.querySelector('.gar-4');
        if (this.value == '1') {
            gar4Div.style.display = 'flex';
            document.getElementById('nama_bank').setAttribute('required', 'required');
            document.getElementById('no_rek').setAttribute('required', 'required');
            document.getElementById('rek_atas_nama').setAttribute('required', 'required');
        } else {
            gar4Div.style.display = 'none';
            document.getElementById('nama_bank').removeAttribute('required');
            document.getElementById('no_rek').removeAttribute('required');
            document.getElementById('rek_atas_nama').removeAttribute('required');
        }
    });

</script>


<script>
    function showLoading() {
        document.getElementById('loadingOverlay').style.display = 'block';
    }

</script>

@if (session('status') || session('success') || session('warning') || request()->query('error') == 'post_too_large')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if (session('status') || request()->query('error') == 'post_too_large')
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ request()->query('error') == 'post_too_large' ? 'Ukuran file yang diunggah terlalu besar. Silakan unggah file dengan ukuran lebih kecil.' : session('status') }}",
                confirmButtonColor: '#d33',
            });
        @elseif (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#3085d6',
            });
        @elseif (session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: "{{ session('warning') }}",
                confirmButtonColor: '#f8bb86',
            });
        @endif
    });
</script>
@endif

@endsection