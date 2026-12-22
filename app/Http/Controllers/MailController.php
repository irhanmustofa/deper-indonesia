<?php

namespace App\Http\Controllers;

use App\Mail\MailFalse;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Mail\ValidationProduct;
use App\Models\ProductCustomer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function sendEmailWithAttachment($id)
    {
        $dataCustomer = ProductCustomer::find($id);
        $email = $dataCustomer->email;
        $unique_code = $dataCustomer->unique_code;
        $dataProduct = Product::where('unique_code', $unique_code)->first();
        $data = [
            'id' => $id,
            'email' => $dataCustomer->email,
            'nama_pembeli' => $dataCustomer->nama_pembeli,
            'no_serial_controller' => $dataCustomer->no_serial_controller,
            'no_serial_motor' => $dataCustomer->no_serial_motor,
            'tanggal_pembelian' => $dataCustomer->tanggal_pembelian,
            'tanggal_pemasangan' => $dataCustomer->tanggal_pemasangan,
            'status_garansi' => $dataCustomer->status_garansi,
        ];

        if ($dataCustomer->status_garansi == 1) {
            $pdf = PDF::loadView('admin.pdf', compact('dataCustomer', 'dataProduct'))->setPaper('a4', 'landscape');
        } else {
            $pdf = PDF::loadView('admin.sertiftahun', compact('dataCustomer', 'dataProduct'))->setPaper('a4', 'landscape');
        }

        $pdfPath = storage_path("app/sertifikat-deper-{$id}.pdf");
        $pdf->save($pdfPath);
        Mail::to($email)->send(new ValidationProduct($data, $pdfPath));

        // Hapus file PDF setelah dikirim
        if (file_exists($pdfPath)) {
            unlink($pdfPath);
        }

        $dataCustomer->update([
            'status_sertif' => 1,
        ]);

        return back()->with('success', 'Berhasil Terkirim!');

    }

    public function sendEmailLink($id)
    {
        $dataCustomer = ProductCustomer::find($id);
        $email = $dataCustomer->email;
        $url = env('APP_URL');

        $data = [
            'id' => $id,
            'nama_pembeli' => $dataCustomer->nama_pembeli,
            'no_serial_controller' => $dataCustomer->no_serial_controller,
            'no_serial_motor' => $dataCustomer->no_serial_motor,
            'tanggal_pembelian' => $dataCustomer->tanggal_pembelian,
            'status_garansi' => $dataCustomer->status_garansi,
            'url' => env('APP_URL'),
        ];

        $batas_garansi = "";
        if ($dataCustomer->status_garansi == 1) {
            $batas_garansi = date('Y-m-d', strtotime($dataCustomer->tanggal_pembelian . ' + 4 month'));
        } else {
            $batas_garansi = date('Y-m-d', strtotime($dataCustomer->tanggal_pembelian . ' + 2 year'));
        }

        $dataCustomer->update([
            'status_sertif' => 1,
            'batas_garansi' => $batas_garansi,
        ]);

        Mail::to($email)->send(new ValidationProduct($data));

        return back()->with('success', 'Berhasil Terkirim!');
    }

    public function sendEmailFalse($id)
    {
        $dataCustomer = ProductCustomer::find($id);
        $email = $dataCustomer->email;
        $url = env('APP_URL');

        $data = [
            'id' => $id,
            'nama_pembeli' => $dataCustomer->nama_pembeli,
            'no_serial_controller' => $dataCustomer->no_serial_controller,
            'no_serial_motor' => $dataCustomer->no_serial_motor,
            'tanggal_pembelian' => $dataCustomer->tanggal_pembelian,
            'status_garansi' => $dataCustomer->status_garansi,
            'url' => env('APP_URL'),
        ];

        Mail::to($email)->send(new MailFalse($data));

        $dataCustomer->update([
            'status_sertif' => 2,
        ]);

        return redirect()->route('customerProduct')->with('success', 'Berhasil Terkirim!');
    }
}