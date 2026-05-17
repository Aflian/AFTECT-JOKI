<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} — Jasa Pengerjaan Tugas Profesional</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        .service-card:hover .service-icon { transform: scale(1.1); }
        .service-icon { transition: transform .3s ease; }
    </style>
</head>
<body class="bg-white text-gray-900">
    {{-- Navbar --}}
    <nav class="bg-white/90 backdrop-blur-md border-b border-gray-100 fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-sm">A</span>
                    </div>
                    <span class="font-bold text-xl">{{ config('app.name') }}</span>
                </a>
                <div class="hidden md:flex items-center gap-8">
                    <a href="/" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">Beranda</a>
                    <a href="#layanan" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">Layanan</a>
                    <a href="#harga" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">Harga</a>
                    <a href="{{ route('cek-struk') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">Cek Tugas</a>
                </div>
                <div class="flex items-center gap-3">
@auth
    <a href="{{ url('/admin') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">Dashboard</a>
@else
    <a href="{{ url('/admin/login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Masuk</a>
    <a href="{{ url('/admin/login') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">Daftar</a>
@endauth
                </div>
            </div>
        </div>
    </nav>

    @php $services = \App\Models\Service::where('is_active', true)->get(); @endphp

    {{-- Hero --}}
    <section class="pt-28 pb-16 md:pt-36 md:pb-24 px-4 overflow-hidden">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-12">
            <div class="flex-1 text-center lg:text-left">
                <span class="bg-indigo-100 text-indigo-700 px-4 py-1.5 rounded-full text-sm font-medium inline-block">Jasa Pengerjaan Tugas Terpercaya</span>
                <h1 class="text-4xl md:text-6xl font-extrabold mt-6 leading-tight">
                    Tugasmu Beres<br>
                    <span class="text-indigo-600">Tanpa Ribet</span>
                </h1>
                <p class="text-gray-500 text-lg mt-4 max-w-lg mx-auto lg:mx-0">
                    Dari makalah, presentasi, coding, sampai desain — kami bantu kerjakan dengan cepat, rapi, dan profesional.
                </p>
                <div class="flex items-center justify-center lg:justify-start gap-4 mt-8">
                    <a href="{{ url('/admin/login') }}" class="bg-indigo-600 text-white px-8 py-3 rounded-xl text-base font-semibold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">Mulai Sekarang</a>
                    <a href="{{ route('cek-struk') }}" class="border border-gray-300 text-gray-700 px-8 py-3 rounded-xl text-base font-semibold hover:bg-gray-50 transition">Cek Tugasku</a>
                </div>
                <div class="flex items-center justify-center lg:justify-start gap-8 mt-10 text-sm text-gray-400">
                    <span>✓ 500+ Tugas Selesai</span>
                    <span>✓ 98% Kepuasan</span>
                    <span>✓ Revisi Gratis</span>
                </div>
            </div>
            <div class="flex-1 flex justify-center">
                <svg viewBox="0 0 500 450" class="w-full max-w-lg" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="40" y="80" width="420" height="300" rx="24" fill="#EEF2FF"/>
                    <rect x="40" y="80" width="420" height="60" rx="24" fill="#E0E7FF"/>
                    <circle cx="70" cy="110" r="8" fill="#4F46E5"/>
                    <circle cx="92" cy="110" r="8" fill="#C7D2FE"/>
                    <rect x="115" y="104" width="100" height="12" rx="6" fill="#4F46E5"/>
                    <rect x="390" y="104" width="40" height="12" rx="6" fill="#C7D2FE"/>
                    <rect x="70" y="170" width="160" height="90" rx="12" fill="#fff" stroke="#E0E7FF" stroke-width="2"/>
                    <rect x="85" y="185" width="60" height="6" rx="3" fill="#C7D2FE"/>
                    <rect x="85" y="200" width="120" height="4" rx="2" fill="#EEF2FF"/>
                    <rect x="85" y="212" width="90" height="4" rx="2" fill="#EEF2FF"/>
                    <rect x="85" y="224" width="60" height="4" rx="2" fill="#EEF2FF"/>
                    <rect x="85" y="240" width="100" height="8" rx="4" fill="#4F46E5"/>
                    <rect x="250" y="170" width="160" height="90" rx="12" fill="#fff" stroke="#E0E7FF" stroke-width="2"/>
                    <rect x="265" y="185" width="60" height="6" rx="3" fill="#C7D2FE"/>
                    <rect x="265" y="200" width="120" height="4" rx="2" fill="#EEF2FF"/>
                    <rect x="265" y="212" width="90" height="4" rx="2" fill="#EEF2FF"/>
                    <rect x="265" y="224" width="60" height="4" rx="2" fill="#EEF2FF"/>
                    <rect x="265" y="240" width="100" height="8" rx="4" fill="#4F46E5"/>
                    <rect x="70" y="285" width="340" height="2" rx="1" fill="#E0E7FF"/>
                    <rect x="70" y="305" width="340" height="6" rx="3" fill="#C7D2FE"/>
                    <rect x="70" y="325" width="200" height="6" rx="3" fill="#E0E7FF"/>
                    <circle cx="450" cy="330" r="28" fill="#4F46E5" opacity="0.12"/>
                    <path d="M442 328 L448 334 L458 322" stroke="#4F46E5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M440 380 Q310 440 180 390" stroke="#C7D2FE" stroke-width="3" stroke-linecap="round" fill="none" opacity="0.5"/>
                    <circle cx="180" cy="388" r="6" fill="#C7D2FE" opacity="0.6"/>
                    <rect x="30" y="390" width="8" height="30" rx="4" fill="#C7D2FE" opacity="0.4"/>
                    <rect x="462" y="370" width="8" height="40" rx="4" fill="#C7D2FE" opacity="0.4"/>
                    <rect x="50" y="395" width="6" height="25" rx="3" fill="#E0E7FF" opacity="0.5"/>
                    <rect x="445" y="385" width="6" height="25" rx="3" fill="#E0E7FF" opacity="0.5"/>
                </svg>
            </div>
        </div>
    </section>

    {{-- Layanan Dinamis dari Database --}}
    <section class="py-20 bg-gray-50 px-4" id="layanan">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-14">
                <h2 class="text-3xl font-bold">Layanan Kami</h2>
                <p class="text-gray-500 mt-2">Berbagai jenis tugas yang siap kami bantu</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($services as $index => $service)
                    @php
                        $colors = [
                            ['bg' => 'bg-indigo-100', 'icon' => 'text-indigo-600'],
                            ['bg' => 'bg-green-100', 'icon' => 'text-green-600'],
                            ['bg' => 'bg-pink-100', 'icon' => 'text-pink-600'],
                            ['bg' => 'bg-amber-100', 'icon' => 'text-amber-600'],
                            ['bg' => 'bg-purple-100', 'icon' => 'text-purple-600'],
                            ['bg' => 'bg-red-100', 'icon' => 'text-red-600'],
                            ['bg' => 'bg-cyan-100', 'icon' => 'text-cyan-600'],
                            ['bg' => 'bg-orange-100', 'icon' => 'text-orange-600'],
                        ];
                        $c = $colors[$index % count($colors)];
                    @endphp
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition service-card">
                        <div class="w-14 h-14 {{ $c['bg'] }} rounded-xl flex items-center justify-center mb-4 service-icon">
                            <svg class="w-7 h-7 {{ $c['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 class="font-semibold text-lg">{{ $service->name }}</h3>
                        <p class="text-gray-500 text-sm mt-2">{{ $service->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pricing --}}
    <section class="py-20 px-4" id="harga">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-14">
                <span class="bg-indigo-100 text-indigo-700 px-4 py-1.5 rounded-full text-sm font-medium inline-block">Mulai Rp75.000</span>
                <h2 class="text-3xl font-bold mt-4">Pilih Layanan Sesuai Kebutuhanmu</h2>
                <p class="text-gray-500 mt-2">Harga terjangkau dengan kualitas terbaik</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($services as $service)
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 hover:shadow-lg transition relative flex flex-col">
                        <h3 class="font-semibold text-lg">{{ $service->name }}</h3>
                        <p class="text-gray-500 text-sm mt-1 mb-4 flex-1">{{ $service->description }}</p>
                        <div class="text-3xl font-extrabold text-indigo-600 mb-4">
                            Rp{{ number_format($service->price, 0, ',', '.') }}
                        </div>
                        <ul class="text-sm text-gray-600 space-y-2 mb-6">
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Revisi hingga {{ $service->revision_limit }}x
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Bebas konsultasi
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Hasil original
                            </li>
                        </ul>
                        <a href="{{ url('/admin/login') }}" class="block w-full text-center bg-indigo-50 text-indigo-700 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-100 transition">Pilih Layanan</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Kenapa Pilih Kami --}}
    <section class="py-20 bg-gray-50 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-14">
                <h2 class="text-3xl font-bold">Kenapa Pilih Kami?</h2>
                <p class="text-gray-500 mt-2">Alasan kenapa kami jadi pilihan utama</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-semibold">Cepat & Tepat Waktu</h3>
                    <p class="text-gray-500 text-sm mt-1">Selalu selesai sebelum deadline yang ditentukan.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="font-semibold">100% Original</h3>
                    <p class="text-gray-500 text-sm mt-1">Tugas dikerjakan dari awal, bukan hasil plagiat atau copy-paste.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </div>
                    <h3 class="font-semibold">Revisi Gratis</h3>
                    <p class="text-gray-500 text-sm mt-1">Revisi sesuai request sampai kamu puas dengan hasilnya.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-20 bg-indigo-600 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-bold text-white">Siap Bikin Tugasmu Beres?</h2>
            <p class="text-indigo-200 mt-3 text-lg">Daftar sekarang dan konsultasikan tugasmu gratis!</p>
            <div class="mt-8">
                <a href="{{ url('/admin/login') }}" class="bg-white text-indigo-600 px-10 py-3.5 rounded-xl font-semibold hover:bg-indigo-50 transition shadow-lg">Daftar Gratis</a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-400 py-12 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8 text-sm">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-sm">A</span>
                        </div>
                        <span class="text-white font-bold text-lg">{{ config('app.name') }}</span>
                    </div>
                    <p class="text-gray-500 max-w-md">Jasa pengerjaan tugas profesional dan terpercaya. Kami siap membantu tugasmu selesai tepat waktu.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Menu</h4>
                    <div class="space-y-2">
                        <a href="/" class="block hover:text-white transition">Beranda</a>
                        <a href="#layanan" class="block hover:text-white transition">Layanan</a>
                        <a href="#harga" class="block hover:text-white transition">Harga</a>
                        <a href="{{ route('cek-struk') }}" class="block hover:text-white transition">Cek Tugas</a>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Akun</h4>
                    <div class="space-y-2">
                        <a href="{{ url('/admin/login') }}" class="block hover:text-white transition">Masuk</a>
                        <a href="{{ url('/admin/login') }}" class="block hover:text-white transition">Daftar</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-10 pt-8 text-sm text-center">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>
