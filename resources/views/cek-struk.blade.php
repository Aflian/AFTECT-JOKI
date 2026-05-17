<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Tugas — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-sm">A</span>
                    </div>
                    <span class="font-bold text-xl">{{ config('app.name') }}</span>
                </a>
                <a href="/" class="text-sm text-gray-600 hover:text-gray-900">&larr; Kembali</a>
            </div>
        </div>
    </nav>

    <div class="max-w-xl mx-auto px-4 mt-16">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold">Cek Status Tugas</h1>
            <p class="text-gray-500 mt-2">Masukkan nomor struk untuk melihat status pengerjaan</p>
        </div>

        <form method="POST" action="{{ route('cek-struk') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
            @csrf
            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Struk</label>
            <div class="flex gap-3">
                <input type="text" name="order_number" value="{{ request('order_number') }}" placeholder="Contoh: ORD-A4B7K8Z" class="flex-1 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-xl text-sm font-semibold hover:bg-indigo-700 transition shrink-0">Cari</button>
            </div>
            @error('order_number')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
            @error('not_found')
                <p class="text-red-500 text-sm mt-2">Tidak ditemukan. Periksa kembali nomor struk Anda.</p>
            @enderror
        </form>

        @if (isset($order))
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 mt-8 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-semibold text-lg">Detail Tugas</h2>
                    <span class="text-xs text-gray-400">#{{ $order->order_number }}</span>
                </div>

                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">Layanan</span>
                        <span class="font-medium text-sm">{{ $order->service->name }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">Status</span>
                        @php
                            $colors = ['pending' => 'bg-yellow-100 text-yellow-700', 'processing' => 'bg-blue-100 text-blue-700', 'completed' => 'bg-green-100 text-green-700', 'cancelled' => 'bg-red-100 text-red-700', 'rejected' => 'bg-gray-100 text-gray-700'];
                            $labels = ['pending' => 'Menunggu', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', 'rejected' => 'Ditolak'];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$order->status] }}">{{ $labels[$order->status] }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">Pembayaran</span>
                        <span class="font-medium text-sm">{{ $order->paymentMethod->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">Total</span>
                        <span class="font-semibold text-sm">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">Tanggal Order</span>
                        <span class="text-sm">{{ $order->created_at->isoFormat('D MMMM Y') }}</span>
                    </div>
                    @if ($order->completed_at)
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-500 text-sm">Selesai</span>
                            <span class="text-sm">{{ $order->completed_at->isoFormat('D MMMM Y') }}</span>
                        </div>
                    @endif
                </div>

                @if ($order->notes)
                    <div class="mt-4 p-3 bg-gray-50 rounded-xl">
                        <span class="text-xs text-gray-500 font-medium">Catatan</span>
                        <p class="text-sm mt-1">{{ $order->notes }}</p>
                    </div>
                @endif

                @if ($order->revisis->count() > 0)
                    <div class="mt-6">
                        <h3 class="font-semibold text-sm mb-3">Riwayat Revisi</h3>
                        <div class="space-y-2">
                            @foreach ($order->revisis as $revisi)
                                <div class="p-3 bg-gray-50 rounded-xl text-sm">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="font-medium">Revisi #{{ $revisi->revision_number }}</span>
                                        <span class="text-xs {{ $revisi->status === 'accepted' ? 'text-green-600' : ($revisi->status === 'rejected' ? 'text-red-600' : 'text-yellow-600') }}">{{ ucfirst($revisi->status) }}</span>
                                    </div>
                                    <p class="text-gray-600 text-xs">{{ $revisi->notes }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($order->orderfiles->count() > 0)
                    <div class="mt-6">
                        <h3 class="font-semibold text-sm mb-3">File</h3>
                        <div class="space-y-2">
                            @foreach ($order->orderfiles as $file)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl text-sm">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs px-2 py-0.5 rounded {{ $file->type === 'output' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">{{ strtoupper($file->type) }}</span>
                                        <span class="text-gray-700">{{ $file->file_name }}</span>
                                    </div>
                                    @if ($file->file_size)
                                        <span class="text-xs text-gray-400">{{ number_format($file->file_size / 1024, 0) }} KB</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <div class="text-center mt-8 mb-16">
            <a href="/" class="text-sm text-indigo-600 hover:text-indigo-700">&larr; Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
