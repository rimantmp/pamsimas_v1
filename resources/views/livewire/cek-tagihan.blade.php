<div class="min-h-screen flex flex-col bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="/" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 bg-pamsimas-blue rounded-xl flex items-center justify-center shadow-md">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2c0 0-8 9.5-8 14a8 8 0 0016 0C20 11.5 12 2 12 2z"/></svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-display font-bold text-base leading-tight text-gray-900">PAMSIMAS</span>
                        <span class="text-[10px] font-semibold text-pamsimas-blue tracking-widest uppercase -mt-0.5">Pattengko</span>
                    </div>
                </a>
                <a href="/" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-600 hover:text-pamsimas-blue hover:bg-blue-50 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </nav>

    @if(!$customer)
    <!-- SEARCH SECTION -->
    <section class="flex-grow flex items-center justify-center py-16 px-4">
        <div class="w-full max-w-lg">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-50 text-pamsimas-blue rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <h1 class="font-display text-3xl md:text-4xl font-extrabold text-gray-900 mb-3">Cek Tagihan Air</h1>
                <p class="text-gray-500 text-sm max-w-md mx-auto">Masukkan nomor meter yang terdaftar untuk melihat detail rincian tagihan air Anda.</p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-xl border border-gray-100">
                <form wire:submit.prevent="search" class="space-y-5">
                    <div>
                        <label for="meter_number" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Meter Pelanggan</label>
                        <div class="relative">
                            <input type="text" wire:model="meter_number" id="meter_number" class="block w-full rounded-xl border-gray-300 py-3.5 pl-4 pr-10 text-gray-900 shadow-sm focus:border-pamsimas-blue focus:ring-pamsimas-blue sm:text-sm font-medium transition bg-gray-50 hover:bg-white" placeholder="Contoh: 10293847">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                        </div>
                        @error('meter_number') <span class="text-red-500 text-sm mt-2 block font-medium">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="w-full flex justify-center py-3.5 px-4 rounded-xl text-sm font-bold text-white bg-pamsimas-blue hover:bg-blue-700 shadow-lg shadow-blue-500/40 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pamsimas-blue transition-all transform hover:-translate-y-0.5" wire:loading.class="opacity-75 cursor-not-allowed">
                        <span wire:loading.remove wire:target="search">Tampilkan Tagihan</span>
                        <span wire:loading wire:target="search" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Mencari Data...
                        </span>
                    </button>
                </form>
            </div>

            <p class="text-center text-xs text-gray-400 mt-6">Nomor meter dapat ditemukan pada tagihan fisik atau hubungi petugas desa.</p>
        </div>
    </section>

    @else
    <!-- RESULT SECTION -->
    <div class="bg-pamsimas-blue pb-32">
        <header class="py-10">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h1 class="text-3xl font-bold tracking-tight text-white">Detail Tagihan</h1>
                <button wire:click="resetSearch" class="inline-flex items-center px-4 py-2 bg-white/20 hover:bg-white/30 text-white text-sm font-medium rounded-full transition backdrop-blur-md">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Cari Lagi
                </button>
            </div>
        </header>
    </div>

    <main class="-mt-32 flex-grow">
        <div class="mx-auto max-w-7xl px-4 pb-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Left Column: Invoices -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Customer Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Informasi Pelanggan
                            </h3>
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full uppercase tracking-wider">{{ $customer->category->name }}</span>
                        </div>
                        <div class="px-6 py-5">
                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-6">
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt>
                                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $customer->name }}</dd>
                                </div>
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500">Nomor Meter</dt>
                                    <dd class="mt-1 text-base font-semibold text-gray-900 font-mono">{{ $customer->meter_number }}</dd>
                                </div>
                                <div class="sm:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500">Alamat Pemasangan</dt>
                                    <dd class="mt-1 text-base text-gray-900">{{ $customer->dusun }}, {{ $customer->kecamatan }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Invoice Cards -->
                    <h3 class="text-xl font-bold text-gray-900 pt-4">Tagihan Belum Lunas</h3>

                    @if($paymentSuccessMessage)
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-md shadow-sm">
                            <div class="flex">
                                <div class="flex-shrink-0"><svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg></div>
                                <div class="ml-3"><p class="text-sm text-green-700 font-medium">{{ $paymentSuccessMessage }}</p></div>
                            </div>
                        </div>
                    @endif

                    @if(count($unpaidInvoices) > 0)
                        <div class="space-y-6">
                            @foreach($unpaidInvoices as $invoice)
                                <div class="bg-white rounded-2xl shadow-sm border {{ $invoice->status === 'Pending Verification' ? 'border-yellow-200' : 'border-red-200' }} overflow-hidden">
                                    <div class="{{ $invoice->status === 'Pending Verification' ? 'bg-yellow-50/50' : 'bg-red-50/50' }} px-6 py-4 border-b {{ $invoice->status === 'Pending Verification' ? 'border-yellow-100' : 'border-red-100' }} flex justify-between items-center">
                                        <div class="flex items-center gap-3">
                                            <div class="{{ $invoice->status === 'Pending Verification' ? 'bg-yellow-200 text-yellow-700' : 'bg-red-200 text-red-700' }} p-2 rounded-lg">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-900">Tagihan Bulan {{ date('F Y', mktime(0, 0, 0, $invoice->meterReading->period_month, 1, $invoice->meterReading->period_year)) }}</h4>
                                                <p class="text-xs text-gray-500">Jatuh Tempo: {{ $invoice->due_date->format('d M Y') }}</p>
                                            </div>
                                        </div>
                                        @if($invoice->status === 'Pending Verification')
                                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-xs font-bold text-yellow-800 ring-1 ring-inset ring-yellow-600/20 shadow-sm animate-pulse">Menunggu Verifikasi</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-800 ring-1 ring-inset ring-red-600/20 shadow-sm">Belum Lunas</span>
                                        @endif
                                    </div>

                                    <div class="p-6">
                                        <div class="grid grid-cols-2 gap-4 mb-6">
                                            <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                                <p class="text-xs text-gray-500 mb-1">Meter Awal - Akhir</p>
                                                <p class="font-semibold text-gray-900">{{ $invoice->meterReading->start_meter }} - {{ $invoice->meterReading->end_meter }}</p>
                                            </div>
                                            <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                                <p class="text-xs text-gray-500 mb-1">Total Pemakaian</p>
                                                <p class="font-semibold text-gray-900">{{ $invoice->meterReading->end_meter - $invoice->meterReading->start_meter }} <span class="text-gray-500 text-sm font-normal">m³</span></p>
                                            </div>
                                        </div>

                                        <div class="flex justify-between items-end border-b border-gray-100 pb-4 mb-4">
                                            <div>
                                                <p class="text-sm text-gray-500">Total Pembayaran</p>
                                                <p class="text-3xl font-black {{ $invoice->status === 'Pending Verification' ? 'text-yellow-600' : 'text-red-600' }}">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</p>
                                            </div>
                                            <div class="text-right text-xs text-gray-400">
                                                Termasuk Admin Rp {{ number_format($invoice->admin_fee, 0, ',', '.') }}
                                            </div>
                                        </div>

                                        @if($invoice->status === 'Unpaid')
                                            <div class="bg-blue-50/50 p-5 rounded-xl border border-blue-100">
                                                <h4 class="text-sm font-bold text-blue-900 mb-2">Upload Bukti Transfer Bank</h4>
                                                <p class="text-xs text-blue-600 mb-4">Silakan transfer sesuai nominal di atas ke Rekening Desa (BRI: 1234-xxxx-xxxx) dan unggah struk/screenshot kemari.</p>
                                                <form wire:submit.prevent="uploadProof({{ $invoice->id }})" class="flex flex-col sm:flex-row gap-3 items-start sm:items-center">
                                                    <div class="w-full flex-grow relative">
                                                        <input type="file" wire:model="paymentProofs.{{ $invoice->id }}" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 bg-white border border-gray-200 rounded-lg cursor-pointer transition focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                    </div>
                                                    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-gray-900 text-white rounded-lg hover:bg-gray-800 font-bold text-sm shadow-md transition disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap" wire:loading.attr="disabled" wire:target="uploadProof({{ $invoice->id }})">
                                                        <span wire:loading.remove wire:target="uploadProof({{ $invoice->id }})">Kirim Bukti</span>
                                                        <span wire:loading wire:target="uploadProof({{ $invoice->id }})">Mengunggah...</span>
                                                    </button>
                                                </form>
                                                @error('paymentProofs.'.$invoice->id) <span class="text-red-500 text-xs mt-2 block font-medium flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg> {{ $message }}</span> @enderror
                                            </div>
                                        @elseif($invoice->status === 'Pending Verification')
                                            <div class="bg-yellow-50 rounded-xl p-4 border border-yellow-200 text-center flex flex-col items-center justify-center">
                                                <div class="h-10 w-10 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center mb-2">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                </div>
                                                <p class="text-sm text-yellow-800 font-bold">Bukti Sedang Diproses</p>
                                                <p class="text-xs text-yellow-600 mt-1">Harap tunggu kasir memverifikasi pembayaran Anda.</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-green-50 border border-green-200 p-8 rounded-2xl text-center shadow-sm">
                            <div class="mx-auto h-16 w-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mb-4">
                                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-green-900 mb-1">Semua Lunas!</h3>
                            <p class="text-green-700 text-sm">Tidak ada tagihan yang tertunggak. Terima kasih atas pembayaran tepat waktu Anda.</p>
                        </div>
                    @endif
                </div>

                <!-- Right Column: Complaint Form -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 sticky top-6 overflow-hidden">
                        <div class="bg-yellow-500 px-6 py-4">
                            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                                Layanan Pengaduan
                            </h3>
                        </div>

                        <div class="p-6">
                            <p class="text-xs text-gray-500 mb-6">Punya keluhan air mati atau pipa bocor? Laporkan ke kami segera.</p>

                            @if($successMessage)
                                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm font-medium mb-6 flex items-start gap-2">
                                    <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    <span>{{ $successMessage }}</span>
                                </div>
                            @endif

                            <form wire:submit.prevent="submitComplaint" class="space-y-4">
                                <div>
                                    <label for="title" class="block text-sm font-bold text-gray-700 mb-1">Topik Keluhan</label>
                                    <input type="text" wire:model="title" id="title" class="block w-full rounded-lg border-0 py-2.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-yellow-500 sm:text-sm transition" placeholder="Cth: Pipa bocor di blok A">
                                    @error('title') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="description" class="block text-sm font-bold text-gray-700 mb-1">Detail Tambahan</label>
                                    <textarea wire:model="description" id="description" rows="4" class="block w-full rounded-lg border-0 py-2.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-yellow-500 sm:text-sm transition resize-none" placeholder="Jelaskan detail lokasi dan kondisinya..."></textarea>
                                    @error('description') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition mt-2">
                                    Kirim Pengaduan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
    @endif

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} PAMSIMAS Desa Pattengko. All rights reserved.</p>
            <div class="mt-4 md:mt-0 space-x-4">
                <a href="/" class="text-pamsimas-blue hover:text-blue-800 font-medium transition">Beranda</a>
                <a href="/admin" class="text-pamsimas-blue hover:text-blue-800 font-medium transition">Login Admin</a>
            </div>
        </div>
    </footer>
</div>
