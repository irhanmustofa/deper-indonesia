@extends('admin.layouts.main')
@section('title', 'Product')
@section('content')

<div class="page-content">

    <nav class="page-breadcrumb">
        <h5>Product</h5>
    </nav>

    @include('admin.partials.feedback-alerts')

    <!-- Modal Import -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Import Data Produk dari Excel</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="importProductForm" action="/importProduct" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="p-3 rounded border bg-light mb-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-semibold text-dark">Template Import (.xlsx)</div>
                                    <small class="text-muted d-block">
                                        Kolom: <code>no_serial_controller</code>, <code>no_serial_motor</code>,
                                        <code>name_product</code>, <code>buy_date</code>, <code>description</code>
                                    </small>
                                </div>
                                <a href="{{ route('product.downloadTemplate') }}"
                                    download="template_import_product.xlsx"
                                    class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                                    <i data-feather="download" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                                    <span>Download Template</span>
                                </a>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="fileUpload" class="form-label">Pilih File Excel (.xlsx atau .csv)</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror"
                                id="fileUpload" name="file" accept=".xlsx,.csv" required
                                aria-describedby="fileUploadHelp">
                            <div id="fileUploadHelp" class="form-text">
                                Format tanggal pada kolom <code>buy_date</code>: <code>YYYY-MM-DD</code> (contoh: <code>2026-01-15</code>). Maksimal 5 MB.
                            </div>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="importSubmitBtn" class="btn btn-primary">Upload &amp; Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h6 class="card-title mb-0">Data Product</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="/addProduct" class="btn btn-outline-primary d-inline-flex align-items-center gap-1">
                                <i data-feather="plus" style="width: 16px; height: 16px;" aria-hidden="true"></i>
                                <span>Tambah Produk</span>
                            </a>
                            <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-1" data-bs-toggle="modal"
                                data-bs-target="#staticBackdrop">
                                <i data-feather="upload" style="width: 16px; height: 16px;" aria-hidden="true"></i>
                                <span>Import Data</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No Serial Controller</th>
                                    <th>No Serial Motor</th>
                                    <th>Name</th>
                                    <th>Buy Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataProduct as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->no_serial_controller }}</td>
                                    <td>{{ $item->no_serial_motor }}</td>
                                    <td>{{ $item->name_product }}</td>
                                    <td>{{ $item->buy_date }}</td>
                                    <td>
                                        <div class="d-flex">
                                            <button class="btn btn-warning me-2" data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $item->id }}">Edit</button>
                                            <!-- Modal -->
                                            <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1"
                                                aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5" id="editModalLabel{{ $item->id }}">Edit
                                                                Produk
                                                            </h1>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                        </div>
                                                        <form class="edit-product-form" action="/updateProduct/{{ $item->id }}" method="POST"
                                                            enctype="multipart/form-data">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label for="edit_no_serial_controller_{{ $item->id }}"
                                                                        class="form-label">Nomor Serial Controller <span class="text-danger" aria-hidden="true">*</span></label>
                                                                    <input type="text" name="no_serial_controller"
                                                                        id="edit_no_serial_controller_{{ $item->id }}"
                                                                        class="form-control"
                                                                        autocomplete="off"
                                                                        required
                                                                        value="{{ $item->no_serial_controller }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="edit_no_serial_motor_{{ $item->id }}"
                                                                        class="form-label">Nomor Serial Motor <span class="text-danger" aria-hidden="true">*</span></label>
                                                                    <input type="text" name="no_serial_motor"
                                                                        id="edit_no_serial_motor_{{ $item->id }}"
                                                                        class="form-control"
                                                                        autocomplete="off"
                                                                        required
                                                                        value="{{ $item->no_serial_motor }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="edit_name_product_{{ $item->id }}"
                                                                        class="form-label">Nama Produk <span class="text-danger" aria-hidden="true">*</span></label>
                                                                    <input type="text" name="name_product"
                                                                        id="edit_name_product_{{ $item->id }}"
                                                                        class="form-control"
                                                                        required
                                                                        value="{{ $item->name_product }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="edit_buy_date_{{ $item->id }}"
                                                                        class="form-label">Tanggal Pembelian <span class="text-danger" aria-hidden="true">*</span></label>
                                                                    <input type="date" name="buy_date"
                                                                        id="edit_buy_date_{{ $item->id }}"
                                                                        class="form-control"
                                                                        required
                                                                        value="{{ $item->buy_date }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="edit_description_{{ $item->id }}"
                                                                        class="form-label">Deskripsi <span class="text-muted fw-normal">(Opsional)</span></label>
                                                                    <textarea class="form-control" name="description"
                                                                        id="edit_description_{{ $item->id }}"
                                                                        rows="3">{{ $item->description }}</textarea>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="edit_image_{{ $item->id }}"
                                                                        class="form-label">Gambar Produk <span class="text-muted fw-normal">(Opsional)</span></label>
                                                                    @if ($item->image)
                                                                    <div class="my-2">
                                                                        <img src="{{ asset('product-images/' . $item->image) }}"
                                                                            alt="Foto {{ $item->name_product }}" width="100" height="100"
                                                                            style="object-fit: cover; border-radius: 4px;">
                                                                    </div>
                                                                    @endif
                                                                    <input type="file" name="image"
                                                                        id="edit_image_{{ $item->id }}"
                                                                        accept=".jpg,.jpeg,.png"
                                                                        class="form-control">
                                                                    <div class="form-text">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-primary edit-submit-btn">Simpan Perubahan</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <form action="/deleteProduct/{{ $item->id }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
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

@push('scripts')
<script>
    (function () {
        var importForm = document.getElementById('importProductForm');
        var importBtn = document.getElementById('importSubmitBtn');
        if (importForm && importBtn) {
            importForm.addEventListener('submit', function () {
                importBtn.disabled = true;
                importBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Mengimpor...';
            });
        }

        document.querySelectorAll('.edit-product-form').forEach(function (editForm) {
            editForm.addEventListener('submit', function () {
                var btn = editForm.querySelector('.edit-submit-btn');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';
                }
            });
        });
    })();
</script>
@endpush
