<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $pembayaran->no_invoice }}</title>
    <!-- Use Tailwind CDN just for printable formatting ease -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
        @page {
            size: A4;
            margin: 10mm;
        }
    </style>
</head>
<body class="bg-white text-gray-800 text-sm antialiased font-sans">
    
    <div class="max-w-4xl mx-auto py-8 px-10">
        <!-- Action Buttons -->
        <div class="mb-8 flex justify-end no-print">
            <button onclick="window.print()" class="bg-blue-600 text-white px-5 py-2 rounded shadow hover:bg-blue-700">Cetak/Simpan PDF</button>
        </div>

        <!-- Invoice Header -->
        <div class="flex justify-between items-start border-b-2 border-gray-200 pb-6 mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-blue-800 tracking-tight">INVOICE PEMBAYARAN KOS</h1>
                <p class="text-gray-500 mt-1">Sistem Informasi Manajemen Kos Modern</p>
            </div>
            <div class="text-right">
                <h2 class="text-2xl font-bold text-gray-800">{{ $pembayaran->no_invoice }}</h2>
                <div class="mt-2 text-sm">
                    <p><span class="text-gray-500 font-medium">Tanggal Terbit:</span> {{ date('d M Y') }}</p>
                    <p><span class="text-gray-500 font-medium">Jatuh Tempo:</span> <span class="text-red-600 font-bold">{{ \Carbon\Carbon::parse($pembayaran->tanggal_jatuh_tempo)->format('d M Y') }}</span></p>
                </div>
            </div>
        </div>

        <!-- Billing Entity & Customer -->
        <div class="flex justify-between items-start mb-8">
            <div class="w-1/2">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-2">Penagihan Dari</p>
                <p class="font-bold text-lg">PENGELOLA KOS MANAGEMENT</p>
                <p class="text-gray-600 w-3/4 leading-relaxed">Jl. Contoh Kos Sukses No. 123,<br>Kota Sejahtera, Indonesia<br>Telepon: 0812-3456-7890</p>
            </div>
            
            <div class="w-1/2 text-right">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-2">Ditujukan Kepada</p>
                <p class="font-bold text-lg">{{ $pembayaran->penghuni->nama_lengkap }}</p>
                <p class="text-gray-600 leading-relaxed">Kamar No: <span class="font-bold text-gray-900 border px-1 bg-gray-100 rounded">{{ $pembayaran->kamar->nomor_kamar }}</span> ({{ $pembayaran->kamar->tipe }})</p>
                <p class="text-gray-600">Kontak: {{ $pembayaran->penghuni->no_hp }}</p>
            </div>
        </div>

        <div class="w-full bg-blue-50 py-3 px-4 rounded-lg flex items-center justify-between mb-8 border border-blue-100">
            <div>
                <p class="text-sm font-semibold text-blue-900">Perihal Tagihan:</p>
                <p class="text-sm text-blue-800">Pembayaran Sewa Kamar Bulan <strong class="uppercase text-lg">{{ date('F', mktime(0, 0, 0, $pembayaran->bulan, 1)) }} {{ $pembayaran->tahun }}</strong></p>
            </div>
            <div>
                <span class="inline-flex items-center gap-x-1.5 py-1.5 px-4 rounded-full text-sm font-bold {{ $pembayaran->status == 'lunas' ? 'bg-green-100 text-green-800 border-2 border-green-500' : ($pembayaran->status == 'terlambat' ? 'bg-red-100 text-red-800 border-2 border-red-500' : 'bg-yellow-100 text-yellow-800 border-2 border-yellow-500') }}">
                    STATUS: {{ strtoupper(str_replace('_', ' ', $pembayaran->status)) }}
                </span>
            </div>
        </div>

        <!-- Table Line Items -->
        <table class="w-full mb-8">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="py-3 px-4 text-left font-bold border-y border-gray-300">Deskripsi Layanan & Transaksi</th>
                    <th class="py-3 px-4 text-right font-bold border-y border-gray-300">Nominal Penagihan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <tr>
                    <td class="py-4 px-4 text-gray-800">
                        <p class="font-semibold">Iuran Pokok Sewa Kamar Bulanan</p>
                        <p class="text-xs text-gray-500 mt-1">Sesuai kontrak perjanjian disepakati.</p>
                    </td>
                    <td class="py-4 px-4 text-right font-medium text-gray-900">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                </tr>
                
                @if($pembayaran->kontrak->fasilitasTambahan && $pembayaran->kontrak->fasilitasTambahan->isNotEmpty())
                    @foreach($pembayaran->kontrak->fasilitasTambahan as $fasilitas)
                    <tr>
                        <td class="py-4 px-4 text-gray-800">
                            <p class="font-semibold">Fasilitas Tambahan: {{ $fasilitas->nama_fasilitas }}</p>
                        </td>
                        <td class="py-4 px-4 text-right font-medium text-gray-900">Rp {{ number_format($fasilitas->biaya_per_bulan, 0, ',', '.') }} <span class="text-xs text-gray-400 font-normal italic">(Tidak Masuk Invoice Pokok ini)</span></td>
                    </tr>
                    @endforeach
                @endif
                
                @if($pembayaran->denda > 0)
                <tr>
                    <td class="py-4 px-4 text-red-600">
                        <p class="font-semibold">Denda Keterlambatan Pembayaran</p>
                    </td>
                    <td class="py-4 px-4 text-right font-medium text-red-600">Rp {{ number_format($pembayaran->denda, 0, ',', '.') }}</td>
                </tr>
                @endif
            </tbody>
            <tfoot>
                <tr>
                    <td class="py-4 px-4 border-t-2 border-gray-800 font-bold text-gray-900 text-right uppercase tracking-wider">TOTAL TAGIHAN AKHIR :</td>
                    <td class="py-4 px-4 border-t-2 border-gray-800 font-bold text-2xl text-blue-700 text-right">Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <!-- Payment Info & Footer -->
        <div class="flex justify-between items-end border-t border-gray-200 pt-8 mt-12 text-sm text-gray-600">
            <div class="w-1/2">
                <p class="font-bold text-gray-900 uppercase tracking-widest text-xs mb-2">Instruksi Pembayaran Bank</p>
                <p>Transfer langsung uang sewa ke rekening bank beratasnama resmi kami.</p>
                <p class="font-bold mt-1 text-gray-800">BCA: 1234-567-890 a.n Admin Kos Mantap</p>
                <p class="font-bold text-gray-800">MANDIRI: 0987-654-321 a.n Admin Kos Mantap</p>
            </div>
            <div class="w-1/3 text-right">
                @if($pembayaran->status == 'lunas')
                    <img src="https://img.freepik.com/premium-vector/paid-stamp-vector-illustration_194467-160.jpg" alt="Lunas Stamp" class="w-40 opacity-80 inline-block rotate-12 mb-2 mix-blend-multiply filter grayscale">
                    <p class="text-xs font-bold font-mono tracking-widest text-green-700">TERTANDA VERIFIKASI DIGITAL</p>
                @endif
            </div>
        </div>

    </div>
</body>
</html>
