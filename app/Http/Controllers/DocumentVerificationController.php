<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DocumentVerificationController extends Controller
{
    public function verify(Request $request)
    {
        $qrData = $request->get('q');

        if (!$qrData) {
            return view('verification.error', ['message' => 'QR code invalide']);
        }

        try {
            $decoded = json_decode(base64_decode($qrData), true);

            if (!isset($decoded['type']) || !isset($decoded['data']) || !isset($decoded['sig'])) {
                throw new \Exception('Format invalide');
            }

            if (!verifyDocumentSignature($decoded['data'], $decoded['sig'])) {
                throw new \Exception('Signature invalide - Document falsifié');
            }

            return view('verification.success', [
                'documentType' => $decoded['type'],
                'document' => $decoded['data'],
            ]);

        } catch (\Exception $e) {
            return view('verification.error', ['message' => $e->getMessage()]);
        }
    }
}
