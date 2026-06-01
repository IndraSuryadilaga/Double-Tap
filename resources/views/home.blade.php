@extends('layouts.app')
@section('title', 'DoubleTap Agency — Jasa Sosial Media UMKM Kalimantan Selatan')
@section('meta_desc', 'Kelola Instagram & TikTok bisnis kamu secara profesional. Spesialis F&B dan Fashion di Banjarmasin & Banjarbaru.')

@section('content')

    {{-- ===== HERO ===== --}}
    <section class="relative min-h-[92vh] flex items-center justify-center overflow-hidden">
        {{-- Background gradient --}}
        <div class="absolute inset-0 bg-gradient-to-br from-zinc-950 via-zinc-900 to-zinc-950"></div>
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-brand-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
        <span class="inline-flex items-center gap-2 bg-brand-500/10 border border-brand-500/30 text-brand-400 text-xs font-medium px-4 py-2 rounded-full mb-6">
            <span class="w-1.5 h-1.5 bg-brand-400 rounded-full animate-pulse"></span>
            Tersedia untuk klien baru — Banjarmasin & Banjarbaru
        </span>

            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold text-white leading-tight mb-6">
                Konten yang<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-400 to-orange-300">Bikin Followers</span><br>
                Jatuh Cinta
            </h1>

            <p class="text-zinc-400 text-lg sm:text-xl max-w-2xl mx-auto leading-relaxed mb-10">
                DoubleTap Agency hadir untuk UMKM F&B dan Fashion yang ingin bersaing di Instagram & TikTok — dengan pendekatan data, bukan sekadar gambar bagus.
            </p>

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="#paket" class="bg-brand-500 hover:bg-brand-600 text-white font-semibold px-8 py-4 rounded-xl transition text-sm scroll-smooth">
                    Lihat Paket Layanan →
                </a>
                <a href="https://wa.me/6285349362225?text=Halo+DoubleTap%2C+saya+mau+audit+gratis+dong!" target="_blank"
                   class="bg-zinc-800 hover:bg-zinc-700 text-white font-semibold px-8 py-4 rounded-xl transition text-sm border border-zinc-700">
                    Minta Audit Gratis Dulu
                </a>
            </div>

            {{-- Stats --}}
            <div class="flex flex-wrap justify-center gap-8 mt-16 pt-12 border-t border-zinc-800">
                <div class="text-center">
                    <div class="text-3xl font-bold text-white">20+</div>
                    <div class="text-zinc-500 text-sm mt-1">Klien UMKM</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-white">500+</div>
                    <div class="text-zinc-500 text-sm mt-1">Konten Dibuat</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-white">6,8%</div>
                    <div class="text-zinc-500 text-sm mt-1">Rata-rata Engagement</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-white">3x</div>
                    <div class="text-zinc-500 text-sm mt-1">Avg. Follower Growth</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== PENGENALAN ===== --}}
    <section class="py-24 px-4 max-w-6xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Bukan Sekadar Desainer Grafis</h2>
            <p class="text-zinc-400 max-w-2xl mx-auto">Kami menggabungkan ilmu IT, prinsip UI/UX, dan analisis data algoritma untuk membuat konten yang benar-benar bekerja.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['icon' => '📊', 'title' => 'Data-Driven', 'desc' => 'Jadwal tayang dan jenis konten ditentukan dari analisis insight, bukan feeling.'],
                ['icon' => '🎨', 'title' => 'UI/UX Based Design', 'desc' => 'Desain feed dibuat dengan hierarki visual agar informasi promo mudah ditangkap audiens.'],
                ['icon' => '🎯', 'title' => 'Khusus UMKM', 'desc' => 'Harga bersahabat, layanan sekelas agensi. Kami ngerti budget UMKM.'],
                ['icon' => '📈', 'title' => 'Laporan Bulanan', 'desc' => 'Kamu dapat laporan analitik lengkap setiap bulan — transparan, berbasis data nyata.'],
            ] as $item)
                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 hover:border-zinc-700 transition">
                    <div class="text-3xl mb-4">{{ $item['icon'] }}</div>
                    <h3 class="font-semibold text-white mb-2">{{ $item['title'] }}</h3>
                    <p class="text-zinc-400 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===== PAKET ===== --}}
    <section id="paket" class="py-24 px-4 bg-zinc-900/50">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Paket Layanan</h2>
                <p class="text-zinc-400">Pilih paket yang sesuai dengan kebutuhan bisnis kamu.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-6 max-w-3xl mx-auto">

                {{-- Starter --}}
                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-8 flex flex-col">
                    <div class="mb-6">
                        <span class="text-xs font-semibold text-zinc-500 uppercase tracking-widest">Paket Starter</span>
                        <div class="mt-3 flex items-baseline gap-1">
                            <span class="text-4xl font-extrabold text-white">Rp 1jt</span>
                            <span class="text-zinc-500 text-sm">/bulan</span>
                        </div>
                        <p class="text-zinc-400 text-sm mt-2">Cocok untuk yang baru mau mulai serius di sosial media.</p>
                    </div>
                    <ul class="space-y-3 flex-1 mb-8">
                        @foreach([
                            '12 desain Feed Instagram',
                            '4 IG Story per bulan',
                            'Admin posting terjadwal',
                            'Laporan analitik bulanan',
                            'Copywriting caption',
                        ] as $f)
                            <li class="flex items-start gap-3 text-sm text-zinc-300">
                                <svg class="w-4 h-4 text-brand-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                {{ $f }}
                            </li>
                        @endforeach
                    </ul>
                    <a href="https://wa.me/6285349362225?text=Halo+DoubleTap%2C+saya+tertarik+Paket+Starter+Rp+1jt" target="_blank"
                       class="w-full text-center bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-white font-semibold py-3 rounded-xl transition text-sm">
                        Pilih Starter
                    </a>
                </div>

                {{-- Growth --}}
                <div class="bg-zinc-900 border-2 border-brand-500 rounded-2xl p-8 flex flex-col relative">
                    <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                        <span class="bg-brand-500 text-white text-xs font-bold px-4 py-1.5 rounded-full">PALING POPULER</span>
                    </div>
                    <div class="mb-6">
                        <span class="text-xs font-semibold text-brand-400 uppercase tracking-widest">Paket Growth</span>
                        <div class="mt-3 flex items-baseline gap-1">
                            <span class="text-4xl font-extrabold text-white">Rp 2,5jt</span>
                            <span class="text-zinc-500 text-sm">/bulan</span>
                        </div>
                        <p class="text-zinc-400 text-sm mt-2">Untuk bisnis yang mau tumbuh agresif di sosial media.</p>
                    </div>
                    <ul class="space-y-3 flex-1 mb-8">
                        @foreach([
                            '15 desain Feed Instagram',
                            '4 Video Reels/TikTok (shooting + editing)',
                            'Riset hashtag & kompetitor',
                            'Copywriting persuasif',
                            'Analisis data algoritma',
                            'Laporan analitik bulanan',
                            'Konsultasi strategi konten',
                        ] as $f)
                            <li class="flex items-start gap-3 text-sm text-zinc-300">
                                <svg class="w-4 h-4 text-brand-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                {{ $f }}
                            </li>
                        @endforeach
                    </ul>
                    <a href="https://wa.me/6285349362225?text=Halo+DoubleTap%2C+saya+tertarik+Paket+Growth+Rp+2%2C5jt" target="_blank"
                       class="w-full text-center bg-brand-500 hover:bg-brand-600 text-white font-semibold py-3 rounded-xl transition text-sm">
                        Pilih Growth
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- ===== TESTIMONI ===== --}}
    <section class="py-24 px-4 max-w-6xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Kata Klien Kami</h2>
            <p class="text-zinc-400">Bisnis nyata, hasil nyata.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['nama' => 'Rizky Fauzan', 'usaha' => 'Kedai Kopi Nusantara, Banjarmasin', 'industri' => 'F&B', 'teks' => '"Sebelum pakai DoubleTap, followers IG kita cuma 800. Dalam 3 bulan naik ke 2.400 dan omzet weekend kita naik signifikan. Kontennya beda banget, lebih hidup."', 'bintang' => 5],
                ['nama' => 'Sari Rahmawati', 'usaha' => 'Thrift Store Banua, Banjarbaru', 'industri' => 'Fashion', 'teks' => '"Tim DoubleTap beneran ngerti algoritma TikTok. Video produk thrift kita pernah FYP dan dapat 50K views. Penjualan langsung rame hari itu."', 'bintang' => 5],
                ['nama' => 'Hendra Permana', 'usaha' => 'Bakso Beranak Kal-Sel, Banjarmasin', 'industri' => 'F&B', 'teks' => '"Yang bikin percaya itu laporan data bulanannya. Bisa lihat mana konten yang work dan mana yang kurang. Jadi tahu mau arah kemana."', 'bintang' => 5],
            ] as $t)
                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 flex flex-col">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < $t['bintang']; $i++)
                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        @endfor
                    </div>
                    <p class="text-zinc-300 text-sm leading-relaxed flex-1">{{ $t['teks'] }}</p>
                    <div class="mt-5 pt-4 border-t border-zinc-800">
                        <div class="font-semibold text-white text-sm">{{ $t['nama'] }}</div>
                        <div class="text-zinc-500 text-xs mt-0.5">{{ $t['usaha'] }}</div>
                        <span class="inline-block mt-2 text-xs bg-brand-500/10 text-brand-400 border border-brand-500/20 px-2.5 py-0.5 rounded-full">{{ $t['industri'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===== CTA BOTTOM ===== --}}
    <section class="py-24 px-4">
        <div class="max-w-3xl mx-auto text-center bg-gradient-to-br from-brand-500/20 to-orange-900/20 border border-brand-500/30 rounded-3xl p-12">
            <h2 class="text-3xl font-bold text-white mb-4">Siap Bawa Bisnis Kamu ke Level Berikutnya?</h2>
            <p class="text-zinc-400 mb-8">Mulai dengan audit profil Instagram gratis — kami tunjukkan apa yang bisa diperbaiki, tanpa komitmen dulu.</p>
            <a href="https://wa.me/6285349362225?text=Halo+DoubleTap%2C+saya+mau+audit+gratis+untuk+akun+bisnis+saya" target="_blank"
               class="inline-block bg-brand-500 hover:bg-brand-600 text-white font-semibold px-10 py-4 rounded-xl transition">
                Minta Audit Gratis Sekarang
            </a>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-zinc-800 py-8 px-4 text-center">
        <p class="text-zinc-600 text-sm">© 2025 DoubleTap Agency · Jl. Brigjen H. Hasan Basri, Kayutangi, Banjarmasin</p>
    </footer>

@endsection
