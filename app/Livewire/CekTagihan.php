<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithFileUploads;

class CekTagihan extends Component
{
    use WithFileUploads;

    public $meter_number;
    public $customer = null;
    public $unpaidInvoices = [];
    
    // Payment proofs array mapped by invoice ID
    public $paymentProofs = [];

    // Complaint Form
    public $title;
    public $description;
    public $successMessage = '';
    public $paymentSuccessMessage = '';

    public function mount($meter = null)
    {
        if ($meter) {
            $this->meter_number = $meter;
            $this->search();
        }
    }

    public function search()
    {
        $this->validate([
            'meter_number' => 'required',
        ]);

        $this->customer = Customer::where('meter_number', $this->meter_number)->first();
        
        if ($this->customer) {
            $this->loadInvoices();
            $this->successMessage = '';
            $this->paymentSuccessMessage = '';
        } else {
            $this->addError('meter_number', 'Nomor Meter tidak ditemukan.');
            $this->unpaidInvoices = [];
        }
    }

    public function resetSearch()
    {
        $this->reset(['customer', 'meter_number', 'unpaidInvoices', 'paymentProofs', 'title', 'description', 'successMessage', 'paymentSuccessMessage']);
    }

    public function loadInvoices()
    {
        if ($this->customer) {
            $this->unpaidInvoices = Invoice::with('meterReading')
                ->where('customer_id', $this->customer->id)
                ->whereIn('status', ['Unpaid', 'Pending Verification'])
                ->get();
        }
    }

    public function uploadProof($invoiceId)
    {
        if (!isset($this->paymentProofs[$invoiceId])) {
            $this->addError('paymentProofs.' . $invoiceId, 'Silakan pilih file bukti pembayaran terlebih dahulu.');
            return;
        }

        $this->validate([
            'paymentProofs.' . $invoiceId => 'image|max:2048', // max 2MB
        ]);

        $path = $this->paymentProofs[$invoiceId]->store('payment-proofs', 'public');

        $invoice = Invoice::find($invoiceId);
        if ($invoice && $invoice->customer_id === $this->customer->id) {
            $invoice->update([
                'payment_proof' => $path,
                'status' => 'Pending Verification',
            ]);
            
            $this->paymentSuccessMessage = 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi petugas.';
            unset($this->paymentProofs[$invoiceId]);
            $this->loadInvoices();
        }
    }

    public function submitComplaint()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        if ($this->customer) {
            \App\Models\Complaint::create([
                'customer_id' => $this->customer->id,
                'title' => $this->title,
                'description' => $this->description,
                'status' => 'Menunggu',
            ]);
            
            $this->reset(['title', 'description']);
            $this->successMessage = 'Pengaduan berhasil dikirim dan akan segera diproses oleh petugas kami.';
        }
    }

    public function render()
    {
        return view('livewire.cek-tagihan')->layout('components.layouts.app', [
            'title' => 'Cek Tagihan — PAMSIMAS Pattengko'
        ]);
    }
}
