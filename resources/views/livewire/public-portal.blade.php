<div class="min-h-screen flex flex-col">
        <!-- NAVBAR -->
        <nav id="main-nav" class="fixed w-full z-50 bg-white/80 backdrop-blur-xl border-b border-gray-100/50 transition-all duration-500">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16 lg:h-20">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center gap-2.5">
                        <div class="relative w-10 h-10">
                            <div class="absolute inset-0 bg-pamsimas-blue rounded-xl rotate-6 opacity-20"></div>
                            <div class="relative w-10 h-10 bg-pamsimas-blue rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/25">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2c0 0-8 9.5-8 14a8 8 0 0016 0C20 11.5 12 2 12 2zm0 18a6 6 0 01-6-6c0-3.21 3.2-8.13 6-11.57C14.8 5.87 18 10.79 18 14a6 6 0 01-6 6z"/></svg>
                            </div>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-display font-bold text-lg leading-tight text-gray-900">PAMSIMAS</span>
                            <span class="text-[10px] font-semibold text-pamsimas-blue tracking-widest uppercase -mt-0.5">Pattengko</span>
                        </div>
                    </div>

                    <!-- Desktop Menu -->
                    <div class="hidden lg:flex items-center gap-1">
                        <a href="#beranda" class="px-4 py-2 text-sm text-gray-600 hover:text-pamsimas-blue font-medium rounded-lg hover:bg-blue-50/50 transition-all duration-200">Beranda</a>
                        <a href="#tentang" class="px-4 py-2 text-sm text-gray-600 hover:text-pamsimas-blue font-medium rounded-lg hover:bg-blue-50/50 transition-all duration-200">Tentang</a>
                        <a href="#fitur" class="px-4 py-2 text-sm text-gray-600 hover:text-pamsimas-blue font-medium rounded-lg hover:bg-blue-50/50 transition-all duration-200">Fitur</a>
                        <a href="#cara-bayar" class="px-4 py-2 text-sm text-gray-600 hover:text-pamsimas-blue font-medium rounded-lg hover:bg-blue-50/50 transition-all duration-200">Cara Bayar</a>
                        <a href="#kontak" class="px-4 py-2 text-sm text-gray-600 hover:text-pamsimas-blue font-medium rounded-lg hover:bg-blue-50/50 transition-all duration-200">Kontak</a>
                    </div>

                    <!-- CTA Buttons Desktop -->
                    <div class="hidden lg:flex items-center gap-3">
                        <a href="#pengaduan" class="px-4 py-2.5 text-sm font-semibold text-pamsimas-blue border border-blue-200 hover:bg-blue-50 rounded-full transition-all duration-200">
                            Pengaduan
                        </a>
                        <a href="/cek-tagihan" class="group px-5 py-2.5 bg-pamsimas-blue hover:bg-blue-700 text-white text-sm font-semibold rounded-full shadow-lg shadow-blue-500/25 transition-all duration-300 hover:shadow-blue-500/40 hover:-translate-y-0.5 flex items-center gap-2">
                            Cek Tagihan
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="lg:hidden p-2 rounded-xl text-gray-600 hover:text-pamsimas-blue hover:bg-blue-50 transition-colors" aria-label="Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden lg:hidden bg-white/95 backdrop-blur-xl border-t border-gray-100 shadow-xl">
                <div class="px-4 py-4 space-y-1">
                    <a href="#beranda" class="block px-4 py-3 text-gray-700 hover:text-pamsimas-blue hover:bg-blue-50 rounded-xl font-medium transition-colors text-sm">Beranda</a>
                    <a href="#tentang" class="block px-4 py-3 text-gray-700 hover:text-pamsimas-blue hover:bg-blue-50 rounded-xl font-medium transition-colors text-sm">Tentang</a>
                    <a href="#fitur" class="block px-4 py-3 text-gray-700 hover:text-pamsimas-blue hover:bg-blue-50 rounded-xl font-medium transition-colors text-sm">Fitur</a>
                    <a href="#cara-bayar" class="block px-4 py-3 text-gray-700 hover:text-pamsimas-blue hover:bg-blue-50 rounded-xl font-medium transition-colors text-sm">Cara Bayar</a>
                    <a href="#kontak" class="block px-4 py-3 text-gray-700 hover:text-pamsimas-blue hover:bg-blue-50 rounded-xl font-medium transition-colors text-sm">Kontak</a>
                    <div class="pt-3 flex flex-col gap-2 border-t border-gray-100 mt-2">
                        <a href="#pengaduan" class="block text-center px-4 py-3 text-sm font-semibold text-pamsimas-blue border border-blue-200 rounded-xl hover:bg-blue-50 transition">Pengaduan</a>
                        <a href="/cek-tagihan" class="block text-center px-4 py-3 text-sm font-semibold text-white bg-pamsimas-blue hover:bg-blue-700 rounded-xl shadow-lg transition">Cek Tagihan</a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- HERO SECTION -->
        <section id="beranda" class="relative pt-28 pb-16 lg:pt-44 lg:pb-28 overflow-hidden wave-bg min-h-[90vh] flex items-center">
            <!-- Floating Decorations -->
            <div class="absolute top-20 left-10 w-20 h-20 rounded-full bg-white/5 animate-float"></div>
            <div class="absolute top-40 right-20 w-14 h-14 rounded-full bg-white/5 animate-float-delay"></div>
            <div class="absolute bottom-32 left-1/4 w-10 h-10 rounded-full bg-white/5 animate-float-slow"></div>
            <div class="absolute top-1/3 right-1/3 w-6 h-6 rounded-full bg-white/10 animate-float"></div>
            <!-- Grid overlay -->
            <div class="absolute inset-0 opacity-[0.03]" style="background-image:url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cpath d=&quot;M0 60L60 0H30L0 30M60 60V30L30 60&quot; stroke=&quot;white&quot; fill=&quot;none&quot;/%3E%3C/svg%3E')"></div>
            
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="flex flex-col items-center text-center">
                    
                    <!-- Copywriting -->
                    <div class="w-full max-w-3xl text-white animate-fade-in">
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full glass mb-6 animate-slide-up">
                            <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-green-400"></span></span>
                            <span class="text-xs font-semibold tracking-wider uppercase text-white/90">Layanan Digital Desa</span>
                        </div>
                        <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight mb-6 leading-[1.1] animate-slide-up opacity-0" style="animation-delay:0.1s;animation-fill-mode:forwards">
                            Pembayaran Air<br>
                            <span class="text-blue-200">Lebih Mudah &amp; Transparan</span>
                        </h1>
                        <p class="text-base md:text-lg text-blue-100/90 mb-8 max-w-xl mx-auto leading-relaxed animate-slide-up opacity-0" style="animation-delay:0.2s;animation-fill-mode:forwards">
                            Sistem digital terpadu untuk mempermudah masyarakat Desa Pattengko dalam mengelola, memantau, dan membayar tagihan air PAMSIMAS dari mana saja.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-3 justify-center animate-slide-up opacity-0" style="animation-delay:0.3s;animation-fill-mode:forwards">
                            <a href="/cek-tagihan" class="group px-7 py-3.5 bg-white text-pamsimas-blue hover:bg-blue-50 text-sm font-bold rounded-full shadow-xl shadow-black/10 transition-all duration-300 hover:-translate-y-1 text-center flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                Cek Tagihan Sekarang
                            </a>
                            <a href="#pengaduan" class="px-7 py-3.5 glass hover:bg-white/15 text-white text-sm font-bold rounded-full transition-all duration-300 text-center flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                Pengaduan
                            </a>
                        </div>
                        <!-- Stats mini -->
                        <div class="mt-10 flex flex-wrap gap-6 justify-center animate-slide-up opacity-0" style="animation-delay:0.45s;animation-fill-mode:forwards">
                            <div class="text-center"><p class="text-2xl font-extrabold text-white" data-count="500" data-suffix="+">0</p><p class="text-xs text-blue-200">Pelanggan Aktif</p></div>
                            <div class="w-px h-10 bg-white/20 hidden sm:block"></div>
                            <div class="text-center"><p class="text-2xl font-extrabold text-white">24/7</p><p class="text-xs text-blue-200">Akses Online</p></div>
                            <div class="w-px h-10 bg-white/20 hidden sm:block"></div>
                            <div class="text-center"><p class="text-2xl font-extrabold text-white">100%</p><p class="text-xs text-blue-200">Transparan</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TENTANG SISTEM -->
        <section id="tentang" class="py-20 lg:py-28 bg-white overflow-hidden relative">
            <div class="absolute top-0 right-0 -mr-32 -mt-32 w-96 h-96 rounded-full bg-blue-50 opacity-60 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-32 -mb-32 w-80 h-80 rounded-full bg-green-50 opacity-40 blur-3xl"></div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                    <div class="w-full lg:w-5/12 relative reveal-left">
                        <div class="absolute inset-0 bg-pamsimas-blue/20 rounded-3xl transform rotate-3 scale-105 blur-lg"></div>
                        <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-white/50">
                            <img src="https://images.unsplash.com/photo-1574482620811-1aa16ffe3c82?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Air Bersih" class="w-full h-[350px] lg:h-[420px] object-cover">
                            <div class="absolute inset-0 bg-pamsimas-blue/30"></div>
                            <div class="absolute bottom-6 left-6 right-6">
                                <div class="glass-white rounded-2xl p-4 flex items-center gap-4">
                                    <div class="flex -space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-blue-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">A</div>
                                        <div class="w-10 h-10 rounded-full bg-green-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">S</div>
                                        <div class="w-10 h-10 rounded-full bg-gray-200 border-2 border-white flex items-center justify-center text-gray-600 text-xs font-bold">+</div>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900">500+ Keluarga</p>
                                        <p class="text-xs text-gray-500">telah terhubung</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-full lg:w-7/12 reveal-right">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-pamsimas-blue text-xs font-bold tracking-wider uppercase mb-4">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                            Tentang PAMSIMAS
                        </span>
                        <h2 class="font-display text-3xl md:text-4xl font-extrabold text-gray-900 mb-6 leading-tight">
                            Mewujudkan <span class="text-pamsimas-blue">Desa Digital</span> dengan Pelayanan Prima
                        </h2>
                        <p class="text-gray-600 text-base lg:text-lg mb-6 leading-relaxed">
                            Sistem PAMSIMAS Desa Pattengko hadir sebagai wujud nyata transparansi dan efisiensi pengelolaan air minum berbasis masyarakat.
                        </p>
                        <p class="text-gray-600 text-base lg:text-lg mb-8 leading-relaxed">
                            Melalui portal digital ini, kami memberikan kemudahan bagi seluruh warga untuk mengecek pemakaian air, melakukan pembayaran secara daring, dan menyampaikan pengaduan tanpa harus datang ke loket.
                        </p>
                        <!-- Mission Cards -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="bg-blue-50 rounded-2xl p-4 border border-blue-100 hover:shadow-md transition-all duration-300">
                                <div class="w-10 h-10 bg-pamsimas-blue/10 text-pamsimas-blue rounded-xl flex items-center justify-center mb-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </div>
                                <h4 class="font-bold text-gray-900 text-sm mb-1">Transparansi</h4>
                                <p class="text-xs text-gray-500">Semua tercatat jelas dan terbuka</p>
                            </div>
                            <div class="bg-green-50 rounded-2xl p-4 border border-green-100 hover:shadow-md transition-all duration-300">
                                <div class="w-10 h-10 bg-pamsimas-green/10 text-pamsimas-green rounded-xl flex items-center justify-center mb-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <h4 class="font-bold text-gray-900 text-sm mb-1">Efisiensi</h4>
                                <p class="text-xs text-gray-500">Proses cepat tanpa antri</p>
                            </div>
                            <div class="bg-orange-50 rounded-2xl p-4 border border-orange-100 hover:shadow-md transition-all duration-300">
                                <div class="w-10 h-10 bg-orange-500/10 text-orange-500 rounded-xl flex items-center justify-center mb-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                </div>
                                <h4 class="font-bold text-gray-900 text-sm mb-1">Kemudahan</h4>
                                <p class="text-xs text-gray-500">Akses dari mana saja</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FITUR UTAMA -->
        <section id="fitur" class="py-20 lg:py-28 bg-gray-50 relative">
            <div class="absolute inset-0 bg-blue-50/30"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="text-center max-w-2xl mx-auto mb-14 reveal">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-pamsimas-blue text-xs font-bold tracking-wider uppercase mb-4">Fitur Lengkap</span>
                    <h2 class="font-display text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">Semua yang Anda Butuhkan dalam <span class="text-pamsimas-blue">Satu Layanan</span></h2>
                    <p class="text-gray-500">Dirancang khusus untuk kemudahan masyarakat desa dalam mengelola tagihan air bersih.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 stagger-children">
                    <!-- Fitur 1 -->
                    <div class="bg-white p-7 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-400 border border-gray-100 group card-hover">
                        <div class="w-12 h-12 bg-blue-50 text-pamsimas-blue rounded-xl flex items-center justify-center mb-5 group-hover:bg-pamsimas-blue group-hover:text-white transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 mb-2">Cek Tagihan Air</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Lihat detail rincian meteran awal dan akhir secara langsung. Transparan tanpa biaya tersembunyi.</p>
                    </div>
                    <!-- Fitur 2 -->
                    <div class="bg-white p-7 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-400 border border-gray-100 group card-hover">
                        <div class="w-12 h-12 bg-green-50 text-pamsimas-green rounded-xl flex items-center justify-center mb-5 group-hover:bg-pamsimas-green group-hover:text-white transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 mb-2">Pembayaran Online</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Unggah bukti transfer dari HP Anda. Tidak perlu menghabiskan waktu antri di loket.</p>
                    </div>
                    <!-- Fitur 3 -->
                    <div class="bg-white p-7 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-400 border border-gray-100 group card-hover">
                        <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center mb-5 group-hover:bg-orange-500 group-hover:text-white transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 mb-2">Layanan Pengaduan</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Pipa bocor? Laporkan kendala Anda melalui form khusus, petugas siap meluncur ke lokasi.</p>
                    </div>
                    <!-- Fitur 4 -->
                    <div class="bg-white p-7 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-400 border border-gray-100 group card-hover">
                        <div class="w-12 h-12 bg-purple-50 text-purple-500 rounded-xl flex items-center justify-center mb-5 group-hover:bg-purple-500 group-hover:text-white transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 mb-2">Riwayat Pembayaran</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Pantau seluruh riwayat transaksi pembayaran Anda kapan saja dengan mudah.</p>
                    </div>
                    <!-- Fitur 5 -->
                    <div class="bg-white p-7 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-400 border border-gray-100 group card-hover">
                        <div class="w-12 h-12 bg-cyan-50 text-cyan-500 rounded-xl flex items-center justify-center mb-5 group-hover:bg-cyan-500 group-hover:text-white transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 mb-2">Notifikasi Tagihan</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Dapatkan notifikasi otomatis saat tagihan baru tersedia agar tidak terlewat.</p>
                    </div>
                    <!-- Fitur 6 -->
                    <div class="bg-white p-7 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-400 border border-gray-100 group card-hover">
                        <div class="w-12 h-12 bg-rose-50 text-rose-500 rounded-xl flex items-center justify-center mb-5 group-hover:bg-rose-500 group-hover:text-white transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 mb-2">Manajemen Pelanggan</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Admin dapat mengelola data pelanggan, pencatatan meter, dan laporan secara terpusat.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CARA PEMBAYARAN -->
        <section id="cara-bayar" class="py-20 lg:py-28 bg-white relative overflow-hidden">
            <div class="absolute top-0 left-0 w-72 h-72 bg-green-50 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl opacity-50"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="flex flex-col lg:flex-row gap-12 lg:gap-20 items-center">
                    <div class="w-full lg:w-1/2 reveal-left">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-green-50 text-pamsimas-green text-xs font-bold tracking-wider uppercase mb-4">Panduan Pengguna</span>
                        <h2 class="font-display text-3xl md:text-4xl font-extrabold text-gray-900 mb-10">Cara Melakukan <span class="text-pamsimas-green">Pembayaran</span></h2>
                        
                        <div class="space-y-6 relative">
                            <div class="absolute left-5 top-10 bottom-10 w-0.5 bg-pamsimas-blue"></div>
                            <!-- Step 1 -->
                            <div class="relative flex items-start gap-5 group">
                                <div class="relative z-10 bg-pamsimas-blue text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform">1</div>
                                <div class="bg-blue-50 rounded-2xl p-4 flex-1 border border-blue-100 group-hover:shadow-md transition-shadow">
                                    <h4 class="font-bold text-gray-900 mb-1">Cek Tagihan</h4>
                                    <p class="text-gray-500 text-sm">Masukkan Nomor Meter Anda di kolom pencarian pada halaman ini.</p>
                                </div>
                            </div>
                            <!-- Step 2 -->
                            <div class="relative flex items-start gap-5 group">
                                <div class="relative z-10 bg-pamsimas-blue text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform">2</div>
                                <div class="bg-blue-50 rounded-2xl p-4 flex-1 border border-blue-100 group-hover:shadow-md transition-shadow">
                                    <h4 class="font-bold text-gray-900 mb-1">Pilih &amp; Transfer</h4>
                                    <p class="text-gray-500 text-sm">Lihat total tagihan belum lunas. Transfer sesuai nominal ke rekening Desa.</p>
                                </div>
                            </div>
                            <!-- Step 3 -->
                            <div class="relative flex items-start gap-5 group">
                                <div class="relative z-10 bg-pamsimas-blue text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform">3</div>
                                <div class="bg-blue-50 rounded-2xl p-4 flex-1 border border-blue-100 group-hover:shadow-md transition-shadow">
                                    <h4 class="font-bold text-gray-900 mb-1">Upload Bukti</h4>
                                    <p class="text-gray-500 text-sm">Foto atau screenshot bukti transfer lalu unggah pada kolom tagihan. Tekan kirim.</p>
                                </div>
                            </div>
                            <!-- Step 4 -->
                            <div class="relative flex items-start gap-5 group">
                                <div class="relative z-10 bg-pamsimas-green text-white w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 shadow-lg shadow-green-500/30 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <div class="bg-green-50 rounded-2xl p-4 flex-1 border border-green-100 group-hover:shadow-md transition-shadow">
                                    <h4 class="font-bold text-gray-900 mb-1">Verifikasi &amp; Lunas</h4>
                                    <p class="text-gray-500 text-sm">Petugas memverifikasi bukti Anda dan status tagihan berubah menjadi Lunas.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="w-full lg:w-1/2 reveal-right">
                        <div class="relative">
                            <div class="absolute inset-0 bg-pamsimas-green/20 rounded-3xl transform -rotate-2 scale-105 blur-lg"></div>
                            <img src="https://images.unsplash.com/photo-1556745757-8d76bdb6984b?q=80&w=1073&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Mobile Banking" class="relative rounded-3xl shadow-2xl w-full object-cover h-[400px] lg:h-[500px]">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- KEUNGGULAN SISTEM -->
        <section id="keunggulan" class="py-20 lg:py-24 bg-gray-900 text-white relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 right-0 w-96 h-96 bg-pamsimas-blue rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-96 h-96 bg-pamsimas-green rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-14 reveal">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-white/80 text-xs font-bold tracking-wider uppercase mb-4">Keunggulan</span>
                    <h2 class="font-display text-3xl md:text-4xl font-extrabold mb-4">Mengapa Memilih <span class="text-blue-400">Sistem Kami?</span></h2>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 stagger-children">
                    <div class="text-center p-6 bg-white/5 rounded-2xl border border-white/10 hover:bg-white/10 transition-all duration-300 card-hover">
                        <div class="text-4xl lg:text-5xl font-black text-emerald-400 mb-3">100%</div>
                        <h4 class="text-base lg:text-lg font-bold mb-2">Transparan</h4>
                        <p class="text-gray-400 text-xs lg:text-sm">Tanpa biaya tersembunyi. Semua tercatat jelas.</p>
                    </div>
                    <div class="text-center p-6 bg-white/5 rounded-2xl border border-white/10 hover:bg-white/10 transition-all duration-300 card-hover">
                        <div class="text-4xl lg:text-5xl font-black text-cyan-400 mb-3">24/7</div>
                        <h4 class="text-base lg:text-lg font-bold mb-2">Akses Mudah</h4>
                        <p class="text-gray-400 text-xs lg:text-sm">Cek tagihan kapan pun dan di mana pun.</p>
                    </div>
                    <div class="text-center p-6 bg-white/5 rounded-2xl border border-white/10 hover:bg-white/10 transition-all duration-300 card-hover">
                        <div class="text-4xl lg:text-5xl font-black text-purple-400 mb-3">5x</div>
                        <h4 class="text-base lg:text-lg font-bold mb-2">Lebih Cepat</h4>
                        <p class="text-gray-400 text-xs lg:text-sm">Pembayaran jauh lebih cepat dari cara manual.</p>
                    </div>
                    <div class="text-center p-6 bg-white/5 rounded-2xl border border-white/10 hover:bg-white/10 transition-all duration-300 card-hover">
                        <div class="text-4xl lg:text-5xl font-black mb-3">
                            <svg class="w-10 h-10 lg:w-12 lg:h-12 mx-auto text-yellow-400" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </div>
                        <h4 class="text-base lg:text-lg font-bold mb-2">Digitalisasi</h4>
                        <p class="text-gray-400 text-xs lg:text-sm">Langkah menuju Desa Pattengko yang maju.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- TESTIMONI -->
        <section id="pengaduan" class="py-20 lg:py-28 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-14 reveal">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-pamsimas-blue text-xs font-bold tracking-wider uppercase mb-4">Testimoni</span>
                    <h2 class="font-display text-3xl md:text-4xl font-extrabold text-gray-900">Apa Kata <span class="text-pamsimas-blue">Warga?</span></h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto stagger-children">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 card-hover relative">
                        <div class="absolute top-6 right-6 text-pamsimas-blue/10"><svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg></div>
                        <div class="flex text-yellow-400 gap-0.5 mb-3">★★★★★</div>
                        <p class="text-gray-600 text-sm mb-5 italic leading-relaxed">"Sekarang tidak perlu repot ke balai desa untuk bayar air. Cukup buka HP, cek tagihan, transfer, dan beres! Sangat transparan."</p>
                        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                            <div class="w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center font-bold text-sm">A</div>
                            <div><h5 class="font-bold text-gray-900 text-sm">Bapak Ahmad</h5><p class="text-xs text-gray-500">Warga Dusun I</p></div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 card-hover relative">
                        <div class="absolute top-6 right-6 text-pamsimas-green/10"><svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg></div>
                        <div class="flex text-yellow-400 gap-0.5 mb-3">★★★★★</div>
                        <p class="text-gray-600 text-sm mb-5 italic leading-relaxed">"Pipa bocor jam 8 malam, saya laporkan lewat web ini, besok paginya langsung ada petugas datang memperbaiki. Sangat responsif!"</p>
                        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                            <div class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center font-bold text-sm">S</div>
                            <div><h5 class="font-bold text-gray-900 text-sm">Ibu Siti</h5><p class="text-xs text-gray-500">Warga Dusun II</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA SECTION -->
        <section class="py-20 relative overflow-hidden wave-bg">
            <div class="absolute inset-0 opacity-[0.03]" style="background-image:url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cpath d=&quot;M0 60L60 0H30L0 30M60 60V30L30 60&quot; stroke=&quot;white&quot; fill=&quot;none&quot;/%3E%3C/svg%3E')"></div>
            <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white reveal">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full glass mb-6">
                    <span class="text-xs font-semibold tracking-wider uppercase text-white/90">Mulai Sekarang</span>
                </div>
                <h2 class="font-display text-3xl md:text-4xl font-extrabold mb-5">Siap Menggunakan Sistem PAMSIMAS?</h2>
                <p class="text-base md:text-lg text-blue-100/90 mb-8 max-w-2xl mx-auto">Cek tagihan Anda sekarang atau lapor kendala langsung dari ponsel Anda tanpa harus menunggu.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/cek-tagihan" class="group inline-flex items-center justify-center px-8 py-4 bg-white text-pamsimas-blue hover:bg-blue-50 text-base font-bold rounded-full shadow-2xl transition-all duration-300 hover:scale-105 gap-2">
                        Cek Tagihan Sekarang
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="#pengaduan" class="inline-flex items-center justify-center px-8 py-4 glass hover:bg-white/15 text-white text-base font-bold rounded-full transition-all duration-300 gap-2">
                        Laporkan Pengaduan
                    </a>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer id="kontak" class="bg-gray-900 text-gray-400 relative overflow-hidden">
            <div class="absolute top-0 inset-x-0 h-px bg-blue-500/30"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                    <!-- Brand -->
                    <div class="lg:col-span-1">
                        <div class="flex items-center gap-2.5 mb-4">
                            <div class="w-9 h-9 bg-pamsimas-blue rounded-lg flex items-center justify-center shadow-lg">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2c0 0-8 9.5-8 14a8 8 0 0016 0C20 11.5 12 2 12 2z"/></svg>
                            </div>
                            <div><span class="font-display font-bold text-base text-white block leading-tight">PAMSIMAS</span><span class="text-[10px] font-semibold text-blue-400 tracking-widest uppercase">Pattengko</span></div>
                        </div>
                        <p class="text-sm leading-relaxed text-gray-500">Sistem Informasi Pengelolaan & Pembayaran Tagihan Air Bersih Desa Pattengko.</p>
                    </div>
                    <!-- Navigasi -->
                    <div>
                        <h4 class="text-white font-bold mb-4 text-sm tracking-wider uppercase">Navigasi</h4>
                        <ul class="space-y-2.5 text-sm">
                            <li><a href="#beranda" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1 h-1 rounded-full bg-gray-600"></span>Beranda</a></li>
                            <li><a href="#tentang" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1 h-1 rounded-full bg-gray-600"></span>Tentang</a></li>
                            <li><a href="#fitur" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1 h-1 rounded-full bg-gray-600"></span>Fitur</a></li>
                            <li><a href="#cara-bayar" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1 h-1 rounded-full bg-gray-600"></span>Cara Bayar</a></li>
                        </ul>
                    </div>
                    <!-- Kontak -->
                    <div>
                        <h4 class="text-white font-bold mb-4 text-sm tracking-wider uppercase">Kontak</h4>
                        <ul class="space-y-3 text-sm">
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 flex-shrink-0 text-gray-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Kantor Desa Pattengko<br>Kecamatan XYZ, Kabupaten ABC</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>admin@pattengko.desa.id</span>
                            </li>
                        </ul>
                    </div>
                    <!-- Jam Operasional -->
                    <div>
                        <h4 class="text-white font-bold mb-4 text-sm tracking-wider uppercase">Jam Layanan</h4>
                        <ul class="space-y-2.5 text-sm">
                            <li class="flex justify-between"><span>Senin - Jumat</span><span class="text-white font-medium">08:00 - 16:00</span></li>
                            <li class="flex justify-between"><span>Sabtu</span><span class="text-white font-medium">08:00 - 12:00</span></li>
                            <li class="flex justify-between"><span>Minggu</span><span class="text-red-400 font-medium">Tutup</span></li>
                        </ul>
                        <p class="text-xs text-gray-500 mt-3">*Portal online tersedia 24 jam</p>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm">
                    <p class="text-gray-500">&copy; {{ date('Y') }} PAMSIMAS Desa Pattengko. All rights reserved.</p>
                    <a href="/admin" class="group px-5 py-2.5 bg-white/5 hover:bg-white/10 border border-white/10 text-white rounded-xl transition-all font-medium flex items-center gap-2 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        Login Petugas
                    </a>
                </div>
            </div>
        </footer>

</div>

