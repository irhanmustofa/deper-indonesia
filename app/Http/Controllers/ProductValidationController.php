<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Mail\ValidationProduct;
use App\Models\ExampleImage;
use App\Models\ProductCustomer;
use Illuminate\Support\Facades\Mail;

class ProductValidationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataFotoMotor = ExampleImage::where('nama_gambar', 'foto_motor')->first();
        $dataFotoController = ExampleImage::where('nama_gambar', 'foto_controller')->first();
        $dataFotoPemasangan = ExampleImage::where('nama_gambar', 'foto_pemasangan')->first();
        return view('guest.form-validation', compact('dataFotoMotor', 'dataFotoController', 'dataFotoPemasangan'));
    }

    public function cekValidation(Request $request)
    {
        $message = [
            'required' => 'Kolom :attribute wajib diisi',
            'email' => 'Kolom :attribute harus berupa email',
            'image' => 'Kolom :attribute harus berupa file gambar',
            'mimes' => 'Kolom :attribute harus berupa file dengan tipe: :values.',
        ];

        // Add conditional required fields for garansi type
        $validationRules = [
            'no_serial_controller' => 'required',
            'no_serial_motor' => 'required',
            'nama_pembeli' => 'required',
            'email' => 'required|email',
            'no_hp' => 'required',
            'foto_pemasangan' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'foto_controller' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'foto_motor' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'video_pemasangan' => 'required|file|mimes:mp4,webm,ogg',
            'tanggal_pembelian' => 'required|date',
            'tanggal_pemasangan' => 'required|date',
            'alamat' => 'required',
            'status_garansi' => 'required|in:1,2', // Only allow 1 or 2
        ];

        // If garansi type is 1 (4 months), require bank details
        if ($request->status_garansi == 1) {
            $validationRules['nama_bank'] = 'required';
            $validationRules['no_rek'] = 'required';
            $validationRules['rek_atas_nama'] = 'required';
        }

        // Validate the request - this will automatically redirect back if fails
        $validatedData = $request->validate($validationRules, $message);

        // Check if product already registered
        $uniqueCode = $request->no_serial_controller . '-' . $request->no_serial_motor;
        $dataCustomer = ProductCustomer::where('unique_code', $uniqueCode)->first();

        if ($dataCustomer) {
            return redirect()->back()
                ->withInput()
                ->with('warning', 'Produk anda sudah pernah didaftarkan. Silahkan hubungi Customer Care.');
        }

        // Check if product exists in master database
        $dataProduct = Product::where('unique_code', $uniqueCode)->first();
        $status = $dataProduct ? 1 : 0;
        $statusMilik = 0; // Assuming this is some status flag

        // Handle file uploads
        $imagePemasangan = $this->uploadFile($request->file('foto_pemasangan'), 'foto-pemasangan', $request->nama_pembeli, 'FotoPemasangan');
        $imageController = $this->uploadFile($request->file('foto_controller'), 'foto-controller', $request->nama_pembeli, 'FotoController');
        $imageMotor = $this->uploadFile($request->file('foto_motor'), 'foto-motor', $request->nama_pembeli, 'FotoMotor');
        $videoPemasangan = $this->uploadFile($request->file('video_pemasangan'), 'video-pemasangan', $request->nama_pembeli, 'VideoPemasangan');

        // Create customer record
        $customer = ProductCustomer::create([
            'no_serial_controller' => $request->no_serial_controller,
            'no_serial_motor' => $request->no_serial_motor,
            'unique_code' => $uniqueCode,
            'nama_pembeli' => $request->nama_pembeli,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'foto_pemasangan' => $imagePemasangan,
            'foto_controller' => $imageController,
            'foto_motor' => $imageMotor,
            'video_pemasangan' => $videoPemasangan,
            'tanggal_pembelian' => $request->tanggal_pembelian,
            'tanggal_pemasangan' => $request->tanggal_pemasangan,
            'alamat' => $request->alamat,
            'status' => $status,
            'status_milik' => $statusMilik,
            'status_garansi' => $request->status_garansi,
            'no_rek' => $request->no_rek,
            'rek_atas_nama' => $request->rek_atas_nama,
            'nama_bank' => $request->nama_bank,
        ]);

        // Return appropriate response
        if ($status == 1) {
            return redirect()->back()
                ->with('success', 'Produk berhasil didaftarkan. Silahkan cek email anda untuk melihat hasil validasi produk.');
        } else {
            return redirect()->back()
                ->with('status', 'Kami perlu memvalidasi lebih lanjut produk ini. Silahkan menghubungi Customer Care kami.');
        }
    }

    // Helper function for file uploads
    private function uploadFile($file, $folder, $name, $prefix)
    {
        if ($file) {
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '-' . $name . '-' . $prefix . '.' . $extension;
            $file->move(public_path($folder), $filename);
            return $filename;
        }
        return null;
    }

    public function result(Request $request, $id)
    {
        $controller = $request->no_serial_controller;
        $motor = $request->no_serial_motor;
        $dataProduct = Product::where('unique_code', $controller . '-' . $motor)->first();
        $productCustomer = ProductCustomer::where('id', $id)->first();
        // dd($productCustomer);
        return view('guest.result-validation', compact('id', 'dataProduct', 'productCustomer'));
    }

    public function resultFalse(Request $request, $id)
    {
        $controller = $request->no_serial_controller;
        $motor = $request->no_serial_motor;
        $dataProduct = Product::where('unique_code', $controller . '-' . $motor)->first();
        // dd($dataProduct);
        return view('guest.result-validation-false', compact('id', 'dataProduct'));
    }

    public function getCerificate($id)
    {
        $productCustomer = ProductCustomer::where('id', $id)->first();
        $controller = $productCustomer->no_serial_controller;
        $motor = $productCustomer->no_serial_motor;
        $dataProduct = Product::where('unique_code', $controller . '-' . $motor)->first();
        // dd($dataProduct);

        return view('guest.certificate', compact('dataProduct', 'id', 'productCustomer'));

    }
    public function getCerificate2($id)
    {
        $productCustomer = ProductCustomer::where('id', $id)->first();
        $controller = $productCustomer->no_serial_controller;
        $motor = $productCustomer->no_serial_motor;
        $dataProduct = Product::where('unique_code', $controller . '-' . $motor)->first();
        // dd($dataProduct);

        return view('guest.certificate2', compact('dataProduct', 'id', 'productCustomer'));

    }

    public function updateCerificate4(Request $request, $id)
    {
        $productCustomer = ProductCustomer::where('id', $id)->first();
        $productCustomer->update([
            'status_garansi' => $request->status_garansi,
        ]);

        return redirect()->route('certificate', ['id' => $id]);
    }

    public function updateCerificate2(Request $request, $id)
    {
        $productCustomer = ProductCustomer::where('id', $id)->first();
        $productCustomer->update([
            'status_garansi' => $request->status_garansi,
        ]);

        return redirect()->route('certificate2', ['id' => $id]);
    }
}