@php
    $importErrors = session('import_errors', []);
@endphp

@if (session('success'))
    <div class="app-alert app-alert--success mb-4" role="status" aria-live="polite">
        <div class="app-alert__icon" aria-hidden="true">
            <i data-feather="check-circle"></i>
        </div>
        <div class="app-alert__body">
            <div class="app-alert__title">Berhasil</div>
            <p class="app-alert__text">{{ session('success') }}</p>
            @if (!empty($showProductListLink))
                <div class="mt-2">
                    <a href="/product" class="app-alert__link">Lihat Daftar Produk</a>
                </div>
            @endif
        </div>
        <button type="button" class="app-alert__close" data-alert-close aria-label="Tutup notifikasi">
            <i data-feather="x" aria-hidden="true"></i>
        </button>
    </div>
@endif

@if (session('warning'))
    <div class="app-alert app-alert--warning mb-4" role="status" aria-live="polite">
        <div class="app-alert__icon" aria-hidden="true">
            <i data-feather="alert-triangle"></i>
        </div>
        <div class="app-alert__body">
            <div class="app-alert__title">Sebagian Data Dilewati</div>
            <p class="app-alert__text">{{ session('warning') }}</p>
            @if (!empty($importErrors))
                <ul class="app-alert__list mt-2 mb-0">
                    @foreach (array_slice($importErrors, 0, 10) as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                    @if (count($importErrors) > 10)
                        <li>Dan {{ count($importErrors) - 10 }} baris lainnya.</li>
                    @endif
                </ul>
            @endif
        </div>
        <button type="button" class="app-alert__close" data-alert-close aria-label="Tutup notifikasi">
            <i data-feather="x" aria-hidden="true"></i>
        </button>
    </div>
@endif

@if (session('error'))
    <div class="app-alert app-alert--error mb-4" role="alert" aria-live="assertive">
        <div class="app-alert__icon" aria-hidden="true">
            <i data-feather="alert-circle"></i>
        </div>
        <div class="app-alert__body">
            <div class="app-alert__title">Gagal</div>
            <p class="app-alert__text">{{ session('error') }}</p>
            @if (!empty($importErrors))
                <ul class="app-alert__list mt-2 mb-0">
                    @foreach (array_slice($importErrors, 0, 10) as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                    @if (count($importErrors) > 10)
                        <li>Dan {{ count($importErrors) - 10 }} baris lainnya.</li>
                    @endif
                </ul>
            @endif
        </div>
        <button type="button" class="app-alert__close" data-alert-close aria-label="Tutup notifikasi">
            <i data-feather="x" aria-hidden="true"></i>
        </button>
    </div>
@endif

@if ($errors->any())
    <div class="app-alert app-alert--error mb-4" role="alert" aria-live="assertive">
        <div class="app-alert__icon" aria-hidden="true">
            <i data-feather="alert-circle"></i>
        </div>
        <div class="app-alert__body">
            <div class="app-alert__title">Gagal Menyimpan Data</div>
            <p class="app-alert__text">Periksa kembali kolom berikut sebelum mengirim ulang:</p>
            <ul class="app-alert__list mt-2 mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="app-alert__close" data-alert-close aria-label="Tutup notifikasi">
            <i data-feather="x" aria-hidden="true"></i>
        </button>
    </div>
@endif
