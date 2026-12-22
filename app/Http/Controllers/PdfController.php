<?php

namespace App\Http\Controllers;

use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\TextPart;
use Symfony\Component\Mime\Part\HtmlPart;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;


class PdfController extends Controller
{
    public function generatePDF()
    {

        set_time_limit(300);
        ini_set('memory_limit', '512M');
        $data = [
            'title' => 'Welcome to Laravel DomPDF',
            'content' => 'This is a sample PDF generated using DomPDF with Laravel.'
        ];

        $pdf = PDF::loadView('admin.pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->download('pdf_file.pdf');
    }
}