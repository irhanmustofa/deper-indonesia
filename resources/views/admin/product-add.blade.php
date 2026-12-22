@extends('admin.layouts.main')
@section('title', 'Add Product')
@section('content')

<div class="page-content">
    <nav class="page-breadcrumb d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h5 class="mb-0">Tambah Produk</h5>
        <a href="/product" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i data-feather="arrow-left" style="width: 15px; height: 15px;" aria-hidden="true"></i>
            <span>Daftar Produk</span>
        </a>
    </nav>

    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8 col-xl-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h6 class="card-title mb-3">Form Input Produk</h6>

                    @include('admin.partials.feedback-alerts', ['showProductListLink' => true])

                    <div id="clientErrorAlert" class="app-alert app-alert--error mb-4 d-none" role="alert" aria-live="assertive">
                        <div class="app-alert__icon" aria-hidden="true">
                            <i data-feather="alert-circle"></i>
                        </div>
                        <div class="app-alert__body">
                            <div class="app-alert__title">Form Belum Lengkap</div>
                            <p class="app-alert__text" id="clientErrorSummary">Periksa kembali kolom yang ditandai merah.</p>
                            <ul class="app-alert__list mt-2 mb-0" id="clientErrorList"></ul>
                        </div>
                        <button type="button" class="app-alert__close" id="closeClientErrorAlert" aria-label="Tutup notifikasi">
                            <i data-feather="x" aria-hidden="true"></i>
                        </button>
                    </div>

                    <form id="addProductForm" class="forms-sample" action="/addProduct" method="POST"
                        enctype="multipart/form-data" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="no_serial_controller" class="form-label">
                                Nomor Serial Controller <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <input type="text" name="no_serial_controller" id="no_serial_controller"
                                class="form-control @error('no_serial_controller') is-invalid @enderror"
                                value="{{ old('no_serial_controller') }}"
                                autocomplete="off"
                                placeholder="Contoh: C2407240901"
                                required
                                aria-required="true"
                                @error('no_serial_controller') aria-invalid="true" aria-describedby="no_serial_controller_error" @enderror>
                            <div id="no_serial_controller_error" class="invalid-feedback">
                                @error('no_serial_controller') {{ $message }} @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="no_serial_motor" class="form-label">
                                Nomor Serial Motor <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <input type="text" name="no_serial_motor" id="no_serial_motor"
                                class="form-control @error('no_serial_motor') is-invalid @enderror"
                                value="{{ old('no_serial_motor') }}"
                                autocomplete="off"
                                placeholder="Contoh: M2407240901"
                                required
                                aria-required="true"
                                @error('no_serial_motor') aria-invalid="true" aria-describedby="no_serial_motor_error" @enderror>
                            <div id="no_serial_motor_error" class="invalid-feedback">
                                @error('no_serial_motor') {{ $message }} @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="name_product" class="form-label">
                                Nama Produk <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <input type="text" name="name_product" id="name_product"
                                class="form-control @error('name_product') is-invalid @enderror"
                                value="{{ old('name_product') }}"
                                placeholder="Contoh: DSL 125B-S"
                                required
                                aria-required="true"
                                @error('name_product') aria-invalid="true" aria-describedby="name_product_error" @enderror>
                            <div id="name_product_error" class="invalid-feedback">
                                @error('name_product') {{ $message }} @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="buy_date" class="form-label">
                                Tanggal Pembelian <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <input type="date" name="buy_date" id="buy_date"
                                class="form-control @error('buy_date') is-invalid @enderror"
                                value="{{ old('buy_date') }}"
                                required
                                aria-required="true"
                                @error('buy_date') aria-invalid="true" aria-describedby="buy_date_error" @enderror>
                            <div id="buy_date_error" class="invalid-feedback">
                                @error('buy_date') {{ $message }} @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi <span class="text-muted fw-normal">(Opsional)</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                name="description" id="description" rows="3"
                                placeholder="Tambahkan catatan produk jika diperlukan">{{ old('description') }}</textarea>
                            <div id="description_error" class="invalid-feedback">
                                @error('description') {{ $message }} @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label">Gambar Produk <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="file" name="image" id="image"
                                accept=".jpg,.jpeg,.png"
                                class="form-control @error('image') is-invalid @enderror"
                                aria-describedby="image_help">
                            <div id="image_help" class="form-text">Format JPG, JPEG, atau PNG. Ukuran maksimal 2 MB.</div>
                            <div id="image_error" class="invalid-feedback">
                                @error('image') {{ $message }} @enderror
                            </div>
                        </div>

                        <button type="submit" id="submitProductBtn" class="btn btn-primary app-submit-btn w-100">
                            Simpan Produk
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('addProductForm');
        if (!form) {
            return;
        }

        var submitBtn = document.getElementById('submitProductBtn');
        var clientAlert = document.getElementById('clientErrorAlert');
        var clientErrorList = document.getElementById('clientErrorList');
        var closeClientAlertBtn = document.getElementById('closeClientErrorAlert');

        if (closeClientAlertBtn) {
            closeClientAlertBtn.addEventListener('click', function () {
                clientAlert.classList.add('d-none');
            });
        }

        var fieldRules = [
            { id: 'no_serial_controller', message: 'Nomor serial controller wajib diisi.' },
            { id: 'no_serial_motor', message: 'Nomor serial motor wajib diisi.' },
            { id: 'name_product', message: 'Nama produk wajib diisi.' },
            { id: 'buy_date', message: 'Tanggal pembelian wajib diisi.' }
        ];

        function clearFieldError(input) {
            input.classList.remove('is-invalid');
            input.removeAttribute('aria-invalid');
            var errEl = document.getElementById(input.id + '_error');
            if (errEl) {
                errEl.textContent = '';
            }
        }

        function setFieldError(input, message) {
            input.classList.add('is-invalid');
            input.setAttribute('aria-invalid', 'true');
            var errEl = document.getElementById(input.id + '_error');
            if (errEl) {
                errEl.textContent = message;
            }
        }

        fieldRules.forEach(function (rule) {
            var el = document.getElementById(rule.id);
            if (el) {
                el.addEventListener('input', function () {
                    if (el.value.trim() !== '') {
                        clearFieldError(el);
                    }
                });
            }
        });

        var imageInput = document.getElementById('image');
        if (imageInput) {
            imageInput.addEventListener('change', function () {
                clearFieldError(imageInput);
            });
        }

        form.addEventListener('submit', function (event) {
            var errors = [];
            var firstInvalid = null;

            fieldRules.forEach(function (rule) {
                var input = document.getElementById(rule.id);
                if (!input) {
                    return;
                }
                if (input.value.trim() === '') {
                    setFieldError(input, rule.message);
                    errors.push(rule.message);
                    if (!firstInvalid) {
                        firstInvalid = input;
                    }
                } else {
                    clearFieldError(input);
                }
            });

            if (imageInput && imageInput.files && imageInput.files.length > 0) {
                var file = imageInput.files[0];
                var allowedExt = ['jpg', 'jpeg', 'png'];
                var ext = file.name.split('.').pop().toLowerCase();
                if (allowedExt.indexOf(ext) === -1) {
                    var extMsg = 'Gambar harus berformat JPG, JPEG, atau PNG.';
                    setFieldError(imageInput, extMsg);
                    errors.push(extMsg);
                    if (!firstInvalid) {
                        firstInvalid = imageInput;
                    }
                } else if (file.size > 2 * 1024 * 1024) {
                    var sizeMsg = 'Ukuran gambar maksimal 2 MB.';
                    setFieldError(imageInput, sizeMsg);
                    errors.push(sizeMsg);
                    if (!firstInvalid) {
                        firstInvalid = imageInput;
                    }
                } else {
                    clearFieldError(imageInput);
                }
            }

            if (errors.length > 0) {
                event.preventDefault();
                clientErrorList.innerHTML = '';
                errors.forEach(function (msg) {
                    var li = document.createElement('li');
                    li.textContent = msg;
                    clientErrorList.appendChild(li);
                });
                clientAlert.classList.remove('d-none');

                var toastMsg = errors[0];
                if (errors.length > 1) {
                    toastMsg += ' (+' + (errors.length - 1) + ' kolom lainnya)';
                }
                if (window.AppFeedback) {
                    window.AppFeedback.showToast('error', 'Form Belum Lengkap', toastMsg);
                }

                if (firstInvalid) {
                    firstInvalid.focus();
                }
                return;
            }

            clientAlert.classList.add('d-none');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan produk...';
            }
        });
    })();
</script>
@endpush
