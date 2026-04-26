<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    
    <!-- Cek Tagihan Section -->
    <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-blue-500">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Cek Tagihan Air</h2>
        
        <form wire:submit.prevent="search" class="mb-6">
            <div class="mb-4">
                <label for="meter_number" class="block text-sm font-medium text-gray-700">Nomor Meter Pelanggan</label>
                <div class="mt-1 flex rounded-md shadow-sm">
                    <input type="text" wire:model="meter_number" id="meter_number" class="flex-1 min-w-0 block w-full px-3 py-2 rounded-none rounded-l-md sm:text-sm border-gray-300 border focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 10293847">
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-r-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cek
                    </button>
                </div>
                @error('meter_number') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </form>

        @if($customer)
            <div class="bg-gray-50 p-4 rounded-md border border-gray-200 mb-6">
                <h3 class="text-md font-semibold text-gray-800 mb-2">Informasi Pelanggan</h3>
                <table class="w-full text-sm">
                    <tr><td class="py-1 text-gray-600 w-1/3">Nama</td><td class="font-medium">: {{ $customer->name }}</td></tr>
                    <tr><td class="py-1 text-gray-600">No. Meter</td><td class="font-medium">: {{ $customer->meter_number }}</td></tr>
                    <tr><td class="py-1 text-gray-600">Alamat</td><td class="font-medium">: {{ $customer->dusun }}, {{ $customer->kecamatan }}</td></tr>
                    <tr><td class="py-1 text-gray-600">Golongan</td><td class="font-medium">: {{ $customer->category->name }}</td></tr>
                </table>
            </div>

            <div class="mt-6">
                <h3 class="text-md font-semibold text-gray-800 mb-3">Tagihan Belum Dibayar</h3>
                @if(count($unpaidInvoices) > 0)
                    <div class="space-y-4">
                        @foreach($unpaidInvoices as $invoice)
                            <div class="bg-red-50 border border-red-200 p-4 rounded-md">
                                <div class="flex justify-between items-center border-b border-red-200 pb-2 mb-2">
                                    <span class="font-semibold text-red-800">
                                        Bulan {{ date('F Y', mktime(0, 0, 0, $invoice->meterReading->period_month, 1, $invoice->meterReading->period_year)) }}
                                    </span>
                                    <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full font-semibold">Belum Lunas</span>
                                </div>
                                <div class="flex justify-between text-sm mb-1 text-gray-700">
                                    <span>Meter Awal - Akhir:</span>
                                    <span>{{ $invoice->meterReading->start_meter }} - {{ $invoice->meterReading->end_meter }}</span>
                                </div>
                                <div class="flex justify-between text-sm mb-1 text-gray-700">
                                    <span>Pemakaian (m³):</span>
                                    <span>{{ $invoice->meterReading->end_meter - $invoice->meterReading->start_meter }}</span>
                                </div>
                                <div class="flex justify-between text-sm mb-1 text-gray-700">
                                    <span>Jatuh Tempo:</span>
                                    <span>{{ $invoice->due_date->format('d/m/Y') }}</span>
                                </div>
                                <div class="flex justify-between font-bold text-lg mt-3 text-red-600">
                                    <span>Total Tagihan:</span>
                                    <span>Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-green-50 border border-green-200 p-4 rounded-md text-center text-green-700">
                        Tidak ada tagihan yang belum dibayar. Terima kasih!
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- Form Pengaduan Section -->
    <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-yellow-500 {{ !$customer ? 'opacity-50 pointer-events-none' : '' }}">
        <h2 class="text-xl font-semibold mb-2 text-gray-800">Layanan Pengaduan</h2>
        <p class="text-sm text-gray-500 mb-6">Silakan cek tagihan terlebih dahulu untuk mengaktifkan form ini.</p>

        @if($successMessage)
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ $successMessage }}</span>
            </div>
        @endif

        <form wire:submit.prevent="submitComplaint">
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700">Topik Pengaduan</label>
                <input type="text" wire:model="title" id="title" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Contoh: Pipa bocor di depan rumah">
                @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Detail Laporan</label>
                <textarea wire:model="description" id="description" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Jelaskan detail keluhan Anda..."></textarea>
                @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 disabled:opacity-50" {{ !$customer ? 'disabled' : '' }}>
                Kirim Pengaduan
            </button>
        </form>
    </div>

</div>
