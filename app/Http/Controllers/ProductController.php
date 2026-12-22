<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCustomer;
use App\Support\SimpleXlsx;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataProduct = Product::all();
        return view('admin.product', compact('dataProduct'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.product-add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_serial_controller' => 'required|string|max:100|unique:products,no_serial_controller',
            'no_serial_motor' => 'required|string|max:100|unique:products,no_serial_motor',
            'name_product' => 'required|string|max:255',
            'buy_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'no_serial_controller.required' => 'Nomor serial controller wajib diisi.',
            'no_serial_controller.unique' => 'Nomor serial controller sudah terdaftar.',
            'no_serial_motor.required' => 'Nomor serial motor wajib diisi.',
            'no_serial_motor.unique' => 'Nomor serial motor sudah terdaftar.',
            'name_product.required' => 'Nama produk wajib diisi.',
            'buy_date.required' => 'Tanggal pembelian wajib diisi.',
            'buy_date.date' => 'Format tanggal pembelian tidak valid.',
            'description.max' => 'Deskripsi maksimal 255 karakter.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, atau PNG.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        try {
            $image = null;
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $image = time() . '.' . $file->getClientOriginalExtension();
                $targetDir = public_path('product-images');
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                $file->move($targetDir, $image);
            }

            $product = Product::create([
                'code_product' => $this->generateRandomString(5),
                'no_serial_controller' => trim($validated['no_serial_controller']),
                'no_serial_motor' => trim($validated['no_serial_motor']),
                'unique_code' => trim($validated['no_serial_controller']) . '-' . trim($validated['no_serial_motor']),
                'name_product' => trim($validated['name_product']),
                'buy_date' => $validated['buy_date'],
                'description' => $validated['description'] ?? null,
                'image' => $image,
            ]);

            return redirect()->back()->with('success', 'Produk "' . $product->name_product . '" berhasil ditambahkan.');
        } catch (Throwable $e) {
            Log::error('Gagal menambahkan produk: ' . $e->getMessage(), ['exception' => $e]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan produk. Silakan periksa data dan coba lagi.');
        }
    }

    /**
     * Download the Excel import template.
     */
    public function downloadTemplate()
    {
        $templatePath = public_path('template/template_import.xlsx');

        try {
            if (!file_exists($templatePath)) {
                $this->generateImportTemplate($templatePath);
            }

            return response()->download(
                $templatePath,
                'template_import_product.xlsx',
                ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
            );
        } catch (Throwable $e) {
            Log::error('Gagal mengunduh template import produk: ' . $e->getMessage(), ['exception' => $e]);

            return redirect()->back()->with('error', 'Template import gagal diunduh. Silakan coba lagi.');
        }
    }

    /**
     * Import products from an uploaded Excel (.xlsx) or CSV file.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,txt|max:5120',
        ], [
            'file.required' => 'Pilih file Excel (.xlsx) atau CSV terlebih dahulu.',
            'file.file' => 'Upload file tidak valid.',
            'file.mimes' => 'Format file harus .xlsx atau .csv.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        try {
            $uploaded = $request->file('file');
            $extension = strtolower($uploaded->getClientOriginalExtension());
            $path = $uploaded->getRealPath();

            $rows = $extension === 'xlsx'
                ? SimpleXlsx::read($path)
                : $this->readCsvRows($path);

            if (count($rows) < 2) {
                return redirect()->back()->with('error', 'File tidak berisi data produk. Isi minimal satu baris data di bawah baris header.');
            }

            $headers = array_map(
                static fn ($h) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))),
                $rows[0]
            );

            $requiredHeaders = ['no_serial_controller', 'no_serial_motor', 'name_product', 'buy_date'];
            $missingHeaders = array_values(array_diff($requiredHeaders, $headers));

            if ($missingHeaders !== []) {
                return redirect()->back()->with(
                    'error',
                    'Header kolom tidak sesuai template. Kolom wajib yang kurang: ' . implode(', ', $missingHeaders) . '.'
                );
            }

            $colMap = array_flip($headers);
            $inserted = 0;
            $skippedErrors = [];
            $seenControllers = [];
            $seenMotors = [];

            foreach (array_slice($rows, 1) as $offset => $row) {
                $rowNumber = $offset + 2;

                $serialController = trim((string) ($row[$colMap['no_serial_controller']] ?? ''));
                $serialMotor = trim((string) ($row[$colMap['no_serial_motor']] ?? ''));
                $nameProduct = trim((string) ($row[$colMap['name_product']] ?? ''));
                $rawBuyDate = trim((string) ($row[$colMap['buy_date']] ?? ''));
                $description = isset($colMap['description'])
                    ? trim((string) ($row[$colMap['description']] ?? ''))
                    : null;

                if ($serialController === '' && $serialMotor === '' && $nameProduct === '' && $rawBuyDate === '') {
                    continue;
                }

                // Skip sample placeholder row if user left it untouched
                if ($serialController === 'CONTOH-CTRL-001' && $serialMotor === 'CONTOH-MTR-001') {
                    continue;
                }

                if ($serialController === '' || $serialMotor === '' || $nameProduct === '' || $rawBuyDate === '') {
                    $skippedErrors[] = "Baris {$rowNumber}: kolom wajib (no_serial_controller, no_serial_motor, name_product, buy_date) belum lengkap.";
                    continue;
                }

                $buyDate = $this->parseImportDate($rawBuyDate);
                if ($buyDate === null) {
                    $skippedErrors[] = "Baris {$rowNumber}: format tanggal \"{$rawBuyDate}\" tidak valid (gunakan YYYY-MM-DD).";
                    continue;
                }

                if (isset($seenControllers[$serialController]) || Product::where('no_serial_controller', $serialController)->exists()) {
                    $skippedErrors[] = "Baris {$rowNumber}: nomor serial controller \"{$serialController}\" sudah terdaftar.";
                    continue;
                }

                if (isset($seenMotors[$serialMotor]) || Product::where('no_serial_motor', $serialMotor)->exists()) {
                    $skippedErrors[] = "Baris {$rowNumber}: nomor serial motor \"{$serialMotor}\" sudah terdaftar.";
                    continue;
                }

                Product::create([
                    'code_product' => $this->generateRandomString(5),
                    'no_serial_controller' => $serialController,
                    'no_serial_motor' => $serialMotor,
                    'unique_code' => $serialController . '-' . $serialMotor,
                    'name_product' => $nameProduct,
                    'buy_date' => $buyDate,
                    'description' => $description !== '' ? $description : null,
                    'image' => null,
                ]);

                $seenControllers[$serialController] = true;
                $seenMotors[$serialMotor] = true;
                $inserted++;
            }

            if ($inserted === 0 && $skippedErrors === []) {
                return redirect()->back()->with('error', 'Tidak ada baris data yang dapat diimpor. Pastikan data diisi di bawah baris header.');
            }

            if ($inserted > 0 && $skippedErrors !== []) {
                return redirect()->back()
                    ->with('warning', "{$inserted} produk berhasil diimpor, namun " . count($skippedErrors) . ' baris dilewati karena bermasalah.')
                    ->with('import_errors', $skippedErrors);
            }

            if ($inserted === 0) {
                return redirect()->back()
                    ->with('error', 'Import gagal. Semua baris dilewati karena tidak valid atau duplikat.')
                    ->with('import_errors', $skippedErrors);
            }

            return redirect()->back()->with('success', "{$inserted} produk berhasil diimpor.");
        } catch (Throwable $e) {
            Log::error('Gagal mengimpor produk: ' . $e->getMessage(), ['exception' => $e]);

            return redirect()->back()->with('error', 'Gagal memproses file import: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'no_serial_controller' => 'required|string|max:100|unique:products,no_serial_controller,' . $id,
            'no_serial_motor' => 'required|string|max:100|unique:products,no_serial_motor,' . $id,
            'name_product' => 'required|string|max:255',
            'buy_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'no_serial_controller.required' => 'Nomor serial controller wajib diisi.',
            'no_serial_controller.unique' => 'Nomor serial controller sudah digunakan produk lain.',
            'no_serial_motor.required' => 'Nomor serial motor wajib diisi.',
            'no_serial_motor.unique' => 'Nomor serial motor sudah digunakan produk lain.',
            'name_product.required' => 'Nama produk wajib diisi.',
            'buy_date.required' => 'Tanggal pembelian wajib diisi.',
            'buy_date.date' => 'Format tanggal pembelian tidak valid.',
            'description.max' => 'Deskripsi maksimal 255 karakter.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, atau PNG.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        try {
            $product = Product::findOrFail($id);
            $oldUniqueCode = $product->unique_code;
            $oldImage = $product->image;
            $image = $oldImage;
            $uploadedNewImage = false;

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $image = time() . '.' . $file->getClientOriginalExtension();
                $targetDir = public_path('product-images');
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                $file->move($targetDir, $image);
                $uploadedNewImage = true;
            }

            $serialController = trim($validated['no_serial_controller']);
            $serialMotor = trim($validated['no_serial_motor']);
            $newUniqueCode = $serialController . '-' . $serialMotor;

            DB::transaction(function () use ($product, $validated, $serialController, $serialMotor, $oldUniqueCode, $newUniqueCode, $image) {
                $product->update([
                    'no_serial_controller' => $serialController,
                    'no_serial_motor' => $serialMotor,
                    'unique_code' => $newUniqueCode,
                    'name_product' => trim($validated['name_product']),
                    'buy_date' => $validated['buy_date'],
                    'description' => $validated['description'] ?? null,
                    'image' => $image,
                ]);

                if ($oldUniqueCode !== null && $oldUniqueCode !== '' && $oldUniqueCode !== $newUniqueCode) {
                    ProductCustomer::where('unique_code', $oldUniqueCode)->update([
                        'no_serial_controller' => $serialController,
                        'no_serial_motor' => $serialMotor,
                        'unique_code' => $newUniqueCode,
                    ]);
                }
            });

            if ($uploadedNewImage && $oldImage) {
                $oldPath = public_path('product-images/' . $oldImage);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            return redirect()->back()->with('success', 'Produk "' . $product->name_product . '" berhasil diperbarui.');
        } catch (Throwable $e) {
            Log::error('Gagal memperbarui produk: ' . $e->getMessage(), ['exception' => $e]);

            return redirect()->back()->with('error', 'Gagal memperbarui data produk. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $product = Product::findOrFail($id);
            $name = $product->name_product;

            if ($product->image) {
                $oldPath = public_path('product-images/' . $product->image);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $product->delete();

            return redirect()->back()->with('success', 'Produk "' . $name . '" berhasil dihapus.');
        } catch (Throwable $e) {
            Log::error('Gagal menghapus produk: ' . $e->getMessage(), ['exception' => $e]);

            return redirect()->back()->with('error', 'Gagal menghapus data produk. Silakan coba lagi.');
        }
    }

    public function generateImportTemplate(string $filePath): void
    {
        $rows = [
            ['no_serial_controller', 'no_serial_motor', 'name_product', 'buy_date', 'description'],
            ['CONTOH-CTRL-001', 'CONTOH-MTR-001', 'DSL 125B-S', '2026-01-15', 'Contoh baris (boleh dihapus atau ditimpa)'],
        ];

        SimpleXlsx::create($filePath, $rows, [26, 24, 24, 16, 42]);
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function readCsvRows(string $filePath): array
    {
        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            throw new \RuntimeException('File CSV tidak dapat dibaca.');
        }

        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);
            return [];
        }

        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);

        $rows = [];
        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rows[] = array_map(static fn ($v) => trim((string) $v), $data);
        }
        fclose($handle);

        return $rows;
    }

    private function parseImportDate(string $value): ?string
    {
        if (is_numeric($value) && (float) $value > 20000 && (float) $value < 100000) {
            return SimpleXlsx::excelSerialToDate((float) $value);
        }

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y'] as $format) {
            try {
                $dt = Carbon::createFromFormat($format, $value);
                if ($dt !== false && $dt->format($format) === $value) {
                    return $dt->format('Y-m-d');
                }
            } catch (Throwable) {
                // Try next format
            }
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (Throwable) {
            return null;
        }
    }

    public function generateRandomString($length = 8)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }

        return $randomString;
    }
}
