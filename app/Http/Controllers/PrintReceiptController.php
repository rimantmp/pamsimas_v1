<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PrintReceiptController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Invoice $invoice)
    {
        // Pastikan invoice sudah dibayar
        if ($invoice->status !== 'Paid') {
            abort(403, 'Tagihan belum dibayar.');
        }

        $payment = $invoice->payments()->latest()->first();

        $pdf = Pdf::loadView('receipts.pdf', [
            'invoice' => $invoice,
            'payment' => $payment,
            'customer' => $invoice->customer,
        ]);

        return $pdf->stream('Struk-Pembayaran-' . $invoice->id . '.pdf');
    }
}
