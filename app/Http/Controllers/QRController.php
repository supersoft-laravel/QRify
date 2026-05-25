<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class QRController extends Controller
{
    /**
     * Show the QR Code Generator home page.
     */
    public function index()
    {
        return view('qrcode.index');
    }

    /**
     * Generate a QR code from the submitted URL.
     */
    public function generate(Request $request)
    {
        // Validate the URL input
        $validated = $request->validate([
            'url' => [
                'required',
                'url',
                'max:2048',
            ],
        ], [
            'url.required' => 'Please enter a URL to generate a QR code.',
            'url.url'      => 'The URL you entered is not valid. Please include http:// or https://',
            'url.max'      => 'The URL is too long (max 2048 characters).',
        ]);

        $url = $validated['url'];

        // Generate QR code as base64 SVG (400x400, high error correction)
        $qrSvg = QrCode::format('svg')
            ->size(400)
            ->errorCorrection('H')
            ->margin(2)
            ->generate($url);

        $dataUri = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);

        return view('qrcode.index', [
            'dataUri' => $dataUri,
            'url'      => $url,
            'success'  => true,
        ]);
    }

    public function downloadPdf(Request $request)
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
        ]);

        $url = $validated['url'];

        $qrSvg = QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->margin(2)
            ->generate($url);

        $dataUri = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);

        $pdf = Pdf::loadView('qrcode.pdf', [
            'dataUri' => $dataUri,
            'url' => $url,
        ]);

        return $pdf->download('qr-code.pdf');
    }
}
